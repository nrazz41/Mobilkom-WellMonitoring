<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReferenceData extends Model
{
    use HasFactory;

    protected $table = 'reference_data';

    // Hanya kolom 'category' dan 'name' yang boleh diisi massal
    protected $fillable = [
        'category', // Contoh: 'problem', 'finding', 'action'
        'name'      // Nilai dari opsi yang disimpan (misalnya, 'BAD AVAILABILITY')
    ];
}
