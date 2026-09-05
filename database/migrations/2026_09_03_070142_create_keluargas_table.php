<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('keluargas', function (Blueprint $table) {
            $table->id();
            // Nama lengkap beserta gelar
            $table->string('nama');

            // Pendiri / Penerus
            $table->string('kategori');

            // Peran tokoh
            $table->string('peran');

            // Tahun atau periode perjuangan
            $table->string('tahun')->nullable();

            // Foto tokoh
            $table->string('foto')->nullable();

            // URL untuk halaman detail
            $table->string('slug')->unique();

            // Deskripsi singkat
            $table->text('deskripsi')->nullable();

            // Biografi lengkap
            $table->longText('biografi')->nullable();

            // Mengatur urutan tampil
            $table->unsignedInteger('urutan')->default(0);

            // Tampilkan / sembunyikan
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keluargas');
    }
};
