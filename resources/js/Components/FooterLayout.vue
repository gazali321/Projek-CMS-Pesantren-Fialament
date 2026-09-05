<script setup>
// Definisikan ulang navLinks di sini untuk menu "Tautan Cepat"
const navLinks = [
    { label: 'Beranda', href: '#beranda' },
    { label: 'Tentang', href: '#tentang' },
    { label: 'Program', href: '#program' },
    { label: 'Fasilitas', href: '#fasilitas' },
    { label: 'Visi & Misi', href: '#visi-misi' },
    { label: 'Pendaftaran', href: '#daftar' },
]

defineProps({
    websetings: {
        type: Array,
        required: true,
        default: () => []
    }
})

</script>

<template>
    <footer v-for="footer in websetings" :key="footer.id" class="bg-[#1a4731] text-[#a8c4ad] py-16">
        <div
            class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-12 mb-12 border-b border-[#2a5a3f] pb-12">
            <!-- Kolom 1: Profil -->
            <div>
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-16 h-16 rounded-full overflow-hidden shrink-0">
                        <img :src="`/storage/${footer.image_logo}`" alt="Logo" class="w-full h-full object-cover">
                    </div>
                    <div class="font-serif font-bold text-xl leading-tight text-white">{{ footer.footer_title }}</div>
                </div>
                <p class="text-sm leading-relaxed mb-6">
                    {{ footer.hero_deskripsi }}
                </p>
            </div>

            <!-- Kolom 2: Tautan Cepat -->
            <div>
                <h3 class="font-serif text-lg font-bold text-white mb-6">Tautan Cepat</h3>
                <ul class="space-y-3 text-sm">
                    <li v-for="link in navLinks" :key="link.label">
                        <a :href="link.href" class="hover:text-[#e8b84b] transition-colors">{{ link.label }}</a>
                    </li>
                </ul>
            </div>

            <!-- Kolom 3: Kontak & Alamat -->
            <!-- Kolom 3: Kontak & Alamat -->
            <div>
                <h3 class="font-serif text-lg font-bold text-white mb-6">Hubungi Kami</h3>
                <ul class="space-y-4 text-sm mb-6">
                    <li class="flex items-start gap-3">
                        <span class="text-[#e8b84b]">📍</span>
                        <span>{{ footer.footer_lokasi }}</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="text-[#e8b84b]">📞</span>
                        <span>{{ footer.footer_kontak }}</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="text-[#e8b84b]">✉️</span>
                        <span>{{ footer.footer_addres }}</span>
                    </li>
                </ul>

                <!-- Area Menampilkan Peta -->
                <!-- Area Menampilkan Peta (Diperbesar menjadi h-72) -->
                <div v-if="footer.footer_link"
                    class="w-full h-72 rounded-xl overflow-hidden border border-[#2a5a3f] shadow-inner mt-4">
                    <iframe :src="footer.footer_link" width="100%" height="100%" style="border:0;" allowfullscreen=""
                        loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>

        <!-- Copyright Bar -->
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between text-sm">
            <p>&copy;{{ footer.footer_hakcipta }}</p>
            <div class="flex gap-4 mt-4 md:mt-0">
                <a :href="footer.footer_facbok" class="hover:text-white transition-colors">Facebook</a>
                <a :href="footer.footer_instagram" class="hover:text-white transition-colors">Instagram</a>
                <a :href="footer.footer_tiktok" target="_blank" class="hover:text-white transition-colors">TikTok</a>
                <a :href="footer.footer_yutube" target="_blank" class="hover:text-white transition-colors">YouTube</a>
            </div>
        </div>
    </footer>
</template>