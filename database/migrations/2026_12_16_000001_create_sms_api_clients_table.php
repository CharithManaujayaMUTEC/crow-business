<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void
    {
        Schema::create('sms_api_clients', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('token_hash', 64)->unique();
            $table->string('sender_id', 11);
            $table->boolean('enabled')->default(true);
            $table->timestamps();
        });
        Schema::table('sms_logs', function (Blueprint $table) {
            $table->foreignId('sms_api_client_id')->nullable()->constrained()->nullOnDelete();
            $table->string('sender_id', 11)->nullable();
        });
    }
    public function down(): void
    {
        Schema::table('sms_logs', fn (Blueprint $table) => $table->dropConstrainedForeignId('sms_api_client_id'));
        Schema::table('sms_logs', fn (Blueprint $table) => $table->dropColumn('sender_id'));
        Schema::dropIfExists('sms_api_clients');
    }
};