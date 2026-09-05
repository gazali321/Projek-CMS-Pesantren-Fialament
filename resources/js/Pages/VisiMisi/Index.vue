<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'

defineProps({
    visimisis: {
        type: Array,
        required: true,
        default: () => []
    },
    websetings:
    {
        type:Array
    }
})
</script>

<template>
    <AppLayout :websetings="websetings">
    <section v-for="item in visimisis" :key="visimisis.id" id="visi-misi" class="py-24 bg-[#22352c] text-white">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-start">

            <!-- Kiri: Visi & Misi -->
            <div>
                <div class="text-[#e8b84b] text-xs font-semibold tracking-widest uppercase mb-4">— Visi & Misi</div>
                <h2 class="font-serif text-4xl md:text-5xl font-bold mb-10">Landasan <span
                        class="text-[#e8b84b] italic">Perjuangan</span></h2>

                <!-- Kotak Visi -->
                <div class="bg-[#1a4731] border border-[#2a5a3f] p-8 rounded-2xl mb-6 shadow-md">
                    <h3 class="font-serif text-2xl font-bold text-[#e8b84b] mb-4">Visi</h3>
                    <p class="text-[#a8c4ad] leading-relaxed text-[15px]">
                        {{ item.visi }}
                    </p>
                </div>

                <!-- Kotak Misi -->
                <div class="bg-[#1a4731] border border-[#2a5a3f] p-8 rounded-2xl shadow-md">
                    <h3 class="font-serif text-2xl font-bold text-[#e8b84b] mb-4">Misi</h3>
                    <ul class="space-y-4 text-[#a8c4ad] text-[15px]">

                        <!-- Tambahkan v-for di sini untuk melooping array JSON -->
                        <li v-for="(data, index) in item.misi" :key="index" class="flex items-start gap-3">
                            <span class="text-[#e8b84b] font-bold mt-0.5">✓</span>

                            <!-- Panggil item.list karena nama key di JSON kamu adalah "list" -->
                            <span>{{ data.list }}</span>
                        </li>

                    </ul>
                </div>
            </div>

            <!-- Kanan: 6 Nilai Inti -->
            <div class="md:pt-16">
                <div class="text-center md:text-left mb-8">
                    <h3 class="font-serif text-3xl font-bold"> <span class="text-[#e8b84b] italic">{{ item.title
                            }}</span></h3>
                    <p class="text-[#a8c4ad] mt-3 text-sm">{{ item.deskripsi }}</p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div v-for="(data, index) in item.point" :key="index"
                        class="bg-[#1a4731] hover:bg-[#1f543a] border border-[#2a5a3f] p-6 rounded-2xl text-center transition-colors shadow-sm group">
                        <div class="text-3xl mb-3 group-hover:scale-110 transition-transform">{{ data.icon }}</div>
                        <h4 class="font-bold text-white mb-1">{{ data.judul }}</h4>
                        <p class="text-[#7aad88] text-xs">{{ data.deskripsi }}</p>
                    </div>
                </div>
            </div>

        </div>
    </section>
    </AppLayout>
</template>