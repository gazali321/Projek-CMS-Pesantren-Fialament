<script setup>
import { ref } from 'vue'
import FooterLayout from '@/Components/FooterLayout.vue';
import LinkButton from '@/Components/Ui/LinkButton.vue'
import { Link } from '@inertiajs/vue3';

const menuOpen = ref(false)
const profilMobileOpen = ref(false) // State khusus untuk dropdown Profil di Mobile

defineProps({
    websetings: {
        type: Object,
        required: true,
        default: () => ({})
    }
})

// Memperbarui struktur navLinks untuk mendukung dropdown
const navLinks = [
    { label: 'Beranda', href: '/#beranda' },
    { 
        label: 'Profil', 
        isDropdown: true, // Tanda bahwa ini adalah menu dropdown
        subLinks: [
            { label: 'Sejarah', href: '/sejarah' },       // Ganti dengan URL/Route sejarahmu
            { label: 'Visi & Misi', href: '/visimisi' }, // Menggabungkan Visi & Misi ke dalam Profil
            { label: 'Struktural', href: '/struktural' },  // Ganti dengan URL/Route strukturalmu
            { label: 'Keluarga', href: '/keluarga' }  // Ganti dengan URL/Route strukturalmu
        ]
    },
    { label: 'Artikel', href: '/berita' },
    { label: 'Program', href: '/programs' },
    { label: 'Fasilitas', href: '/#fasilitas' },   
    { label: 'Pendaftaran', href: '/#daftar' },
    { label: 'Kontak', href: '/kontak' },
]
</script>

<template>
    <div class="min-h-screen bg-[#f8f4ec] text-[#1c2b1e] font-sans overflow-x-hidden">
        <!-- NAVBAR -->
        <header
            class="fixed top-0 left-0 right-0 z-50 bg-[#f8f4ec]/95 backdrop-blur-md border-b border-[#d5cfc3] shadow-sm">
            <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
                
                <!-- Logo -->
                <Link href="#beranda" class="flex items-center gap-3 z-50">
                    <div class="w-16 h-16 rounded-full overflow-hidden shrink-0">
                        <img v-for="gambar in websetings" :key="gambar.image_logo"
                            :src="`/storage/${gambar.image_logo}`" alt="Logo" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <div v-for="item in websetings" :key="item.nav_title"
                            class="font-serif font-bold text-lg leading-tight text-[#1a4731]">{{ item.nav_title }}</div>
                    </div>
                </Link>

                <!-- Navigasi Tengah (Desktop) -->
                <nav class="hidden md:flex items-center gap-8">
                    <template v-for="link in navLinks" :key="link.label">
                        
                        <!-- Jika Link Biasa -->
                        <Link v-if="!link.isDropdown" :href="link.href"
                            class="text-sm text-[#3d5044] hover:text-[#b8892a] font-semibold transition-colors">
                            {{ link.label }}
                        </Link>

                        <!-- Jika Link Dropdown (Profil) -->
                        <div v-else class="relative group py-6"> <!-- py-6 agar area hover tidak terputus -->
                            <button class="flex items-center gap-1 text-sm text-[#3d5044] hover:text-[#b8892a] font-semibold transition-colors focus:outline-none">
                                {{ link.label }}
                                <svg class="w-4 h-4 transition-transform group-hover:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            
                            <!-- Isi Dropdown Menu Desktop -->
                            <div class="absolute left-0 top-[70%] mt-2 w-48 bg-[#fdf9f2] border border-[#d5cfc3]/50 rounded-xl shadow-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 flex flex-col overflow-hidden z-50">
                                <Link v-for="subLink in link.subLinks" :key="subLink.label" :href="subLink.href"
                                    class="px-5 py-3 text-sm text-[#3d5044] hover:bg-[#ede8de] hover:text-[#b8892a] font-medium transition-colors border-b border-[#d5cfc3]/30 last:border-0">
                                    {{ subLink.label }}
                                </Link>
                            </div>
                        </div>

                    </template>
                </nav>

                <!-- Tombol Aksi Kanan (Desktop) -->
                <div v-for="item in websetings" :key="item.id" class="hidden md:flex items-center gap-5">
                    <LinkButton :text="item.tombol_texs" :url="item.tombol_url" />
                </div>

                <!-- Tombol Hamburger (Mobile) -->
                <button @click="menuOpen = !menuOpen" class="md:hidden p-2 text-[#1a4731] focus:outline-none z-50">
                    <svg v-if="!menuOpen" class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                    <svg v-else class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Menu Dropdown (Mobile) -->
            <transition enter-active-class="transition duration-200 ease-out"
                enter-from-class="opacity-0 -translate-y-5" enter-to-class="opacity-100 translate-y-0"
                leave-active-class="transition duration-150 ease-in" leave-from-class="opacity-100 translate-y-0"
                leave-to-class="opacity-0 -translate-y-5">
                <div v-show="menuOpen"
                    class="absolute top-20 left-0 right-0 bg-[#f8f4ec] border-b border-[#d5cfc3] shadow-lg md:hidden h-screen overflow-y-auto pb-24">
                    <div class="flex flex-col px-6 py-6 space-y-4">
                        
                        <template v-for="link in navLinks" :key="link.label">
                            <!-- Jika Link Biasa -->
                            <Link v-if="!link.isDropdown" :href="link.href" @click="menuOpen = false"
                                class="text-[#3d5044] font-semibold text-lg hover:text-[#b8892a]">
                                {{ link.label }}
                            </Link>

                            <!-- Jika Dropdown Profil Mobile -->
                            <div v-else class="flex flex-col">
                                <button @click="profilMobileOpen = !profilMobileOpen"
                                    class="flex items-center justify-between text-[#3d5044] font-semibold text-lg hover:text-[#b8892a] w-full text-left">
                                    {{ link.label }}
                                    <svg :class="{'rotate-180': profilMobileOpen}" class="w-5 h-5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                                
                                <!-- Isi Sub-Menu Profil Mobile (Efek Slide Expand) -->
                                <div v-show="profilMobileOpen" class="flex flex-col mt-3 ml-2 pl-4 border-l-2 border-[#d5cfc3] space-y-4">
                                    <Link v-for="subLink in link.subLinks" :key="subLink.label" :href="subLink.href" @click="menuOpen = false"
                                        class="text-[#4a5e4f] font-medium text-base hover:text-[#b8892a]">
                                        {{ subLink.label }}
                                    </Link>
                                </div>
                            </div>
                        </template>

                        <div class="pt-4" v-for="item in websetings" :key="item.id">
                            <LinkButton :url="item.tombol_url" :text="item.tombol_texs" class="w-full text-center" />
                        </div>
                    </div>
                </div>
            </transition>
        </header>

        <!-- KONTEN UTAMA -->
        <main class="pt-20">
            <slot />
        </main>

        <!-- FOOTER -->
        <FooterLayout :websetings="websetings" />
    </div>
</template>