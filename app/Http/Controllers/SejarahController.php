<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sejarah;
use App\Models\WebSeting;
use Inertia\Inertia;
use Illuminate\Support\Str;
class SejarahController extends Controller
{
    public function index(){
        $sejarahs = Sejarah::latest()->get()->map(function ($item){
            return[
            'title' => $item->title,
            'deskripsi' => Str($item->deskripsi)->markdown()->sanitizeHtml(),
            ];
            });
        $websetings =collect([WebSeting::first()]);

        return Inertia::render('Sejarah/Index', ['sejarahs'=>$sejarahs, 'websetings'=>$websetings]);
    }
}
