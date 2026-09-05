<script setup>
    defineProps({
        text:{
        Type: String,
        required:true
        },
        url: {
            Type:String,
            required:true
        }
    })
</script>

<template>
    <a :href="url" target="_blank" class="bg-[#b8892a] text-balance text-sm font-semibold px-6 py-2.5 rounded-full hover:bg-[#966f20] transition-colors shadow-md inline-block text-center cursor-pointer">
        {{ text }}
    </a>
</template>