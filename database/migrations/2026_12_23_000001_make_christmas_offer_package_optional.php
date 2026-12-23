<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('christmas_offers', function (Blueprint $table): void {
            $table->string('package', 30)->nullable()->change();
            $table->decimal('price', 12, 2)->nullable()->change();
        });
    }

    public function down(): void
    {
    }
};
