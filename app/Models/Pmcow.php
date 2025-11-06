<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pmcow extends Model
{
    use HasFactory;

    protected $fillable = ['name']; // Asumsi tabel pmcows punya kolom 'name'
}