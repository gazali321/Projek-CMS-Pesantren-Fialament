<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keluarga extends Model
{
     protected $fillable = [
        'nama',
        'kategori',
        'peran',
        'tahun',
        'foto',
        'slug',
        'deskripsi',
        'biografi',
        'urutan',
        'status',
    ];
}
