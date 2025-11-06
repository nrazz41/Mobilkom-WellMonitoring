<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FodCode extends Model
{
    use HasFactory;
    
    // Nama tabel yang digunakan
    protected $table = 'fod_codes';

    // Kolom yang dapat diisi secara massal
    protected $fillable = ['name']; 
}