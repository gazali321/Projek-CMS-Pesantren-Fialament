<script setup>
import { Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

defineProps({
    berita: {
        type: Array,
        required: true,
        default: () => {}
    },
    websetings:{
        type:Object
    }
})
</script>

<template>
    <AppLayout :websetings="websetings">
    <section id="berita" class="py-10 bg-[#ede8de]">
        <div class="max-w-7xl mx-auto px-6">
            
            <!-- Header Judul -->
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-6 gap-2">
                <div>
                    <div class="text-[#b8892a] text-xs font-semibold tracking-widest uppercase mb-1">— Berita & Kegiatan</div>
                    <h2 class="font-serif text-2xl md:text-4xl font-bold text-[#1a4731]">
                        Kabar Terkini <span class="italic text-[#b8892a]">dari TPQ</span>
                    </h2>
                </div>
                <p class="text-[#4a5e4f] max-w-sm text-xs md:text-sm leading-relaxed hidden md:block">
                    Ikuti perkembangan terbaru dan dokumentasi kegiatan santri.
                </p>
            </div>

            <!-- 
               CONTAINER BERITA:
              - Di HP (default): Menggunakan flex horizontal dengan scroll (overflow-x-auto) jadi bisa digeser ke samping.
              - Di Laptop (md:): Berubah kembali menjadi grid 3 kolom sejajar ke kanan.
            -->
            <div class="flex md:grid md:grid-cols-3 gap-4 overflow-x-auto md:overflow-visible pb-4 snap-x snap-mandatory scrollbar-thin">
                <article v-for="b in berita" :key="b.id"
                         class="min-w-[280px] md:min-w-0 bg-[#fdf9f2] rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300 group border border-[#d5cfc3]/50 flex flex-col justify-between snap-start shrink-0">
                    <div>
                        <!-- Gambar Card -->
                        <div class="h-32 md:h-40 overflow-hidden bg-[#e8e0d0] relative">
                            <img :src="`/storage/${b.image}`" :alt="b.title" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                            <div class="absolute top-2.5 left-2.5">
                                <span class="bg-[#1a4731] text-white text-[9px] font-bold px-2 py-0.5 rounded-full tracking-wider shadow-sm">{{ b.category }}</span>
                            </div>
                        </div>
                        <div class="p-3.5 md:p-5">
                            <div class="flex items-center gap-1.5 mb-1.5 text-[#6b7280] text-[11px] font-medium">
                                <span>📅</span> {{ b.published_at }}
                            </div>
                            <h3 class="font-serif text-base md:text-lg font-bold text-[#1a4731] leading-snug mb-1.5 group-hover:text-[#b8892a] transition-colors line-clamp-1">
                                {{ b.title }}
                            </h3>
                            <p class="text-[#4a5e4f] text-xs leading-relaxed line-clamp-2">
                                {{ b.summary }}
                            </p>
                        </div>
                    </div>
                    <div class="p-3.5 md:p-5 pt-0">
                        <Link :href="`/berita/${b.slug}`" class="text-[#b8892a] text-xs font-semibold hover:text-[#1a4731] transition-colors inline-flex items-center gap-1 group">
                            Baca selengkapnya <span class="group-hover:translate-x-1 transition-transform">→</span>
                        </Link>
                    </div>
                </article>
            </div>

            <!-- Tombol Navigasi Pagination -->
            <div v-if="berita.links && berita.links.length > 3" class="flex justify-center items-center mt-6 gap-1.5 flex-wrap">
                <template v-for="(link, index) in berita.links" :key="index">
                    <Link
                        v-if="link.url"
                        :href="link.url + '#berita'"
                        class="px-3 py-1 text-xs rounded-lg border transition-colors font-medium"
                        :class="link.active ? 'bg-[#1a4731] text-white border-[#1a4731] shadow-sm' : 'bg-[#fdf9f2] text-[#1a4731] border-[#d5cfc3] hover:bg-[#ede8de]'"
                        v-html="link.label"
                    />
                    <span
                        v-else
                        class="px-3 py-1 text-xs rounded-lg border border-[#d5cfc3]/50 bg-[#e8e0d0]/50 text-gray-400 cursor-not-allowed"
                        v-html="link.label"
                    />
                </template>
            </div>

        </div>
    </section>
    </AppLayout>
</template>