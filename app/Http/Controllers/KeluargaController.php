<?php

namespace App\Http\Controllers;

use App\Models\Keluarga;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\WebSeting;
class KeluargaController extends Controller
{
    public function index()
    {
        $keluargas=Keluarga::latest()->get();
        $websetings =collect([WebSeting::first()]);

        return Inertia::render('Keluarga/Index', [
            'keluargas' =>$keluargas,
            'websetings' =>$websetings
        ]);
    }

    public function show($slug)
{
    $keluarga = Keluarga::where('slug', $slug)
        ->where('status', true)
        ->firstOrFail();

        $websetings =collect([WebSeting::first()]);

    return Inertia::render('Keluarga/Show', [
        'keluarga' => $keluarga,
        'websetings' => $websetings,
    ]);
}
}
