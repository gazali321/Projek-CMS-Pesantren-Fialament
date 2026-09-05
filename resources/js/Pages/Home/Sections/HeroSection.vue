<script setup>
import LinkButton from '@/Components/Ui/LinkButton.vue'
import { ref, onMounted } from 'vue'

const props = defineProps({
    websetings: {
        type: Array,
        required: true,
        default: () => []
    },
    stats: {
        type: Array,
        default: () => []
    }
})

const animatedAngka = ref([])

onMounted(() => {
    // Ambil data stats dari item websetings pertama (atau sesuaikan jika menggunakan struktur array)
    const currentStats = props.websetings[0]?.stats || []

    if (currentStats.length > 0) {
        // 1. Isi awal array dengan '0'
        animatedAngka.value = currentStats.map(() => '0')

        // 2. Jalankan animasi untuk setiap item statistik
        currentStats.forEach((stat, index) => {
            const rawString = stat.angka.toString()
            
            const targetNumber = parseInt(rawString.replace(/[^0-9]/g, '')) || 0
            const suffix = rawString.replace(/[0-9]/g, '') 

            const duration = 2000 // Durasi 2 detik
            const startTime = performance.now()

            const animate = (currentTime) => {
                const elapsed = currentTime - startTime
                const progress = Math.min(elapsed / duration, 1)

                const easeOut = 1 - Math.pow(1 - progress, 3)
                const current = Math.floor(targetNumber * easeOut)

                animatedAngka.value[index] = current + suffix

                if (progress < 1) {
                    requestAnimationFrame(animate)
                } else {
                    animatedAngka.value[index] = stat.angka
                }
            }

            requestAnimationFrame(animate)
        })
    }
})
</script>

<template>
    <section
        v-for="hero in websetings"
        :key="hero.id"
        id="beranda"
        class="relative min-h-[85svh] md:min-h-screen flex items-end pb-20 pt-24 md:pt-32"
    >
        <!-- Latar Belakang -->
        <div
            class="absolute inset-0 bg-cover bg-top md:bg-center bg-no-repeat"
            :style="`background-image: url('/storage/${hero.image_hero}')`"
        />
        <div class="absolute inset-0 bg-linear-to-t from-[#0d2318]/90 via-[#0d2318]/50 to-[#0d2318]/20" />

        <div class="relative max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-8 md:gap-12 items-center md:items-end w-full h-full">

            <!-- Teks Kiri -->
            <div class="w-full">
                <div class="inline-flex items-center gap-2 bg-[#b8892a]/20 border border-[#b8892a]/40 text-[#e8b84b] text-xs font-semibold px-4 py-1.5 rounded-full mb-4 md:mb-6 tracking-widest uppercase">
                    ✦ {{ hero.hero_tahun }}
                </div>

                <h1 class="font-serif text-4xl md:text-6xl lg:text-7xl font-bold text-white leading-[1.2] md:leading-[1.1] mb-4 md:mb-6">
                    <span class="text-[#e8b84b] italic">{{ hero['hero-title'] }}</span>
                </h1>

                <p class="text-[#c5d4c8] text-base md:text-lg leading-relaxed mb-8 md:mb-10 max-w-sm md:max-w-lg">
                    {{ hero.hero_deskripsi }}
                </p>

                <div class="flex flex-wrap gap-4">
                    <LinkButton :url="hero.tombol_url" :text="hero.tombol_texs"/>
                </div>
            </div>

            <!-- Statistik Kanan -->
            <div class="grid grid-cols-3 md:grid-cols-2 gap-2 md:gap-3">
                <div
                    v-for="(s, index) in hero.stats"
                    :key="s.label"
                    class="bg-white/10 backdrop-blur-sm border border-white/20 rounded-xl md:rounded-2xl p-3 md:p-5 text-center md:text-left"
                >
                    <div class="font-serif text-xl md:text-3xl font-bold text-[#e8b84b]">
                        {{ animatedAngka[index] }}
                    </div>
                    <div class="text-[#c5d4c8] text-[11px] md:text-sm mt-1">
                        {{ s.label }}
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>