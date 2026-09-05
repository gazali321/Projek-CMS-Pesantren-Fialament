<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WebSeting extends Model
{
    protected $fillable = [
        'hero-title',  
        'hero_tahun',
        'hero_deskripsi',
        'image_hero',
        'tombol_texs',
        'tombol_url',
        'nav_title',
        'image_logo',
        'footer_title',
        'footer_lokasi',
        'footer_link',
        'footer_kontak',
        'footer_addres',
        'footer_facbok',
        'footer_tiktok',
        'footer_instagram',
        'footer_yutube',
        'footer_hakcipta',
        'stats'
    ];

    protected $casts = [
        'stats' => 'array'
    ];
}
