<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

defineProps({
    keluarga: {
        type: Object,
        required: true,
    },

    websetings: {
        type: Object,
    },
})
</script>

<template>
    <AppLayout :websetings="websetings">

        <Head :title="keluarga.nama" />

        <!-- Hero -->
        <section class="relative bg-slate-900 text-white">
            <div class="mx-auto max-w-7xl px-6 py-20 lg:px-8">

                <Link
                    href="/keluarga"
                    class="mb-8 inline-flex items-center gap-2 text-sm text-white/70 hover:text-white transition"
                >
                    ← Kembali ke Keluarga Pendiri
                </Link>

                <div class="max-w-3xl">
                    <p class="mb-3 text-sm font-semibold uppercase tracking-[0.2em] text-white/60">
                        {{ keluarga.peran }}
                    </p>

                    <h1 class="text-4xl font-bold tracking-tight sm:text-5xl">
                        {{ keluarga.nama }}
                    </h1>

                    <p
                        v-if="keluarga.tahun"
                        class="mt-4 text-white/70"
                    >
                        {{ keluarga.tahun }}
                    </p>
                </div>

            </div>
        </section>


        <!-- Isi -->
        <section class="bg-white py-16">
            <div class="mx-auto max-w-6xl px-6 lg:px-8">

                <div class="grid gap-12 lg:grid-cols-2 lg:items-start">

                    <!-- Foto -->
                    <div
                        v-if="keluarga.foto"
                        class="overflow-hidden rounded-3xl"
                    >
                        <img
                            :src="`/storage/${keluarga.foto}`"
                            :alt="keluarga.nama"
                            class="h-auto w-full object-cover"
                        />
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <p class="mb-3 text-sm font-semibold uppercase tracking-widest text-slate-500">
                            Tentang Tokoh
                        </p>

                        <h2 class="text-3xl font-bold text-slate-900">
                            {{ keluarga.nama }}
                        </h2>

                        <div
                            v-if="keluarga.deskripsi"
                            class="mt-6 text-lg leading-8 text-slate-600"
                        >
                            {{ keluarga.deskripsi }}
                        </div>
                    </div>

                </div>


                <!-- Biografi -->
                <div
                    v-if="keluarga.biografi"
                    class="mx-auto mt-16 max-w-4xl"
                >
                    <h2 class="text-2xl font-bold text-slate-900">
                        Biografi dan Perjalanan Perjuangan
                    </h2>

                    <div
                        class="mt-6 whitespace-pre-line text-base leading-8 text-slate-600"
                    >
                        {{ keluarga.biografi }}
                    </div>
                </div>

            </div>
        </section>


        <!-- Footer CTA -->
        <section class="bg-slate-50 py-12">
            <div class="mx-auto max-w-4xl px-6 text-center">

                <h2 class="text-2xl font-bold text-slate-900">
                    Menjaga Amanah, Meneruskan Perjuangan
                </h2>

                <p class="mt-3 text-slate-600">
                    Mengenal lebih dekat perjalanan keluarga dan perjuangan
                    dalam membangun lembaga pendidikan.
                </p>

                <Link
                    href="/keluarga"
                    class="mt-6 inline-flex items-center rounded-xl bg-slate-900 px-6 py-3 font-semibold text-white transition hover:bg-slate-800"
                >
                    ← Kembali
                </Link>

            </div>
        </section>

    </AppLayout>
</template>