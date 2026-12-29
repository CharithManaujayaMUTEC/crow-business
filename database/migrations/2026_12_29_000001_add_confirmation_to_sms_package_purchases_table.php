<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sms_package_purchases', function (Blueprint $table): void {
            $table->string('payment_id')->nullable()->change();
            $table->timestamp('purchased_at')->nullable()->change();
            $table->string('payment_status')->default('paid');
            $table->foreignId('confirmed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('confirmed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('sms_package_purchases', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('confirmed_by');
            $table->dropColumn(['payment_status', 'confirmed_at']);
            $table->string('payment_id')->nullable(false)->change();
            $table->timestamp('purchased_at')->nullable(false)->change();
        });
    }
};
