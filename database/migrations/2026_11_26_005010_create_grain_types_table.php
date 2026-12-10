<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grain_types', function (Blueprint $table) {
            $table->id();
            $table->string('grain_type')->unique();
            $table->decimal('storage_fee_per_ton', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grain_types');
    }
};