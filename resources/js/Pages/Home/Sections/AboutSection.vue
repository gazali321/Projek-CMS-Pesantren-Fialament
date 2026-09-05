<script setup>
defineProps({
    abouts: {
        type: Array,
        required: true,
        default: () => []
    }
})

</script>

<template>
    <section v-for="about in abouts" :key="about.id" id="tentang" class="py-24 bg-[#f8f4ec]">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">

            <!-- Area Gambar -->
            <!-- Area Gambar -->
            <div class="relative w-11/12 max-w-394px mx-auto">
                <!-- Gambar utama -->
                <div class="aspect-4/5 rounded-2xl overflow-hidden shadow-lg">
                    <img :src="`/storage/${about.image}`" alt="Santri sedang mengaji"
                        class="w-full h-full object-cover" />
                </div>

                <!-- Lencana (Badge) Mengambang -->
                <div
                    class="absolute -bottom-6 -right-6 md:-right-8 bg-[#1a4731] text-white rounded-2xl p-5 md:p-6 shadow-xl max-w-200px md:max-w-220px">
                    <div class="font-serif text-3xl md:text-4xl font-bold text-[#e8b84b]">{{ about.about_tahun_ngabdi }}
                    </div>
                    <div class="text-xs md:text-sm text-[#a8c4ad] mt-1">{{ about.about_kata }}</div>
                </div>

                <!-- Elemen Dekorasi Kotak Garis -->
                <div
                    class="absolute -top-4 -left-4 w-20 h-20 md:w-24 md:h-24 border-2 border-[#b8892a]/40 rounded-2xl -z-10" />
            </div>

            <!-- Area Teks -->
            <div>
                <div class="text-[#b8892a] text-xs font-semibold tracking-widest uppercase mb-4">— Tentang TPQ</div>
                <h2 class="font-serif text-4xl md:text-5xl font-bold text-[#1a4731] leading-tight mb-6">
                    {{ about.about_title }}
                </h2>
                <p class="text-[#4a5e4f] leading-relaxed mb-5 text-[15px]">
                    {{ about.about_deskripsi }}
                </p>
                <!-- Label Fokus Keilmuan -->
                <div class="flex flex-wrap gap-4">
                    <!-- 1. Looping "about.stats" karena nama Repeater-nya adalah 'stats' -->
                    <span v-for="(s, index) in about.stats" :key="index"
                        class="bg-[#e8e0d0] text-[#1a4731] text-xs font-semibold px-4 py-2 rounded-full shadow-sm">

                        <!-- 2. Panggil "s.fitur" karena nama TextInput di dalamnya adalah 'fitur' -->
                        {{ s.fitur }}

                    </span>
                </div>
            </div>

        </div>
    </section>
</template>