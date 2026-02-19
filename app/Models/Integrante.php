<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Integrante extends Model
{
    protected $fillable = [
        'area_id',
        'nombre',
    ];

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }
}
