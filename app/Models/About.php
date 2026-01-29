<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    use HasFactory;

    protected $table = 'abouts';
    protected $fillable = [
        'gambar', 
        'deskripsi_1', 
        'deskripsi_2', 
        'deskripsi_3', 
        'deskripsi_4', 
        'deskripsi_5', 
        'deskripsi_6', 
        'deskripsi_7', 
        'deskripsi_8', 
    ];
}
