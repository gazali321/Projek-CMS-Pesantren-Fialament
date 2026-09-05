<script setup>
import { ref, computed, watch } from 'vue'

const props = defineProps({
  galleries: {
    type: Array,
    required: true,
    default: () => []
  }
})

// State untuk Tab, Carousel, dan Lightbox
const galleryTab = ref("Semua");
const currentIndex = ref(0);
const lightbox = ref(null);

// Daftar Tab Dinamis
const galleryTabs = computed(() => {
  const tabs = new Set(props.galleries.map(g => g.kategori))
  return ["Semua", ...tabs]
})

// Data yang difilter berdasarkan tab
const filteredGallery = computed(() => {
  if (galleryTab.value === "Semua") {
    return props.galleries;
  }
  return props.galleries.filter(g => g.kategori === galleryTab.value);
});

// Reset slider ke posisi awal (tengah) setiap kali tab kategori diubah
watch(galleryTab, () => {
  currentIndex.value = 0;
});

// Fungsi Navigasi
const next = () => {
  if (filteredGallery.value.length === 0) return;
  currentIndex.value = (currentIndex.value + 1) % filteredGallery.value.length;
}

const prev = () => {
  if (filteredGallery.value.length === 0) return;
  currentIndex.value = (currentIndex.value - 1 + filteredGallery.value.length) % filteredGallery.value.length;
}

const getCardStyle = (index) => {
  const total = filteredGallery.value.length;
  if (0 === total) return 'hidden';

  let diff = index - currentIndex.value;

  // Logika perputaran (loop) 
  if (diff > Math.floor(total / 2)) diff -= total;
  if (diff < -Math.ceil(total / 2)) diff += total;

  if (0 === diff) {
    // Tengah (1) - Fokus utama
    return 'z-40 scale-100 translate-x-0 opacity-100 grayscale-0 shadow-2xl';
  } else if (1 === diff) {
    // Kanan (1)
    return 'z-40 scale-[0.85] translate-x-[75%] md:translate-x-[90%] opacity-80 grayscale shadow-xl cursor-pointer hover:grayscale-0';
  } else if (-1 === diff) {
    // Kiri (1)
    return 'z-40 scale-[0.85] -translate-x-[75%] md:-translate-x-[90%] opacity-80 grayscale shadow-xl cursor-pointer hover:grayscale-0';
  } else if (2 === diff) {
    // Kanan (2) - Paling ujung
    return 'z-30 scale-[0.7] translate-x-[135%] md:translate-x-[160%] opacity-50 grayscale shadow-md cursor-pointer hover:grayscale-0';
  } else if (-2 === diff) {
    // Kiri (2) - Paling ujung
    return 'z-30 scale-[0.7] -translate-x-[135%] md:-translate-x-[160%] opacity-50 grayscale shadow-md cursor-pointer hover:grayscale-0';
  }

  // Sembunyikan elemen ke-6 dan seterusnya jika data banyak
  return 'opacity-0 scale-[0.4] z-0 pointer-events-none';
}

// Aksi ketika kartu diklik
const handleCardClick = (index, item) => {
  if (currentIndex.value === index) {
    // Jika mengeklik gambar tengah, buka Lightbox
    lightbox.value = item;
  } else {
    // Jika mengeklik gambar samping, jadikan gambar tersebut ke tengah
    currentIndex.value = index;
  }
}
</script>

<template>
  <section id="gallery" class="py-24 bg-[#f8f4ec] overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">

      <!-- Bagian Header & Tabs -->
      <div class="text-center mb-16">
        <div class="text-[#b8892a] text-xs font-semibold tracking-widest uppercase mb-4">— Galeri Foto</div>
        <h2 class="font-serif text-4xl md:text-5xl font-bold text-[#1a4731] leading-tight mb-8">
          Momen & <span class="italic">Aktivitas</span>
        </h2>

        <!-- Tab Kategori -->
        <div class="flex flex-wrap justify-center gap-2">
          <button v-for="tab in galleryTabs" :key="tab" @click="galleryTab = tab"
            :class="['px-6 py-2 rounded-full text-sm font-semibold transition-all', galleryTab === tab ? 'bg-[#1a4731] text-white shadow-md' : 'bg-[#ede8de] text-[#3d5044] hover:bg-[#e8e0d0]']">
            {{ tab }}
          </button>
        </div>
      </div>

      <!-- Carousel / 3D Coverflow -->
      <div class="relative w-full h-[400px] md:h-[500px] flex items-center justify-center">

        <!-- Tombol Kiri -->
        <button @click="prev"
          class="absolute left-0 md:left-10 z-50 w-12 h-12 bg-[#3d5044]/80 hover:bg-[#1a4731] text-white rounded-full flex items-center justify-center transition-colors shadow-lg">
          <svg class="w-6 h-6 pr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
          </svg>
        </button>

        <!-- Area Kartu Galeri -->
        <div v-if="filteredGallery.length > 0" class="relative w-full h-full flex items-center justify-center">
          <div v-for="(g, index) in filteredGallery" :key="g.id" @click="handleCardClick(index, g)"
            :class="['absolute w-60 h-80 md:w-72 md:h-96 rounded-2xl overflow-hidden transition-all duration-500 ease-out flex flex-col', getCardStyle(index)]">

            <!-- Gambar -->
            <img :src="`/storage/${g.image}`" :alt="g.title" class="w-full h-full object-cover" />

            <!-- Overlay Informasi (Hanya muncul jelas di kartu tengah) -->
            <div
              class="absolute inset-0 bg-gradient-to-t from-[#1a4731]/90 via-black/20 to-transparent flex flex-col justify-end p-5 opacity-0 transition-opacity duration-300"
              :class="{ 'opacity-100': currentIndex === index }">
              <div class="text-[#e8b84b] text-[10px] font-bold uppercase tracking-widest mb-1">{{ g.kategori }}</div>
              <div class="text-white font-semibold text-lg leading-tight">{{ g.title }}</div>

              <!-- Ikon Zoom -->
              <div
                class="absolute top-4 right-4 w-8 h-8 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center">
                <span class="text-white text-sm">⤢</span>
              </div>
            </div>

          </div>
        </div>

        <!-- Teks jika galeri kosong pada kategori tersebut -->
        <div v-else class="text-center text-[#3d5044]/60 italic font-medium">
          Belum ada foto untuk kategori ini.
        </div>

        <!-- Tombol Kanan -->
        <button @click="next"
          class="absolute right-0 md:right-10 z-50 w-12 h-12 bg-[#3d5044]/80 hover:bg-[#1a4731] text-white rounded-full flex items-center justify-center transition-colors shadow-lg">
          <svg class="w-6 h-6 pl-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
          </svg>
        </button>
      </div>

    </div>

    <!-- Modal Lightbox (Muncul saat gambar tengah diklik) -->
    <transition enter-active-class="transition duration-300 ease-out" enter-from-class="opacity-0 scale-95"
      enter-to-class="opacity-100 scale-100" leave-active-class="transition duration-200 ease-in"
      leave-from-class="opacity-100 scale-100" leave-to-class="opacity-0 scale-95">
      <div v-if="lightbox"
        class="fixed inset-0 z-[60] flex items-center justify-center bg-black/95 p-4 md:p-10 backdrop-blur-sm"
        @click="lightbox = null">
        <button
          class="absolute top-6 right-6 md:top-10 md:right-10 text-white/50 hover:text-white text-4xl transition-colors">&times;</button>
        <div class="relative w-full max-w-5xl flex flex-col items-center">
          <img :src="`/storage/${lightbox.image}`" :alt="lightbox.title"
            class="max-h-[85vh] object-contain rounded-xl shadow-2xl" @click.stop />
          <div class="mt-4 text-center">
            <span class="bg-[#1a4731] text-white px-3 py-1 text-xs rounded-full uppercase tracking-widest font-bold">{{
              lightbox.kategori }}</span>
            <h3 class="text-white text-xl font-medium mt-2">{{ lightbox.title }}</h3>
          </div>
        </div>
      </div>
    </transition>
  </section>
</template>