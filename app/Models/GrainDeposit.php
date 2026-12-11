<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class GrainDeposit extends Model
{
    protected $table = 'grain_deposits';

    protected $fillable = [
        'farmer_id',
        'grain_type_id',
        'silo_bin_id',
        'gross_weight_kg',
        'tare_weight_kg',
        'net_weight_kg',
        'moisture_percentage',
        'storage_fee_per_ton',
        'total_storage_cost',
    ];

    protected $casts = [
        'gross_weight_kg' => 'decimal:2',
        'tare_weight_kg' => 'decimal:2',
        'net_weight_kg' => 'decimal:2',
        'moisture_percentage' => 'decimal:2',
        'storage_fee_per_ton' => 'decimal:2',
        'total_storage_cost' => 'decimal:2',
    ];

    public function farmer(): BelongsTo
    {
        return $this->belongsTo(Farmer::class);
    }

    public function grainType(): BelongsTo
    {
        return $this->belongsTo(GrainType::class);
    }

    public function siloBin(): BelongsTo
    {
        return $this->belongsTo(SiloBin::class);
    }

    public function qualityInspection(): HasOne
    {
        return $this->hasOne(QualityInspection::class);
    }
}
