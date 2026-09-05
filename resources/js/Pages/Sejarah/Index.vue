<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import Card from '../../Components/Ui/Card.vue'

defineProps({
    sejarahs: {
        type: Array,
        required: true,
        default: () => [],
    },
    websetings: {
        type: Object
    }
})
</script>

<template>
    <AppLayout :websetings="websetings">

        <section class="relative overflow-hidden bg-[#f8f5ee] min-h-screen">

            <!-- Ornamen background -->
            <div
                class="absolute -top-32 -right-32 w-72 h-72 rounded-full bg-emerald-900/5 blur-3xl"
            ></div>

            <div
                class="absolute top-1/2 -left-32 w-72 h-72 rounded-full bg-amber-700/5 blur-3xl"
            ></div>


            <div
                v-for="item in sejarahs"
                :key="item.id"
                class="relative max-w-4xl mx-auto px-6 py-16 md:py-20"
            >

                <!-- HEADER -->
                <div class="text-center mb-10">

                    <!-- Label kecil -->
                    <div class="flex items-center justify-center gap-3 mb-5">
                        <span class="w-10 h-px bg-emerald-900/40"></span>

                        <span
                            class="text-xs md:text-sm uppercase tracking-[0.25em] font-semibold text-emerald-900/70"
                        >
                            Sejarah
                        </span>

                        <span class="w-10 h-px bg-emerald-900/40"></span>
                    </div>

                    <!-- Judul -->
                    <h1
                        class="font-serif text-4xl md:text-5xl lg:text-6xl font-bold text-emerald-950 leading-tight"
                    >
                        {{ item.title }}
                    </h1>

                    <!-- Dekorasi -->
                    <div class="flex justify-center mt-6">
                        <span
                            class="block w-16 h-1 rounded-full bg-emerald-900/70"
                        ></span>
                    </div>

                </div>


                <!-- DESKRIPSI -->
                <Card
                    className="
                        group
                        relative
                        overflow-hidden
                        transition-all
                        duration-500
                        hover:-translate-y-1
                        hover:shadow-xl
                    "
                >

                    <!-- Garis dekorasi -->
                    <div
                        class="absolute left-0 top-0 h-full w-1 bg-emerald-900/70
                               transition-all duration-500
                               group-hover:w-2"
                    ></div>

                    <div
                        class="
                            pl-3
                            prose
                            prose-lg
                            max-w-none
                            prose-p:text-[#4a5e4f]
                            prose-p:leading-8
                            prose-p:text-justify
                            prose-headings:font-serif
                            prose-headings:text-emerald-950
                            prose-strong:text-emerald-950
                            prose-li:text-[#4a5e4f]
                        "
                        v-html="item.deskripsi"
                    ></div>

                </Card>

            </div>

        </section>

    </AppLayout>
</template>