<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grain_deposits', function (Blueprint $table) {
            $table->id();

            $table->foreignId('farmer_id')
                ->constrained('farmers')
                ->onDelete('restrict');

            $table->foreignId('grain_type_id')
                ->constrained('grain_types')
                ->onDelete('restrict');

            $table->foreignId('silo_bin_id')
                ->constrained('silo_bins')
                ->onDelete('restrict');

            $table->decimal('gross_weight_kg', 12, 2);
            $table->decimal('tare_weight_kg', 12, 2);
            $table->decimal('net_weight_kg', 12, 2);

            $table->decimal('storage_fee_per_ton', 10, 2);
            $table->decimal('total_storage_cost', 12, 2);

            $table->date('deposit_date')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grain_deposits');
    }
};
