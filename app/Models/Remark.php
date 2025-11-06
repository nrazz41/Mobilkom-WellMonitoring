<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Remark extends Model
{
    use HasFactory;
    
    // Menggunakan nama tabel yang sudah ada
    protected $table = 'remarks'; 
    protected $fillable = ['value', 'is_custom']; 
    protected $casts = [
        'is_custom' => 'boolean',
    ];
}