<script setup>
import { Head } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

// Import semua potongan section
import HeroSection from './Home/Sections/HeroSection.vue'
import AboutSection from './Home/Sections/AboutSection.vue'
import ProgramSection from './Home/Sections/ProgramSection.vue'
import FacilitySection from './Home/Sections/FacilitySection.vue'
import RegistrationSection from './Home/Sections/RegistrationSection.vue'
import Cta from './Home/Sections/Cta.vue'
import NewsSection from './Home/Sections/NewsSection.vue'
import Gallery from './Home/Sections/Gallery.vue'
import Testimoni from './Home/Sections/Testimoni.vue'
// Menerima data dinamis dari PesantrenController (Laravel)
const props = defineProps({
    stats: Array,
    programs: Array,
    fasilitas: Array,
    posts: Array,
    websetings: Array,
    abouts: Array,
    ctas: Array,
    galleries: Array,
    testimonials:Array
    //testimonials: Array,
})
</script>

<template>
    <AppLayout :websetings="websetings">

        <Head title="Beranda - CMS TPQ Al-Hidayah" />

        <!-- Tinggal panggil komponennya dan lempar datanya (props) -->
        <HeroSection :websetings="websetings" :stats="stafs" />

        <AboutSection :abouts="abouts" />

        <ProgramSection :programs="programs" />

        <!-- Nanti kita buka komentarnya setelah komponennya dibuat -->
        <FacilitySection :fasilitas="fasilitas" />
        <Cta :ctas="ctas" />
        <NewsSection :posts="posts" />
        <Gallery :galleries="galleries" />
        <Testimoni :testimonials="testimonials" />
        <RegistrationSection />

    </AppLayout>
</template>