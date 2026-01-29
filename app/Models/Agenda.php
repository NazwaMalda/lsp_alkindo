<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    use HasFactory;

    protected $table = 'agendas';
    protected $fillable = [
        'judul',
        'subjudul',
        'date',
        'agenda',
        'tuk',
        'date_1',
        'agenda_1',
        'tuk_1',
        'date_2',
        'agenda_2',
        'tuk_2',
    ];
}
