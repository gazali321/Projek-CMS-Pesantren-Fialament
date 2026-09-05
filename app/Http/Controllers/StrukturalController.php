<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Staff;
use App\Models\WebSeting;
class StrukturalController extends Controller
{
    public function index (){
        $stafs = Staff::latest()->get();
                $websetings =collect([WebSeting::first()]);

        return Inertia::render('Struktural/Index',[
             'stafs' => $stafs, 'websetings' =>$websetings
        ]);
    }
}
