<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('sms_api_clients', function (Blueprint $table) {
            $table->text('encrypted_api_token')->nullable();
            $table->string('purchase_token_hash', 64)->nullable()->unique();
            $table->text('encrypted_purchase_token')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('sms_api_clients', function (Blueprint $table) {
            $table->dropColumn(['encrypted_api_token', 'purchase_token_hash', 'encrypted_purchase_token']);
        });
    }
};
