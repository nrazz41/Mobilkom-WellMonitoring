<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistoricalData extends Model
{
    use HasFactory;

    // Nama tabel yang digunakan
    protected $table = 'historical_data';

    // Kolom yang dapat diisi secara massal (mass assignable)
    protected $fillable = [
        'well_name',
        'date',
        'availability',
    ];

    // Casting untuk memastikan kolom 'date' selalu berupa objek Carbon
    protected $casts = [
        'date' => 'date',
        'availability' => 'float',
    ];
}