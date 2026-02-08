<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Incasso extends Model
{
    protected $fillable = [
        'appointment_id',
        'descrizione',
        'importo',
        'data',
        'metodo_pagamento',
        'note',
    ];

    protected $casts = [
        'data' => 'date',
        'importo' => 'decimal:2',
    ];

    public function appointment(): BelongsTo
    {
        return $this->belongsTo(Appointment::class);
    }
}
