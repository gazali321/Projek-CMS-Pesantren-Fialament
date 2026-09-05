<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;
use Illuminate\Support\Str;
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    
    
        $posts = [
            [
                'title' => 'Penerimaan Santri Baru Tahun Ajaran 2026/2027 Resmi Dibuka',
                'category' => 'Pengumuman',
                'summary' => 'Pondok Pesantren membuka pendaftaran santri baru gelombang pertama dengan berbagai fasilitas unggulan dan program tahfidz intensif.',
                'content' => '<p>Pondok Pesantren kembali membuka kesempatan bagi putra-putri terbaik bangsa untuk bergabung menjadi bagian dari keluarga besar santri. Tahun ajaran 2026/2027 ini, kami menyediakan kuota terbatas untuk program Madrasah Diniyah dan TPQ.</p><p>Pendaftaran dapat dilakukan secara online melalui website resmi atau datang langsung ke sekretariat pendaftaran di kompleks pesantren setiap jam kerja pukul 08.00 - 15.00 WITA.</p>',
                'image' => 'posts/default-1.jpg',
                'published_at' => '2026-06-01',
            ],
            [
                'title' => 'Santri TPQ Meraih Juara 1 Lomba Musabaqah Tilawatil Quran Tingkat Kabupaten',
                'category' => 'Prestasi',
                'summary' => 'Kabar membanggakan datang dari santri TPQ yang berhasil menyabet juara pertama dalam ajang MTQ tingkat kabupaten.',
                'content' => '<p>Prestasi gemilang kembali ditorehkan oleh santri didikan kita. Ananda Ahmad Zaki berhasil keluar sebagai juara pertama dalam cabang lomba Tilawah Anak-anak pada ajang MTQ tingkat Kabupaten Lombok Barat.</p><p>Keberhasilan ini merupakan buah dari kedisiplinan santri dalam mengikuti bimbingan mengaji harian serta dukungan penuh dari para ustadz dan ustadzah.</p>',
                'image' => 'posts/default-2.jpg',
                'published_at' => '2026-06-10',
            ],
            [
                'title' => 'Kegiatan Pesantren Kilat dan Silaturahim Wali Santri',
                'category' => 'Kegiatan',
                'summary' => 'Menjalin sinergi antara pengasuh pondok dan orang tua santri melalui kegiatan silaturahim serta evaluasi belajar.',
                'content' => '<p>Pihak pesantren mengadakan kegiatan silaturahim akbar bersama seluruh wali santri. Acara ini bertujuan untuk memaparkan perkembangan akademik serta metode pembinaan akhlak santri selama berada di asrama.</p><p>Selain itu, para wali santri juga diajak berdialog langsung dengan para dewan guru guna mendiskusikan program pengembangan bahasa dan tahfidz quran.</p>',
                'image' => 'posts/default-3.jpg',
                'published_at' => '2026-06-18',
            ],
            [
                'title' => 'Pelatihan Pembuatan Kaligrafi dan Seni Islam untuk Santri',
                'category' => 'Kegiatan',
                'summary' => 'Mengasah kreativitas seni rupa Islam, santri antusias mengikuti pelatihan kaligrafi bersama seniman lokal.',
                'content' => '<p>Sebagai bagian dari kegiatan ekstrakurikuler seni, pondok pesantren mengadakan workshop kaligrafi Arab dasar hingga tingkat lanjut. Kegiatan ini diikuti oleh puluhan santri dari berbagai tingkat kelas.</p><p>Tujuannya adalah tidak hanya melatih keindahan menulis ayat suci Al-Qur\'an, tetapi juga menumbuhkan kecintaan terhadap seni Islam sejak dini.</p>',
                'image' => 'posts/default-4.jpg',
                'published_at' => '2026-06-25',
            ],
            [
                'title' => 'Ujian Akhir Semester TPQ Berjalan Khidmat dan Lancar',
                'category' => 'Pengumuman',
                'summary' => 'Evaluasi akhir tahun ajaran TPQ dilaksanakan secara serentak dengan menguji kemampuan hafalan surah pendek dan bacaan shalat.',
                'content' => '<p>Seluruh santri TPQ mengikuti Ujian Akhir Semester (UAS) yang mencakup uji baca Al-Qur\'an (murottal), praktik ibadah harian, serta hafalan doa-doa pilihan.</p><p>Para penguji melaporkan adanya peningkatan kualitas bacaan yang signifikan dibanding semester sebelumnya berkat metode Iqra\' dan tajwid yang diterapkan secara disiplin.</p>',
                'image' => 'posts/default-5.jpg',
                'published_at' => '2026-07-02',
            ],
            [
                'title' => 'Bakti Sosial Santri Bersih-Bersih Masjid Sekitar Pesantren',
                'category' => 'Kegiatan',
                'summary' => 'Wujud pengabdian kepada masyarakat, santri terjun langsung membersihkan fasilitas umum dan tempat ibadah warga.',
                'content' => '<p>Ratusan santri bersama para ustadz melaksanakan program bakti sosial membersihkan lingkungan masjid dan musholla di sekitar kawasan desa. Kegiatan ini rutin diadakan setiap akhir bulan.</p><p>Warga sekitar menyambut baik kegiatan ini karena menanamkan nilai-nilai kepedulian sosial dan gotong royong kepada para santri sejak usia muda.</p>',
                'image' => 'posts/default-6.jpg',
                'published_at' => '2026-07-15',
            ],
            [
                'title' => 'Peringatan Tahun Baru Islam 1448 H Diisi dengan Tabligh Akbar',
                'category' => 'Kegiatan',
                'summary' => 'Pesantren menyemarakkan Tahun Baru Hijriyah dengan pawai obor damai dan ceramah keagamaan.',
                'content' => '<p>Dalam rangka menyambut 1 Muharram 1448 Hijriyah, pondok pesantren menggelar acara pawai obor keliling desa yang dilanjutkan dengan tabligh akbar bersama penceramah undangan.</p><p>Acara ini sarat akan makna hijrah, mengajak para santri untuk senantiasa memperbaiki diri dan meningkatkan semangat menuntut ilmu agama.</p>',
                'image' => 'posts/default-7.jpg',
                'published_at' => '2026-07-20',
            ],
            [
                'title' => 'Prestasi Membanggakan: Tiga Santri Berhasil Khatam Al-Qur\'an 30 Juz',
                'category' => 'Prestasi',
                'summary' => 'Pencapaian luar biasa dari program karantina tahfidz, tiga santri resmi diwisuda setelah menyelesaikan hafalan 30 juz.',
                'content' => '<p>Suasana haru dan bangga menyelimuti aula pesantren tatkala tiga orang santri berhasil menyelesaikan setoran hafalan Al-Qur\'an hingga 30 juz di hadapan para penguji.</p><p>Pencapaian ini diharapkan dapat menjadi motivasi bagi santri-santri lainnya untuk lebih giat menghafalkan kitab suci Al-Qur\'an.</p>',
                'image' => 'posts/default-8.jpg',
                'published_at' => '2026-08-05',
            ],
            [
                'title' => 'Jadwal Kegiatan Ekstrakurikuler Bulanan Resmi Dirilis',
                'category' => 'Pengumuman',
                'summary' => 'Pihak pengelola merilis jadwal baru untuk kegiatan pramuka, pidato tiga bahasa, dan pelatihan komputer santri.',
                'content' => '<p>Untuk mendukung tumbuh kembang bakat santri di luar jam pelajaran utama, pengurus asrama telah menetapkan jadwal resmi ekstrakurikuler bulanan.</p><p>Mulai dari latihan pidato (Muhadharah) dua bahasa, pramuka islami, hingga dasar-dasar komputer kini terintegrasi dalam jadwal mingguan santri.</p>',
                'image' => 'posts/default-9.jpg',
                'published_at' => '2026-08-12',
            ],
        ];

        foreach ($posts as $post) {
            Post::create([
                'title' => $post['title'],
                'slug' => Str::slug($post['title']), // Membuat slug otomatis dari title
                'category' => $post['category'],
                'summary' => $post['summary'],
                'content' => $post['content'],
                'image' => $post['image'],
                'published_at' => $post['published_at'],
            ]);
        }
    }
}
