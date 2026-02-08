<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Uscita extends Model
{
    protected $fillable = [
        'descrizione',
        'importo',
        'data',
        'categoria',
        'note',
    ];

    protected $casts = [
        'data' => 'date',
        'importo' => 'decimal:2',
    ];
}
