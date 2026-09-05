<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $fillable = [
        'name',
        'school_origin',
        'level',
        'whatsapp_number',
        'message',
        'status'
    ];
}
