<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sms_package_purchases', function (Blueprint $table): void {
            $table->unsignedInteger('validity_days')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('sms_package_purchases', function (Blueprint $table): void {
            $table->dropColumn('validity_days');
        });
    }
};
