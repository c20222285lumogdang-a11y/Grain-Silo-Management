<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('grain_deposits', function (Blueprint $table) {
            $table->decimal('moisture_percentage', 5, 2)
                ->nullable()
                ->after('net_weight_kg');
        });
    }

    public function down(): void
    {
        Schema::table('grain_deposits', function (Blueprint $table) {
            $table->dropColumn('moisture_percentage');
        });
    }
};

