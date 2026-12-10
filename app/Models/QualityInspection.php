<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QualityInspection extends Model
{
    protected $table = 'quality_inspections';

    protected $fillable = [
        'grain_deposit_id',
        'moisture_percentage',
        'inspection_date',
        'status',
        'remarks',
    ];

    protected $casts = [
        'moisture_percentage' => 'decimal:2',
        'inspection_date' => 'date',
    ];

    public function grainDeposit(): BelongsTo
    {
        return $this->belongsTo(GrainDeposit::class);
    }
}
