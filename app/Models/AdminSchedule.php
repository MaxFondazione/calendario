<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdminSchedule extends Model
{
    // Tabella associata (opzionale se segui la convenzione 'admin_schedules')
    protected $table = 'admin_schedules';

    // Campi assegnabili in massa
    protected $fillable = [
        'date',
        'data',
    ];

    // Cast automatico del campo data a array PHP
    protected $casts = [
        'data' => 'array',
    ];

    // Se vuoi disabilitare i timestamp (opzionale)
    // public $timestamps = false;
}