<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table): void {
            $table->string('support_token', 40)->nullable()->unique()->after('name');
        });

        // Every existing project gets its own client-facing support link.
        DB::table('projects')->whereNull('support_token')->pluck('id')->each(
            fn ($id) => DB::table('projects')->where('id', $id)->update(['support_token' => Str::random(32)])
        );

        Schema::create('tickets', function (Blueprint $table): void {
            $table->id();
            $table->string('number', 20)->nullable()->unique();
            $table->string('token', 40)->unique();
            $table->foreignId('project_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->string('requester_name');
            $table->string('requester_email')->nullable();
            $table->string('requester_phone', 40)->nullable();
            $table->string('subject');
            $table->text('description');
            $table->string('category', 30)->default('issue');   // issue, question, change, billing, other
            $table->string('priority', 20)->default('normal');  // low, normal, high, urgent
            $table->string('status', 30)->default('open');      // open, in_progress, waiting_customer, resolved, closed
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->string('page_url', 500)->nullable();
            $table->string('attachment_path')->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('first_responded_at')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'priority']);
        });

        Schema::create('ticket_replies', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('ticket_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete(); // null = client
            $table->string('author_name');
            $table->text('body');
            $table->boolean('is_internal')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_replies');
        Schema::dropIfExists('tickets');
        Schema::table('projects', fn (Blueprint $table) => $table->dropColumn('support_token'));
    }
};
