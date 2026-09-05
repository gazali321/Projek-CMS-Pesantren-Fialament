<script setup>
import { Link } from '@inertiajs/vue3';
// Jika kamu punya custom component LinkButton, kamu bisa import di sini:
import LinkButton from '@/Components/Ui/LinkButton.vue'

defineProps({
    ctas: {
        type: Array,
        required: true,
        default: () => []
    },
})
</script>

<template>
    <!-- Hanya menampilkan data CTA yang is_active = 1 (bisa difilter dari controller juga) -->
    <section v-for="cta in ctas" :key="cta.id" class="py-24 bg-[#143a28] relative overflow-hidden">
        
        <!-- Elemen Dekorasi Background (Opsional agar tidak terlalu polos) -->
        <div class="absolute top-0 right-0 -mt-20 -mr-20 w-96 h-96 bg-[#1a4731] rounded-full blur-3xl opacity-50 pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 md:gap-16 items-center relative z-10">

            <!-- Kiri: Bagian Teks CTA -->
            <div>
                <!-- Badge -->
                <div v-if="cta.badge" class="text-[#e8b84b] text-xs font-semibold tracking-widest uppercase mb-4">
                    — {{ cta.badge }}
                </div>

                <!-- Title -->
                <h2 class="font-serif text-4xl md:text-5xl font-bold text-white leading-tight mb-6">
                    {{ cta.title }}
                </h2>

                <!-- Deskripsi -->
                <p class="text-[#a8c4ad] text-base md:text-lg leading-relaxed mb-10 max-w-lg">
                    {{ cta.deskripsi }}
                </p>

                <!-- Tombol (Bisa diganti menggunakan <LinkButton> milikmu jika ada) -->
                <div>
                    <LinkButton :url="cta.button_url" :text="cta.button_texs"/>
                </div>
                    
            </div>

            <!-- Kanan: Bagian Gambar -->
            <!-- Tambahkan justify-self-center dan max-w-sm atau max-w-md di sini -->
            <div class="relative group w-full max-w-sm md:max-w-md mx-auto md:ml-auto md:mr-0 mt-8 md:mt-0">
                <!-- Aksen kotak di belakang gambar -->
                <div class="absolute inset-0 bg-[#e8b84b] rounded-2xl transform translate-x-4 translate-y-4 opacity-20 transition-transform duration-500 group-hover:translate-x-6 group-hover:translate-y-6"></div>
                
                <!-- Gambar Utama (Tambahkan aspect ratio jika ingin bentuknya konsisten, misal aspect-[4/3]) -->
                <img v-if="cta.image" :src="`/storage/${cta.image}`" :alt="cta.title" 
                     class="relative z-10 w-full h-auto aspect-4/3 object-cover rounded-2xl shadow-2xl" />
            </div>

        </div>
    </section>
</template>