<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cta extends Model
{
    protected $fillable = [
        'badge',
        'title',
        'deskripsi',
        'button_texs',
        'button_url',
        'image',
        'is_active',
        'sort_order'
    ];
}
