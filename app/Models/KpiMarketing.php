<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KpiMarketing extends Model
{
    protected $table = 'table_kpi_marketing';

    protected $fillable = [
        'tasklist',
        'kpi',
        'karyawan',
        'deadline',
        'aktual',
    ];

    protected $casts = [
        'deadline' => 'date:Y-m-d',
        'aktual' => 'date:Y-m-d',
    ];
}
