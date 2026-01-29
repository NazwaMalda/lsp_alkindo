<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perusahaan extends Model
{
    use HasFactory;

    protected $table = 'perusahaans';
    protected $fillable = [
        'gambar_1',
        'deskripsi_1', 
        'gambar_2', 
        'deskripsi_2', 
    ];
}
