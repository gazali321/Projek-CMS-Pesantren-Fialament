<script setup>
import { useForm } from '@inertiajs/vue3'
import { ref } from 'vue'
import LinkButton from '@/Components/Ui/LinkButton.vue'
const submitted = ref(false)

// Inisialisasi state form bawaan Inertia
const form = useForm({
    name: '',
    school_origin: '',
    level: '',
    whatsapp_number: '',
    message: '',
})

const submitRegistration = () => {
    // Ganti window.route(...) dengan string URL '/daftar/store'
    form.post('/daftar-santri', { 
        preserveScroll: true,
        onSuccess: () => {
            submitted.value = true;
            form.reset();
        },
    });
}
</script>

<template>
    <section id="daftar" class="py-24 bg-[#f8f4ec]">
        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-start">
            
            <!-- Teks Info Kiri -->
            <div>
                <div class="text-[#b8892a] text-xs font-semibold tracking-widest uppercase mb-4">— Pendaftaran TPQ</div>
                <h2 class="font-serif text-4xl font-bold text-[#1a4731] mb-6">Mulai Perjalanan<br><span class="italic">Ilmu & Iman</span></h2>
                <p class="text-[#4a5e4f] leading-relaxed mb-8">Pendaftaran santri baru TPQ kini dibuka. Isi formulir di samping dan ustadz kami akan menghubungi Anda melalui WhatsApp.</p>
            </div>

            <!-- Kotak Formulir Kanan -->
            <div class="bg-[#fdf9f2] border border-[#d5cfc3] rounded-2xl p-8 shadow-sm">
                
                <!-- Pesan Sukses -->
                <div v-if="submitted" class="text-center py-12">
                    <div class="text-5xl mb-4">✅</div>
                    <h3 class="font-serif text-2xl font-bold text-[#1a4731] mb-2">Alhamdulillah!</h3>
                    <p class="text-[#4a5e4f] text-sm">Data calon santri berhasil dikirim. Kami akan segera menghubungi Anda.</p>
                    <span>jika sudah daftar dan tidak ada balasan hubungi <b>NO</b> <u class="text-red-600">Oprator di bawah</u> </span>
                    <button class="mt-6 text-sm text-[#b8892a] underline" @click="submitted = false">Daftarkan santri lain</button>
                </div>

                <!-- Form Input -->
                <form v-else @submit.prevent="submitRegistration" class="space-y-4">
                    
                    <!-- Input Nama -->
                    <div>
                        <label class="block text-xs font-semibold text-[#3d5044] mb-1.5 uppercase">Nama Lengkap Anak</label>
                        <input type="text" v-model="form.name" class="w-full bg-[#f8f4ec] border border-[#d5cfc3] rounded-xl px-4 py-3 text-sm focus:ring-[#1a4731]" />
                        <!-- Tempat error dari Laravel -->
                        <div v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</div>
                    </div>

                    <!-- Input Nomor WA -->
                    <div>
                        <label class="block text-xs font-semibold text-[#3d5044] mb-1.5 uppercase">No. WhatsApp Orang Tua</label>
                        <input type="text" v-model="form.whatsapp_number" class="w-full bg-[#f8f4ec] border border-[#d5cfc3] rounded-xl px-4 py-3 text-sm focus:ring-[#1a4731]" />
                        <div v-if="form.errors.whatsapp_number" class="text-red-500 text-xs mt-1">{{ form.errors.whatsapp_number }}</div>
                    </div>

                    <!-- Select Jenjang -->
                    <div>
                        <label class="block text-xs font-semibold text-[#3d5044] mb-1.5 uppercase">Mulai dari Tingkat</label>
                        <select v-model="form.level" class="w-full bg-[#f8f4ec] border border-[#d5cfc3] rounded-xl px-4 py-3 text-sm focus:ring-[#1a4731]">
                            <option value="">Pilih Tingkat...</option>
                            <option value="Iqro 1-3">Iqro Jilid 1 - 3</option>
                            <option value="Iqro 4-6">Iqro Jilid 4 - 6</option>
                            <option value="Al-Quran">Al-Qur'an Dasar</option>
                        </select>
                        <div v-if="form.errors.level" class="text-red-500 text-xs mt-1">{{ form.errors.level }}</div>
                    </div>

                    <!-- Tombol Submit (Dengan fitur disable saat loading) -->
                    <button type="submit" :disabled="form.processing" class="w-full bg-[#1a4731] hover:bg-[#143a28] disabled:bg-gray-400 text-white font-semibold py-3.5 rounded-xl transition-colors text-sm mt-4">
                        <span v-if="form.processing">Mengirim Data...</span>
                        <span v-else>Kirim Pendaftaran →</span>
                    </button>
                </form>
            </div>
        </div>
    </section>
</template>