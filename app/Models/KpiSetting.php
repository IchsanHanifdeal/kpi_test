<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KpiSetting extends Model
{
    protected $table = 'kpi_settings';

    protected $fillable = [
        'kpi_name',
        'target',
        'weight',
        'penalty_rate',
    ];

    protected $casts = [
        'target' => 'integer',
        'weight' => 'decimal:2',
        'penalty_rate' => 'decimal:2',
    ];
}
