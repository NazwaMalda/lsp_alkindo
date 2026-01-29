<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prosedur extends Model
{
    use HasFactory;

    protected $table = 'prosedurs';
    protected $fillable = [
        'title', 
        'gambar',
        'subjudul',
        'gambar_1',
        'subjudul_1',
        'gambar_2',
    ];
}
