<script setup>
// Menerima data 'programs' dari Home.vue (yang dikirim dari Controller)
defineProps({
    programs: {
        type: Array,
        required: true,
        default: () => []
    }
})
</script>

<template>
    <section id="program" class="py-24 bg-[#1a4731]">
        <div class="max-w-7xl mx-auto px-6">
            
            <!-- Judul Section -->
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-14 gap-6">
                <div>
                    <div class="text-[#e8b84b] text-xs font-semibold tracking-widest uppercase mb-4">— Kelas & Tingkatan</div>
                    <h2 class="font-serif text-4xl md:text-5xl font-bold text-white leading-tight">
                        Program Pendidikan<br>
                        <span class="text-[#e8b84b] italic">Taman Pendidikan Al-Qur'an</span>
                    </h2>
                </div>
                <p class="text-[#a8c4ad] max-w-sm text-[15px] leading-relaxed">
                    Setiap kelas dirancang khusus untuk menyesuaikan kemampuan dan usia santri dalam memahami huruf hijaiyah hingga tajwid.
                </p>
            </div>

            <!-- Grid Kartu Program -->
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                
                <!-- Looping data programs menggunakan v-for -->
                <div v-for="p in programs" :key="p.title"
                     class="group bg-[#143a28] hover:bg-[#b8892a] border border-[#2a5a3f] hover:border-[#b8892a] rounded-2xl p-7 transition-all duration-300 cursor-pointer shadow-md">
                    
                    <div class="text-4xl mb-5">{{ p.icon }}</div>
                    
                    <div v-if="p.badge" class="inline-block bg-[#1a4731] group-hover:bg-[#a07a22] text-[#e8b84b] group-hover:text-white text-[10px] font-bold px-3 py-1 rounded-full mb-4 tracking-wider transition-colors">
                        {{ p.badge }}
                    </div>
                    
                    <h3 class="font-serif text-xl font-bold text-white mb-2">{{ p.title }}</h3>
                    <div class="text-[#7aad88] group-hover:text-[#fde7bc] text-xs font-semibold mb-3 transition-colors">{{ p.level }}</div>
                    
                    <!-- Menangani nama kolom description atau desc -->
                    <p class="text-[#8eb39a] group-hover:text-[#fde7bc]/80 text-sm leading-relaxed transition-colors line-clamp-1">
                        {{ p.description || p.desc }}
                    </p>
                    
                </div>

            </div>
        </div>
    </section>
</template>