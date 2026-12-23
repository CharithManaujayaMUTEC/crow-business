<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('christmas_offers', function (Blueprint $table): void {
            $table->string('payment_method', 20)->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->string('slip_path')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('christmas_offers', function (Blueprint $table): void {
            $table->dropColumn(['payment_method', 'paid_at', 'slip_path']);
        });
    }
};
