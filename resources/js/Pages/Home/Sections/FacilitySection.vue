<script setup>
import LinkButton from '@/Components/Ui/LinkButton.vue'

defineProps({
    fasilitas: {
        type: Array,
        required: true,
        default: () => []
    }
})
</script>

<template>
    <section id="fasilitas" class="py-24 bg-[#f8f4ec]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-14">
                <div class="text-[#b8892a] text-xs font-semibold tracking-widest uppercase mb-4">— Fasilitas TPQ</div>
                <h2 class="font-serif text-4xl md:text-5xl font-bold text-[#1a4731]">
                    Lingkungan Belajar<br><span class="italic">yang Nyaman & Kondusif</span>
                </h2>
            </div>
            <!-- Grid Galeri Fasilitas -->
            <div class="grid grid-cols-2 md:grid-cols-3 gap-3 auto-rows-50">
                <div v-for="(f, i) in fasilitas" :key="f.name"
                     :class="['relative rounded-2xl overflow-hidden group shadow-sm', i === 0 ? 'col-span-2 row-span-2' : '']">
                    <img :src="`/storage/${f.image}`" :alt="f.name" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
                    <div class="absolute inset-0 bg-linear-to-t from-black/60 via-transparent to-transparent" />
                    <div class="absolute bottom-4 left-4">
                        <span class="text-white font-semibold text-sm">{{ f.name }}</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>