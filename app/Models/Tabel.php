<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tabel extends Model
{
    use HasFactory;

    protected $table = 'tabels';
    protected $fillable = [
        'angka_1',
        'angka_2',
        'angka_3',
        'angka_4',
    ];
}
