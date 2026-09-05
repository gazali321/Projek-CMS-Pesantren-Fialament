<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VisiMisi;
use App\Models\WebSeting;
use Inertia\Inertia;

class VisiMisiController extends Controller
{
    public function index(){
    $visimisis = VisiMisi::latest()->get();
    $websetings =collect([WebSeting::first()]);

    return Inertia::render('VisiMisi/Index', ['visimisis' => $visimisis,'websetings' =>$websetings]);
    }
}
