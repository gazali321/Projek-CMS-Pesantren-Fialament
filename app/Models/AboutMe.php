<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutMe extends Model
{
    protected $fillable = [
        'about_title',
        'image',
        'about_deskripsi',
        'about_tahun_ngabdi',
        'about_kata',
        'stats'
    ];

    protected $casts = [
        'stats' => 'array'
    ];
}
