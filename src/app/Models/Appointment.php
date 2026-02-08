<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Appointment extends Model
{
    protected $fillable = [
        'client_id',
        'data',
        'ora_inizio',
        'ora_fine',
        'servizio',
        'prezzo',
        'stato',
        'note',
    ];

    protected $casts = [
        'data' => 'date',
        'prezzo' => 'decimal:2',
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function incasso(): HasOne
    {
        return $this->hasOne(Incasso::class);
    }

    public function getStatoBadgeAttribute(): string
    {
        return match($this->stato) {
            'confermato' => 'warning',
            'completato' => 'success',
            'annullato'  => 'danger',
            default      => 'secondary',
        };
    }
}
