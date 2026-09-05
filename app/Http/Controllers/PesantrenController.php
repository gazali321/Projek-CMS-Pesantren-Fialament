<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AboutMe;
use App\Models\Program;
use App\Models\Registration;
use App\Models\Facility;
use App\Models\Gallery;
use App\Models\Staff;
use App\Models\Post;
use App\Models\Testimonial;
use App\Models\Cta;
use App\Models\WebSeting;
use Filament\Notifications\Notification;
use Illuminate\Http\Request;
use Inertia\Inertia;
class PesantrenController extends Controller
{
    public function index()
    {
        $programs = Program::latest()->take(4)->get();
        $fasilitas = Facility::latest()->take(6)->get();
        
        $galleries = Gallery::latest()->get();
        $testimonis = Testimonial::latest()->get();
        $posts = Post ::latest()->paginate(3)->withQueryString();
        $websetings = collect([WebSeting::first()]);
        $abouts= AboutMe::latest()->get();
        $ctas = Cta::where('is_active', true)->orderBy('sort_order', 'asc')->get();
        $testimonials  = Testimonial::latest()->get();
        return Inertia::render('Home', [
            'programs' => $programs,
            'fasilitas' => $fasilitas,
           
            'galleries' => $galleries,
            'testimonis' => $testimonis,
            'posts' => $posts,
            'websetings' => $websetings,
            'abouts' =>$abouts,
            'ctas' => $ctas,
            'testimonials'=> $testimonials
        ]); 
    }

    // Menyimpan Data Pendaftaran Santri Baru dari Formulir Vue
    public function storeRegistration(Request $request)
    {
        // Validasi input dari form
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'whatsapp_number' => 'required|string|max:20',
            'level' => 'required|string',
        ]);

        // Simpan ke database
        Registration::create([
            'name' => $validated['name'],
            'whatsapp_number' => $validated['whatsapp_number'],
            'level' => $validated['level'],
            'school_origin' => 'Mandiri / Umum',
            'status' => 'pending'
        ]);

        $admin = User::find(1);
        Notification::make()
            ->title('Santri Baru Mendaftar!')
            ->body("{$validated['name']} mendaftar untuk tingkat {$validated['level']}.")
            ->success()
            ->sendToDatabase($admin);

        return redirect()->back()->with('success', 'Pendaftaran berhasil dikirim!');
    }
}
