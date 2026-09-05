<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
    berita: Object,
    terkait: Array,
    websetings: Object
})

// Warna Badge Berdasarkan Kategori Database
const kategoriColor = {
    Pengumuman: "bg-blue-100 text-blue-800",
    Kegiatan: "bg-emerald-100 text-emerald-800",
    Prestasi: "bg-amber-100 text-amber-800",
}
</script>

<template>
    <AppLayout :websetings="websetings">
        <!-- Menggunakan 'berita.title' -->
        <Head :title="berita.title + ' - TPQ Al-Hidayah'" />

        <div class="min-h-screen bg-[#f8f4ec]">

            <!-- Hero Image Berita -->
            <div class="relative h-[50vh] min-h-[360px] pt-16 overflow-hidden bg-[#1a4731]">
                <!-- Menggunakan 'berita.image' -->
                <img
                    :src="`/storage/${berita.image}`"
                    :alt="berita.title"
                    class="w-full h-full object-cover opacity-70"
                />
                <div class="absolute inset-0 bg-gradient-to-t from-[#0d2318]/80 via-[#0d2318]/30 to-transparent" />
                <div class="absolute bottom-0 left-0 right-0 max-w-4xl mx-auto px-6 pb-10">
                    <div class="flex items-center gap-3 mb-4">
                        <!-- Menggunakan 'berita.category' -->
                        <span :class="['text-[10px] font-bold px-3 py-1 rounded-full tracking-wider', kategoriColor[berita.category] ?? 'bg-gray-100 text-gray-800']">
                            {{ berita.category }}
                        </span>
                        <!-- Menggunakan 'berita.published_at' -->
                        <span class="text-[#c5d4c8] text-sm">{{ berita.published_at }}</span>
                    </div>
                    <!-- Menggunakan 'berita.title' -->
                    <h1 class="font-serif text-3xl md:text-4xl lg:text-5xl font-bold text-white leading-tight">
                        {{ berita.title }}
                    </h1>
                </div>
            </div>

            <!-- Content Area -->
            <div class="max-w-7xl mx-auto px-6 py-14">
                <div class="grid lg:grid-cols-[1fr_320px] gap-12 items-start">

                    <!-- Main Article -->
                    <article class="bg-white p-8 md:p-10 rounded-2xl shadow-sm border border-[#d5cfc3]/50">
                        
                        <!-- Meta Bar -->
                        <div class="flex flex-wrap items-center gap-4 mb-8 pb-6 border-b border-[#d5cfc3]">
                            <div>
                                <div class="text-xs text-[#6b7280]">Tanggal Publikasi</div>
                                <div class="text-sm font-semibold text-[#1a4731]">
                                    {{ berita.published_at }}
                                </div>
                            </div>
                        </div>

                        <!-- Menggunakan 'berita.summary' -->
                        <p class="font-serif text-xl text-[#1a4731] leading-relaxed mb-8 italic">
                            {{ berita.summary }}
                        </p>

                        <!-- Menggunakan 'berita.content' -->
                        <div class="text-[#3d5044] leading-[1.85] text-[16px] space-y-6 prose max-w-none" v-html="berita.content"></div>

                        <!-- Back Link -->
                        <div class="mt-12 pt-6 border-t border-[#d5cfc3]">
                            <Link
                                href="/berita"
                                class="inline-flex items-center gap-2 text-sm font-semibold text-[#b8892a] hover:underline underline-offset-4"
                            >
                                ← Kembali
                            </Link>
                        </div>
                    </article>

                    <!-- Sidebar -->
                    <aside class="space-y-8 lg:sticky lg:top-24">
                        
                        <!-- Berita Terkait -->
                        <div class="bg-[#fdf9f2] border border-[#d5cfc3] rounded-2xl p-6">
                            <h3 class="font-serif text-lg font-bold text-[#1a4731] mb-5">
                                Berita Terkait
                            </h3>
                            <div class="space-y-4">
                                <div v-if="terkait.length === 0" class="text-sm text-gray-500 italic">
                                    Tidak ada berita terkait.
                                </div>
                                <Link
                                    v-for="b in terkait"
                                    :key="b.id"
                                    :href="`/berita/${b.slug}`"
                                    class="flex gap-3 group"
                                >
                                    <div class="w-20 h-16 rounded-xl overflow-hidden flex-shrink-0 bg-[#e8e0d0]">
                                        <img
                                            :src="`/storage/${b.image}`"
                                            :alt="b.title"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                        />
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="text-[10px] text-[#b8892a] font-bold uppercase tracking-wide mb-1">
                                            {{ b.category }}
                                        </div>
                                        <div class="text-sm font-serif font-semibold text-[#1a4731] leading-snug group-hover:text-[#b8892a] transition-colors line-clamp-2">
                                            {{ b.title }}
                                        </div>
                                    </div>
                                </Link>
                            </div>
                        </div>

                    </aside>
                </div>
            </div>

        </div>
    </AppLayout>
</template>