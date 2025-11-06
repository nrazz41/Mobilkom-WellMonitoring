<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignmentDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_id',
        'well_code',
        'well_name',
        'cluster',
        'fod',
        'availability_today',
        'previous_availability',
        'remarks',
        'finding',
        'action',
        'result',
        'note',
        'is_visited',
        'is_manual',
    ];

    protected $casts = [
        'availability_today' => 'float',
        'previous_availability' => 'float',
        'is_visited' => 'boolean',
        'is_manual' => 'boolean',
    ];

    /**
     * Relasi ke assignment report
     */
    public function report()
    {
        return $this->belongsTo(AssignmentReport::class, 'report_id');
    }
}