<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WellData extends Model
{
    protected $table = 'well_data';

    protected $fillable = [
        'well_name',
        'well_code',
        'area',
        'cluster', // DIGANTI DARI 'pmcow' KE 'cluster'
        'report_date',
        'availability'
    ];

    protected $casts = [
        'availability' => 'float',
        'report_date' => 'date',
    ];
}