<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WebSeting;
use Inertia\Inertia;

class KontakController extends Controller
{
    public function index (){
        $kontaks = WebSeting::select('image_hero','footer_lokasi', 'footer_kontak', 'footer_addres', 'footer_link')->get();
        $websetings =collect([WebSeting::first()]);

        return Inertia::render('Kontak/Index', ['kontaks'=>$kontaks, 'websetings'=>$websetings]);

    }
}
