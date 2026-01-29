<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataAsesi extends Model
{
    protected $table = 'data_asesis'; 

    protected $fillable = [
        'nama',
        'klasifikasi',
        'subklasifikasi',
        'skema_jabker',
        'jenjang',
        'masa_berlaku'
    ];
}
