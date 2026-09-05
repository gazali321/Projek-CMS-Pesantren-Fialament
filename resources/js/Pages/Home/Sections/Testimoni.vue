<script setup>
import { ref, onMounted, onUnmounted } from 'vue'

const props = defineProps({
    testimonials: {
        type: Array,
        required: true,
        default: () => []
    }
})

// State untuk melacak testimoni mana yang sedang tampil (dimulai dari index 0)
const activeTestimonial = ref(0)
let timer = null

// Fungsi untuk geser otomatis ke index berikutnya secara looping terus menerus
const nextSlide = () => {
    if (props.testimonials && props.testimonials.length > 0) {
        activeTestimonial.value = (activeTestimonial.value + 1) % props.testimonials.length
    }
}

// Jalankan auto slide setiap 20 detik (20000 milidetik) untuk semua data
onMounted(() => {
    if (props.testimonials && props.testimonials.length > 1) {
        timer = setInterval(nextSlide, 20000)
    }
})

// Hentikan timer saat komponen ditutup agar tidak terjadi memory leak
onUnmounted(() => {
    if (timer) clearInterval(timer)
})
</script>

<template>
    <section class="py-24 bg-[#1a4731] relative overflow-hidden">
      <div class="relative max-w-4xl mx-auto px-6 text-center">
        
        <div class="text-[#e8b84b] text-xs font-semibold tracking-widest uppercase mb-4">— Suara Mereka</div>
        <h2 class="font-serif text-4xl md:text-5xl font-bold text-white mb-14">
          <span class="italic">Kata</span> Alumni & Wali
        </h2>

        <!-- Tampilkan hanya jika ada data testimoni di database -->
        <div v-if="testimonials && testimonials.length > 0">
            <!-- Area Slider -->
            <div class="relative min-h-[220px]">
              <transition name="fade" mode="out-in">
                <div :key="activeTestimonial" v-if="testimonials[activeTestimonial]">
                  <!-- Sesuaikan dengan field photo dari database -->
                  <img :src="`/storage/${testimonials[activeTestimonial].photo}`" 
                       :alt="testimonials[activeTestimonial].name"
                       class="w-24 h-24 rounded-full object-cover mx-auto mb-6 ring-4 ring-[#b8892a]/50" />
                  
                  <!-- Sesuaikan dengan field quote dari database -->
                  <blockquote class="font-serif text-xl md:text-2xl text-white italic leading-relaxed mb-6 max-w-2xl mx-auto">
                    "{{ testimonials[activeTestimonial].quote }}"
                  </blockquote>
                  
                  <!-- Sesuaikan dengan field name dan origin dari database -->
                  <div class="text-[#e8b84b] font-semibold">{{ testimonials[activeTestimonial].name }}</div>
                  <div class="text-[#7aad88] text-sm mt-1">{{ testimonials[activeTestimonial].origin }}</div>
                </div>
              </transition>
            </div>

            <!-- Tombol Navigasi (Titik/Dots) -->
            <div class="flex justify-center gap-3 mt-8">
              <button v-for="(_, i) in testimonials" :key="i" @click="activeTestimonial = i"
                      :class="['rounded-full transition-all duration-300', i === activeTestimonial ? 'w-8 h-2.5 bg-[#e8b84b]' : 'w-2.5 h-2.5 bg-white/30 hover:bg-white/50']"
                      :aria-label="`Testimonial ${i + 1}`" />
            </div>
        </div>
        
        <!-- Teks jika belum ada testimoni -->
        <div v-else class="text-white/70 italic">
            Belum ada testimoni yang ditampilkan.
        </div>

      </div>
    </section>
</template>

<style scoped>
/* Animasi pergantian testimoni */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.4s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>