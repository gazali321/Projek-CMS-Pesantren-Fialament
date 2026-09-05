<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Program;
use App\Models\WebSeting;
use Inertia\Inertia;

class ProgramController extends Controller
{
    public function index(){
        $programs = Program::latest()->get();
        $websetings = collect([WebSeting::first()]);
           
        return Inertia::render('Programs/Index',['programs'=>$programs, 'websetings'=>$websetings]);
    }
}
