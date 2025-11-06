<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActionItem extends Model
{
    use HasFactory;
    
    // Menggunakan nama tabel yang sudah ada
    protected $table = 'action_items'; 
    protected $fillable = ['value', 'is_custom']; 
    protected $casts = [
        'is_custom' => 'boolean',
    ];
}