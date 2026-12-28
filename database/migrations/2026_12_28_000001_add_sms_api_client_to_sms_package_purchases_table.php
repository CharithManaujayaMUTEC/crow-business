<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sms_package_purchases', function (Blueprint $table) {
            $table->foreignId('sms_api_client_id')->nullable()->constrained('sms_api_clients')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('sms_package_purchases', function (Blueprint $table) {
            $table->dropConstrainedForeignId('sms_api_client_id');
        });
    }
};
