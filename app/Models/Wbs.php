<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wbs extends Model
{
    use HasFactory;

    protected $table = 'wbss';
    protected $fillable = [
        'nama', 
        'deksripsi', 
        'materi',
        'gambar',
    ];
}
