<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Farmer extends Model
{
    protected $fillable = [
        'farmer_name',
        'farmer_coop_id',
    ];

    public function grainDeposits(): HasMany
    {
        return $this->hasMany(GrainDeposit::class);
    }
}
