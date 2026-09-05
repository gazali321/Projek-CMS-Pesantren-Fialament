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
        Schema::create('web_setings', function (Blueprint $table) {
            $table->id();
            $table->string('hero-title');
            $table->string('hero_tahun');
            $table->string('hero_deskripsi');
            $table->string('image_hero');
            $table->string('tombol_texs');
            $table->string('tombol_url');

            //navigasi
            $table->string('nav_title');
            $table->string('image_logo');

            //footer
            $table->string('footer_title');
            $table->string('footer_lokasi');
            $table->string('footer_link');
            $table->string('footer_kontak');
            $table->string('footer_addres');
            $table->string('footer_facbok');
            $table->string('footer_tiktok');
            $table->string('footer_instagram');
            $table->string('footer_yutube');
            $table->string('footer_hakcipta');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('web_setings');
    }
};
