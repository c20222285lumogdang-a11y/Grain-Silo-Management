<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SiloBin extends Model
{
    protected $fillable = [
        'bin_number',
        'capacity_tons',
        'status',
    ];

    public function grainDeposits(): HasMany
    {
        return $this->hasMany(GrainDeposit::class);
    }
}
