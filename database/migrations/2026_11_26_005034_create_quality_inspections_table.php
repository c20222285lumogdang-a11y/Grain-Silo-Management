<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quality_inspections', function (Blueprint $table) {
            $table->id();

            $table->foreignId('grain_deposit_id')
                ->unique()
                ->constrained('grain_deposits')
                ->onDelete('cascade');

            $table->decimal('moisture_percentage', 5, 2);
            $table->date('inspection_date');

            $table->enum('status', ['accepted', 'rejected'])
                ->default('accepted');

            $table->text('remarks')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quality_inspections');
    }
};