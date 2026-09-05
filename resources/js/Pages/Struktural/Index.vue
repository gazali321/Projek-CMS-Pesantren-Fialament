<script setup>
import { computed } from 'vue'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
    stafs: {
        type: Array,
        required: true,
        default: () => []
    },
    websetings:{
        type: Object
    }
})

// Memisahkan pengurus berdasarkan rentang level
const pimpinan = computed(() => props.stafs.filter(s => s.level == 0))
const kepala = computed(() => props.stafs.filter(s => s.level >= 1 && s.level <= 5))
const wakil = computed(() => props.stafs.filter(s => s.level >= 6 && s.level <= 10))
const staf = computed(() => props.stafs.filter(s => s.level >= 11))
</script>

<template>
    <AppLayout :websetings ="websetings">
    <section id="struktur" class="py-24 bg-[#f8f4ec]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <div class="text-[#b8892a] text-xs font-semibold tracking-widest uppercase mb-4">— Kepengurusan</div>
                <h2 class="font-serif text-4xl md:text-5xl font-bold text-[#1a4731]">
                    Struktur <span class="italic text-[#b8892a]">Organisasi</span>
                </h2>
                <p class="text-[#4a5e4f] mt-4 text-sm max-w-xl mx-auto">
                    Susunan dewan asatidz dan pengurus yang berdedikasi dalam membimbing dan mengelola kegiatan pendidikan di TPQ Al-Hidayah.
                </p>
            </div>

            <!-- LEVEL 0: Pimpinan Yayasan (Di tengah) -->
            <div v-if="pimpinan.length" class="flex flex-wrap justify-center gap-8 relative z-10">
                <div v-for="s in pimpinan" :key="s.name" class="text-center">
                    <div class="relative inline-block mb-4">
                        <img :src="`/storage/${s.photo}`" :alt="s.name" class="w-32 h-32 md:w-40 md:h-40 rounded-full object-cover ring-4 ring-[#b8892a] mx-auto shadow-lg" />
                        <div class="absolute bottom-0 right-2 w-10 h-10 bg-[#b8892a] rounded-full flex items-center justify-center text-white text-lg shadow-md">★</div>
                    </div>
                    <div class="bg-[#1a4731] text-white px-8 py-4 rounded-2xl inline-block shadow-md">
                        <div class="text-[10px] text-[#e8b84b] uppercase tracking-widest mb-1 font-bold">{{ s.position }}</div>
                        <div class="font-serif font-bold text-lg">{{ s.name }}</div>
                    </div>
                </div>
            </div>

            <!-- GARIS PENGHUBUNG 1 (Muncul jika ada data Kepala) -->
            <div v-if="kepala.length" class="flex flex-col items-center justify-center my-4">
                <div class="w-px h-10 bg-[#d5cfc3]"></div>
                <div class="w-3/4 md:w-1/2 border-t border-[#d5cfc3]"></div>
                <div class="w-px h-6 bg-[#d5cfc3]"></div>
            </div>

            <!-- LEVEL 1-5: Kepala (Grid Card Horizontal) -->
            <div v-if="kepala.length" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 relative z-10">
                <div v-for="s in kepala" :key="s.name"
                     class="bg-white/60 backdrop-blur-sm border border-[#d5cfc3] rounded-2xl p-5 flex items-center gap-5 shadow-sm hover:shadow-md transition-shadow group">
                    <img :src="`/storage/${s.photo}`" :alt="s.name" class="w-20 h-20 rounded-full object-cover ring-2 ring-[#e8e0d0] group-hover:ring-[#b8892a] transition-colors shrink-0" />
                    <div>
                        <div class="text-[11px] text-[#b8892a] font-bold uppercase tracking-wider mb-1">{{ s.position }}</div>
                        <div class="font-serif font-bold text-[#1a4731] text-base leading-snug">{{ s.name }}</div>
                    </div>
                </div>
            </div>

            <!-- GARIS PENGHUBUNG 2 (Muncul jika ada data Wakil) -->
            <div v-if="wakil.length" class="flex flex-col items-center justify-center my-4">
                <div class="w-px h-10 bg-[#d5cfc3]"></div>
                <div class="w-3/4 md:w-1/2 border-t border-[#d5cfc3]"></div>
                <div class="w-px h-6 bg-[#d5cfc3]"></div>
            </div>

            <!-- LEVEL 6-10: Wakil (Grid Card Vertikal sesuai gambar referensi) -->
            <div v-if="wakil.length" class="grid grid-cols-2 md:grid-cols-4 gap-6 relative z-10">
                <div v-for="s in wakil" :key="s.name"
                     class="bg-[#ede8de]/50 border border-[#d5cfc3] rounded-2xl p-6 flex flex-col items-center text-center shadow-sm hover:shadow-md transition-shadow group">
                    <img :src="`/storage/${s.photo}`" :alt="s.name" class="w-20 h-20 rounded-full object-cover ring-2 ring-[#e8e0d0] group-hover:ring-[#b8892a] transition-colors mb-4" />
                    <div class="text-[10px] text-[#b8892a] font-bold uppercase tracking-wider mb-1">{{ s.position }}</div>
                    <div class="font-serif font-bold text-[#1a4731] text-sm leading-snug">{{ s.name }}</div>
                </div>
            </div>

            <!-- GARIS PENGHUBUNG 3 (Muncul jika ada data Staf/Ustadz Biasa) -->
            <div v-if="staf.length" class="flex flex-col items-center justify-center my-4">
                <div class="w-px h-10 bg-[#d5cfc3]"></div>
                <div class="w-3/4 md:w-2/3 border-t border-[#d5cfc3]"></div>
                <div class="w-px h-6 bg-[#d5cfc3]"></div>
            </div>

            <!-- LEVEL 11+: Staf Biasa / Ustadz (Grid Card Vertikal Compact) -->
            <div v-if="staf.length" class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4 relative z-10">
                <div v-for="s in staf" :key="s.name"
                     class="bg-white border border-[#d5cfc3]/50 rounded-xl p-4 flex flex-col items-center text-center hover:border-[#b8892a] transition-colors group">
                    <img :src="`/storage/${s.photo}`" :alt="s.name" class="w-16 h-16 rounded-full object-cover ring-2 ring-[#e8e0d0] mb-3" />
                    <div class="text-[9px] text-[#8a7651] font-bold uppercase tracking-wider mb-1">{{ s.position }}</div>
                    <div class="font-serif font-bold text-[#1a4731] text-sm">{{ s.name }}</div>
                </div>
            </div>

        </div>
    </section>
    </AppLayout>
</template>