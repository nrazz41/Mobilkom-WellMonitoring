<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Finding extends Model
{
    use HasFactory;

    // Menggunakan nama tabel yang sudah ada
    protected $table = 'findings'; 
    protected $fillable = ['value', 'is_custom']; 
    protected $casts = [
        'is_custom' => 'boolean',
    ];
}