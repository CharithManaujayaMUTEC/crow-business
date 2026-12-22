<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('christmas_offers', function (Blueprint $table): void {
            $table->string('ordered_package', 30)->nullable()->after('package');
            $table->decimal('ordered_price', 12, 2)->nullable()->after('ordered_package');
            $table->string('order_phone', 40)->nullable();
            $table->string('order_email')->nullable();
            $table->text('order_note')->nullable();
            $table->timestamp('ordered_at')->nullable();
            $table->foreignId('invoice_id')->nullable()->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('christmas_offers', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('invoice_id');
            $table->dropColumn(['ordered_package', 'ordered_price', 'order_phone', 'order_email', 'order_note', 'ordered_at']);
        });
    }
};
