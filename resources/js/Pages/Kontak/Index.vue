<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import Card from '../../Components/Ui/Card.vue'

defineProps({
  kontaks: {
    type: Array,
    required: true,
    default: () => [],
  },
  websetings: {
    type: Object
  }
})

</script>

<template>
  <AppLayout :websetings="websetings">
    <div class="min-h-screen bg-[#f8f4ec] text-[#1c2b1e]">
      <Navbar />

      <!-- PAGE HEADER -->
      <div class="relative pt-16 overflow-hidden">
        <div v-for="k in kontaks" class="absolute inset-0 bg-cover bg-center"
          :style="`background-image: url('/storage/${k.image_hero}')`" />
        <div class="absolute inset-0 bg-linear-to-r from-[#0d2318]/95 via-[#0d2318]/80 to-[#0d2318]/40" />
        <div class="relative max-w-7xl mx-auto px-6 py-20 text-center">
          <div class="text-[#e8b84b] text-xs font-semibold tracking-widest uppercase mb-3">
            — Hubungi Kami
          </div>
          <h1 class="font-serif text-4xl md:text-5xl lg:text-6xl font-bold text-white leading-tight">
            Kontak & <span class="italic text-[#e8b84b]">Lokasi</span>
          </h1>
          <p class="text-[#a8c4ad] text-lg mt-5 max-w-xl mx-auto leading-relaxed">
            Informasi kontak dan alamat lengkap kami yang dapat Anda hubungi.
          </p>
        </div>
      </div>

      <!-- MAIN DATA KONTAK -->
      <section class="max-w-7xl mx-auto px-6 py-20">

        <!-- Loop setiap data lokasi dari database -->
        <div v-for="(k, index) in kontaks" :key="index" class="mb-24 last:mb-0">

          <!-- Judul Lokasi (Misal: Kantor Pusat / Kampus 1) -->
          <!-- <div class="text-center mb-10">
          <h2 class="text-3xl font-serif font-bold text-[#1a4731] inline-block relative">
            {{ k.footer_lokasi }}
            <span class="absolute -bottom-3 left-1/2 -translate-x-1/2 w-12 h-1 bg-[#e8b84b] rounded-full"></span>
          </h2>
        </div> -->

          <!-- Grid Cards (Dipecah per informasi) -->
          <div class="grid md:grid-cols-3 gap-6 mb-12">

            <!-- Card Alamat -->
            <div
              class="bg-[#fdf9f2] border border-[#d5cfc3] rounded-2xl p-8 shadow-sm text-center flex flex-col items-center hover:-translate-y-1 transition-transform">
              <div
                class="w-14 h-14 bg-[#1a4731]/10 text-[#1a4731] rounded-full flex items-center justify-center text-2xl mb-4">
                📍
              </div>
              <div class="text-[#b8892a] text-xs font-bold uppercase tracking-widest mb-3">Alamat Lengkap</div>
              <div class="text-[#6b7280] text-sm leading-relaxed">
                {{ k.footer_lokasi }}
              </div>
            </div>

            <!-- Card Telepon -->
            <div
              class="bg-[#fdf9f2] border border-[#d5cfc3] rounded-2xl p-8 shadow-sm text-center flex flex-col items-center hover:-translate-y-1 transition-transform">
              <div
                class="w-14 h-14 bg-[#1a4731]/10 text-[#1a4731] rounded-full flex items-center justify-center text-2xl mb-4">
                📞
              </div>
              <div class="text-[#b8892a] text-xs font-bold uppercase tracking-widest mb-3">No. Telepon</div>
              <div class="font-semibold text-[#1a4731] text-lg">
                {{ k.footer_kontak }}
              </div>
            </div>

            <!-- Card Tautan / Link -->
            <div
              class="bg-[#fdf9f2] border border-[#d5cfc3] rounded-2xl p-8 shadow-sm text-center flex flex-col items-center hover:-translate-y-1 transition-transform">
              <div
                class="w-14 h-14 bg-[#1a4731]/10 text-[#1a4731] rounded-full flex items-center justify-center text-2xl mb-4">
                ✉️
              </div>
              <div class="text-[#b8892a] text-xs font-bold uppercase tracking-widest mb-3">Email</div>

              <div class="font-semibold text-[#1a4731] text-lg mb-3">
                {{ k.footer_addres }}
              </div>

              <a v-if="k.footer_addres" :href="`mailto:${k.footer_addres}`"
                class="inline-block mt-2 text-sm font-semibold text-white bg-[#1a4731] hover:bg-[#143a28] px-6 py-2.5 rounded-full transition-colors">
                Kirim Email →
              </a>
              <div v-else class="text-[#6b7280] text-sm mt-2">Tidak ada email</div>
            </div>

          </div>

          <!-- Card Peta (Iframe/Kyfrem) -->
          <div class="bg-[#fdf9f2] border border-[#d5cfc3] rounded-2xl p-4 shadow-sm">
            <div class="rounded-xl overflow-hidden bg-[#e8e0d0] relative h-[400px]">
              <iframe title="Peta Lokasi" :src="k.footer_link" width="100%" height="100%" style="border: 0;"
                allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                class="absolute inset-0 w-full h-full"></iframe>
            </div>
          </div>

        </div>

        <!-- Pesan jika data kosong -->
        <div v-if="!kontaks.length"
          class="text-center py-20 text-[#6b7280] bg-[#fdf9f2] border border-[#d5cfc3] rounded-2xl">
          Belum ada data kontak yang ditambahkan dari panel admin.
        </div>

      </section>

      <Footer />
    </div>
  </AppLayout>
</template>