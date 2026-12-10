<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GrainType extends Model
{
    protected $table = 'grain_types';

    protected $fillable = [
        'grain_type',
        'storage_fee_per_ton',
    ];

    public function grainDeposits(): HasMany
    {
        return $this->hasMany(GrainDeposit::class);
    }
}
