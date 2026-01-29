<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visi extends Model
{
    use HasFactory;

    protected $table = 'visis';
    protected $fillable = [
        'judul_1', 
        'deskripsi_1', 
        'judul_2', 
        'deskripsi_2', 
        'deskripsi_3', 
        'deskripsi_4', 
        'deskripsi_5', 
        'deskripsi_6', 
        'judul_3', 
        'deskripsi_7', 
    ];
}
