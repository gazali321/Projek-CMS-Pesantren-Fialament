<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\WebSeting;
use Inertia\Inertia;

class PostController extends Controller
{
    public function index()
    {
        $berita = Post::latest()->get();
        $websetings = collect([WebSeting::first()]);
        return Inertia::render('Berita/Index', ['berita' => $berita, 'websetings' => $websetings]);
    }
    public function show($slug)
    {
        // 1. Ambil berita utama berdasarkan slug
        $berita = Post::where('slug', $slug)->firstOrFail();

        // 2. Ambil berita terkait (kategori sama, tapi bukan berita yang sedang dibuka)
        $terkait = Post::where('category', $berita->category)
            ->where('id', '!=', $berita->id)
            ->latest()
            ->take(3)
            ->get();

        // 3. Ambil konfigurasi web untuk layout (navbar/footer)
        $websetings = collect([WebSeting::first()]);

        // 4. Kirim data ke file Vue (Inertia)
        return Inertia::render('Berita/Post-Detail', [
            'berita' => $berita,
            'terkait' => $terkait,
            'websetings' => $websetings,
        ]);
    }
}
