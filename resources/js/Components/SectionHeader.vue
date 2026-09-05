<script setup>
defineProps({
    subtitle: {
        type: String,
        required: true
    },
    align: {
        type: String,
        default: 'left' // bisa 'left' atau 'center'
    }
})
</script>

<template>
    <div :class="[align === 'center' ? 'text-center' : 'text-left', 'mb-14']">
        <!-- Sub-judul Emas -->
        <div class="text-[#b8892a] text-xs font-semibold tracking-widest uppercase mb-4">
            — {{ subtitle }}
        </div>
        
        <!-- Judul Utama (Menggunakan slot agar bisa disisipkan tag <span> untuk teks miring/warna beda) -->
        <h2 class="font-serif text-4xl md:text-5xl font-bold text-[#1a4731] leading-tight">
            <slot />
        </h2>
    </div>
</template>