<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignmentReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_date',
        'cluster_lead',
        'vehicle_code',
        'status',
    ];

    protected $casts = [
        'report_date' => 'date',
    ];

    /**
     * Relasi ke assignment details
     */
    public function assignments()
    {
        return $this->hasMany(AssignmentDetail::class, 'report_id');
    }

    /**
     * Relasi alias untuk konsistensi
     */
    public function details()
    {
        return $this->hasMany(AssignmentDetail::class, 'report_id');
    }
}