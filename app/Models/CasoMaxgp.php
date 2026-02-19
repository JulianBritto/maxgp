<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CasoMaxgp extends Model
{
    protected $table = 'casos_maxgp';

    protected $fillable = [
        'nro_caso',
        'cliente',
        'contacto',
        'tipo',
        'asunto',
        'estado',
        'fecha_apertura',
        'fecha_cierre',
        'creador_integrante_id',
        'asignado_integrante_id',
        'actividad_actual',
        'criticidad',
        'fecha_ult_actividad',
    ];

    protected $casts = [
        'fecha_apertura' => 'datetime',
        'fecha_cierre' => 'datetime',
        'fecha_ult_actividad' => 'datetime',
    ];

    public function creador(): BelongsTo
    {
        return $this->belongsTo(Integrante::class, 'creador_integrante_id');
    }

    public function asignadoA(): BelongsTo
    {
        return $this->belongsTo(Integrante::class, 'asignado_integrante_id');
    }
}
