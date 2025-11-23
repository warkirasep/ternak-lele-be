<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Peternak extends Model
{
    protected $guarded = [];

    public function kolams(): HasMany
    {
        return $this->hasMany(Kolam::class);
    }
}
