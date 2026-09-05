<script setup>
import { ref } from 'vue';
import AppLayout from '../../Layouts/AppLayout.vue';
import Card from '../../Components/Ui/Card.vue';
defineProps({
    programs: {
        type: Array,
        required: true,
        default: () => [],
    },
    websetings: {
        type: Object
    }
})
// State untuk melacak index mana yang sedang terbuka
const openIndex = ref(null);

// Fungsi untuk membuka/menutup accordion
const toggle = (index) => {
    openIndex.value = openIndex.value === index ? null : index;
};

</script>
<template>
    <AppLayout :websetings="websetings">
        <div class="max-w-7xl mx-auto px-10 pt-7">
             <div class="flex flex-col md:flex-row md:items-end justify-between mb-6 gap-2">
                <div>
                    <div class="text-[#b8892a] text-xs font-semibold tracking-widest uppercase mb-1">Program Yayasan</div>
                    <h2 class="font-serif text-2xl md:text-4xl font-bold text-[#1a4731]">
                        Program <span class="italic text-[#b8892a]">TPQ</span>
                    </h2>
                </div>
            </div>
            
            <!-- Tambahkan mb-16 (atau mb-20) di sini untuk memberi jarak dengan footer -->
            <div class="bg-[#147a4c] shadow-lg rounded-t-sm mb-16">

                <!-- Looping Data Program -->
                <div v-for="(item, index) in programs" :key="index" class="border-b border-[#0f603c] last:border-0">

                    <!-- Header Accordion -->
                    <button @click="toggle(index)"
                        class="w-full flex items-center gap-4 px-6 py-4 text-left focus:outline-none transition-colors"
                        :class="openIndex === index ? 'bg-[#106b42]' : 'hover:bg-[#116e44]'">
                        <!-- Ikon Plus (+) / Minus (-) -->
                        <span class="text-3xl font-bold w-6 flex justify-center items-center pb-1"
                            :class="openIndex === index ? 'text-white' : 'text-[#facc15]'">
                            {{ openIndex === index ? '−' : '+' }}
                        </span>

                        <!-- Judul (Title) -->
                        <span class="text-xl font-bold tracking-wide"
                            :class="openIndex === index ? 'text-white' : 'text-[#facc15]'">
                            {{ item.title }}
                        </span>
                    </button>

                    <!-- Area Konten (Expanded) -->
                    <div v-show="openIndex === index"
                        class="bg-white text-gray-800 p-8 shadow-inner transition-all duration-300">
                        <!-- Header Konten: Icon, Level, & Badge -->
                        <div class="flex items-center gap-4 mb-6 pb-4 border-b border-gray-200">
                            <!-- Icon -->
                            <div v-if="item.icon" class="text-4xl bg-gray-50 p-3 rounded-lg border border-gray-100">
                                <span v-html="item.icon"></span>
                            </div>

                            <!-- Badges & Level -->
                            <div class="flex flex-wrap gap-2">
                                <span v-if="item.level"
                                    class="bg-blue-100 text-blue-800 text-xs font-bold uppercase tracking-wider px-3 py-1.5 rounded-sm">
                                    Level: {{ item.level }}
                                </span>
                                <span v-if="item.badge"
                                    class="bg-green-100 text-green-800 text-xs font-bold uppercase tracking-wider px-3 py-1.5 rounded-sm">
                                    {{ item.badge }}
                                </span>
                            </div>
                        </div>

                        <!-- Deskripsi Utama -->
                        <div class="prose prose-sm md:prose-base max-w-none text-gray-800 leading-loose">
                            <div v-html="item.description"></div>
                        </div>

                    </div>
                </div>

            </div>
        </div>

    </AppLayout>
</template>
<style scoped>
/* Opsional: Transisi mulus untuk accordion */
.prose p {
    margin-bottom: 1.25rem;
}

.prose p:last-child {
    margin-bottom: 0;
}
</style>
