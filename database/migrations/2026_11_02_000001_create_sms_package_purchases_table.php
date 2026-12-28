<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sms_package_purchases', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->unique();
            $table->unsignedBigInteger('package_id');
            $table->string('package_name');
            $table->unsignedInteger('sms_count');
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3);
            $table->string('payment_id')->unique();
            $table->string('payment_method');
            $table->timestamp('purchased_at');
            $table->json('buyer');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sms_package_purchases');
    }
};
