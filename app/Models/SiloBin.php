<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SiloBin extends Model
{
    protected $table = 'silo_bins';

    protected $fillable = [
        'silo_bin_number',
        'location',
    ];

    public function grainDeposits(): HasMany
    {
        return $this->hasMany(GrainDeposit::class);
    }
}
