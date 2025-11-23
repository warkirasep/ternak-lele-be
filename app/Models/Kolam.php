<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kolam extends Model
{
    protected $guarded = [];

    public function peternak(): BelongsTo
    {
        return $this->belongsTo(Peternak::class);
    }
}
