<script setup>
defineProps({
    // Prop tambahan jika sewaktu-waktu ingin menambah class Tailwind (misal: mt-4, bg-white)
    className: {
        type: String,
        default: ''
    }
})
</script>

<template>
    <!-- Kerangka dasar Card -->
    <div :class="['bg-[#fdf9f2] rounded-2xl p-6 md:p-8 shadow-sm border border-[#d5cfc3]/50', className]">
        
        <!-- slot adalah "lubang" tempat heading dan paragrafmu nanti akan masuk -->
        <slot />
        
    </div>
</template>