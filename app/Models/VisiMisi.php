<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisiMisi extends Model
{
    protected $fillable = [
        'misi',
        'visi',
        'title',
        'deskripsi',
        'point',
    ];

    protected $casts = [
        'misi' =>'array',
        'point' => 'array'
    ];
}
