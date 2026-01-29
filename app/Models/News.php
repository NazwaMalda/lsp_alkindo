<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    protected $table = 'newss';
    protected $fillable = [
        'judul', 
        'gambar_1', 
        'gambar_2', 
        'deskripsi_1', 
        'deskripsi_2', 
        'deskripsi_3', 
        'deskripsi_4', 
        'judul_1', 
        'gambar_3', 
        'gambar_4', 
        'deskripsi_5', 
        'deskripsi_6', 
        'deskripsi_7', 
        'deskripsi_8', 
    ];
}
