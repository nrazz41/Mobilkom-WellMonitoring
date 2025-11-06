<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitLog extends Model
{
    protected $table = 'visit_logs';

    protected $fillable = [
        'well_data_id',
        'employee_name',
        'notes',
    ];

    public function well()
    {
        return $this->belongsTo(WellData::class, 'well_data_id');
    }
}
