<script setup>
import { Head, Link } from '@inertiajs/vue3'
import { computed } from 'vue'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
    keluargas: {
        type: Array,
        required: true,
        default: () => [],
    },

    websetings: {
        type: Object,
    },
})

const pendiri = computed(() => {
    return props.keluargas.filter(item => item.kategori === 'pendiri')
})

const penerus = computed(() => {
    return props.keluargas.filter(item => item.kategori === 'penerus')
})

const timeline = computed(() => {
    return [...props.keluargas].sort((a, b) => {
        return (a.urutan ?? 0) - (b.urutan ?? 0)
    })
})
</script>

<template>
    <AppLayout :websetings="websetings">

        <Head title="Keluarga Pendiri Yayasan" />

        <div class="min-h-screen bg-white text-slate-800">

            <!-- =====================================================
                 HERO
            ====================================================== -->
            <section class="relative overflow-hidden bg-slate-950">

                <div
                    class="absolute inset-0 bg-[url('/images/keluarga/hero.jpg')] bg-cover bg-center opacity-25"
                ></div>

                <div
                    class="absolute inset-0 bg-gradient-to-b from-slate-950/70 via-slate-950/80 to-slate-950"
                ></div>

                <div class="relative mx-auto max-w-7xl px-6 py-32 lg:px-8 lg:py-40">

                    <div class="mx-auto max-w-3xl text-center">

                        <p
                            class="mb-5 text-sm font-semibold uppercase tracking-[0.3em] text-amber-400"
                        >
                            Sejarah & Perjuangan
                        </p>

                        <h1
                            class="text-4xl font-bold tracking-tight text-white sm:text-5xl lg:text-6xl"
                        >
                            Keluarga Pendiri Yayasan
                        </h1>

                        <p
                            class="mx-auto mt-7 max-w-2xl text-base leading-8 text-slate-300 sm:text-lg"
                        >
                            Mengenal para tokoh yang telah merintis, membangun,
                            dan meneruskan perjuangan dalam mengembangkan
                            pendidikan pesantren.
                        </p>

                    </div>

                </div>
            </section>


            <!-- =====================================================
                 INTRO
            ====================================================== -->
            <section class="bg-white py-20 lg:py-28">

                <div class="mx-auto max-w-4xl px-6 text-center lg:px-8">

                    <div class="mx-auto mb-6 h-px w-16 bg-amber-500"></div>

                    <h2
                        class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl"
                    >
                        Menjaga Amanah, Meneruskan Perjuangan
                    </h2>

                    <p class="mt-6 text-lg leading-8 text-slate-600">
                        Perjalanan pesantren tidak terlepas dari perjuangan para
                        pendiri dan keluarga yang telah memberikan waktu, tenaga,
                        pikiran, serta keteladanan dalam membangun lembaga pendidikan.
                    </p>

                </div>

            </section>


            <!-- =====================================================
                 PARA PENDIRI
            ====================================================== -->
            <section class="bg-slate-50 py-20 lg:py-28">

                <div class="mx-auto max-w-7xl px-6 lg:px-8">

                    <div class="mx-auto max-w-2xl text-center">

                        <p
                            class="text-sm font-semibold uppercase tracking-[0.25em] text-amber-600"
                        >
                            Para Pendiri
                        </p>

                        <h2
                            class="mt-3 text-3xl font-bold text-slate-900 sm:text-4xl"
                        >
                            Tokoh Perintis Yayasan
                        </h2>

                        <p class="mt-4 text-slate-600">
                            Sosok-sosok yang menjadi bagian penting dalam sejarah
                            awal berdirinya yayasan dan pesantren.
                        </p>

                    </div>


                    <!-- Pendiri -->
                    <div class="mt-16 space-y-16">

                        <article
                            v-for="(tokoh, index) in pendiri"
                            :key="tokoh.id"
                            class="overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200"
                        >

                            <div
                                class="grid lg:grid-cols-2"
                                :class="{
                                    'lg:[&>*:first-child]:order-2':
                                        index % 2 !== 0
                                }"
                            >

                                <!-- FOTO -->
                                <div
                                    class="relative min-h-[400px] overflow-hidden bg-slate-200"
                                >

                                    <img
                                        :src="`/storage/${tokoh.foto}`"
                                        :alt="tokoh.nama"
                                        class="absolute inset-0 h-full w-full object-cover"
                                    />

                                    <div
                                        class="absolute inset-0 bg-gradient-to-t from-slate-950/60 to-transparent"
                                    ></div>

                                    <div
                                        v-if="tokoh.tahun"
                                        class="absolute bottom-6 left-6"
                                    >

                                        <span
                                            class="rounded-full bg-white/90 px-4 py-2 text-sm font-semibold text-slate-800 backdrop-blur"
                                        >
                                            {{ tokoh.tahun }}
                                        </span>

                                    </div>

                                </div>


                                <!-- CONTENT -->
                                <div
                                    class="flex flex-col justify-center p-8 sm:p-12 lg:p-16"
                                >

                                    <p
                                        class="text-sm font-semibold uppercase tracking-wider text-amber-600"
                                    >
                                        {{ tokoh.peran }}
                                    </p>

                                    <h3
                                        class="mt-3 text-3xl font-bold text-slate-900"
                                    >
                                        {{ tokoh.nama }}
                                    </h3>

                                    <div
                                        class="mt-6 h-px w-16 bg-amber-500"
                                    ></div>

                                    <p
                                        class="mt-6 text-base leading-8 text-slate-600"
                                    >
                                        {{ tokoh.deskripsi }}
                                    </p>

                                    <div class="mt-8">

                                        <Link
                                            :href="`/keluarga/${tokoh.slug}`"
                                            class="inline-flex items-center gap-2 rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800"
                                        >
                                            Selengkapnya

                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke-width="2"
                                                stroke="currentColor"
                                                class="h-4 w-4"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"
                                                />
                                            </svg>

                                        </Link>

                                    </div>

                                </div>

                            </div>

                        </article>

                    </div>

                </div>

            </section>


            <!-- =====================================================
                 TIMELINE
            ====================================================== -->
            <section class="bg-white py-20 lg:py-28">

                <div class="mx-auto max-w-5xl px-6 lg:px-8">

                    <div class="text-center">

                        <p
                            class="text-sm font-semibold uppercase tracking-[0.25em] text-amber-600"
                        >
                            Perjalanan
                        </p>

                        <h2
                            class="mt-3 text-3xl font-bold text-slate-900 sm:text-4xl"
                        >
                            Jejak Perjuangan
                        </h2>

                    </div>


                    <div class="relative mt-16">

                        <!-- GARIS -->
                        <div
                            class="absolute left-4 top-0 h-full w-px bg-slate-200 md:left-1/2 md:-translate-x-1/2"
                        ></div>


                        <!-- TIMELINE -->
                        <div
                            v-for="(tokoh, index) in timeline"
                            :key="`timeline-${tokoh.id}`"
                            class="relative mb-14 flex items-start"
                            :class="
                                index % 2 === 0
                                    ? 'md:justify-start'
                                    : 'md:justify-end'
                            "
                        >

                            <!-- TITIK -->
                            <div
                                class="absolute left-4 z-10 h-3 w-3 -translate-x-1/2 rounded-full bg-amber-500 ring-4 ring-white md:left-1/2"
                            ></div>


                            <div
                                class="ml-10 w-full md:ml-0 md:w-[calc(50%-3rem)]"
                            >

                                <div
                                    class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
                                >

                                    <p
                                        v-if="tokoh.tahun"
                                        class="text-sm font-bold text-amber-600"
                                    >
                                        {{ tokoh.tahun }}
                                    </p>

                                    <h3
                                        class="mt-2 text-xl font-bold text-slate-900"
                                    >
                                        {{ tokoh.nama }}
                                    </h3>

                                    <p
                                        class="mt-1 text-sm font-medium text-slate-500"
                                    >
                                        {{ tokoh.peran }}
                                    </p>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </section>


            <!-- =====================================================
                 GENERASI PENERUS
            ====================================================== -->
            <section class="bg-slate-50 py-20 lg:py-28">

                <div class="mx-auto max-w-7xl px-6 lg:px-8">

                    <div class="mx-auto max-w-2xl text-center">

                        <p
                            class="text-sm font-semibold uppercase tracking-[0.25em] text-amber-600"
                        >
                            Generasi Penerus
                        </p>

                        <h2
                            class="mt-3 text-3xl font-bold text-slate-900 sm:text-4xl"
                        >
                            Meneruskan Amanah
                        </h2>

                        <p class="mt-4 text-slate-600">
                            Perjuangan para pendiri dilanjutkan oleh generasi
                            berikutnya untuk menjaga dan mengembangkan pesantren.
                        </p>

                    </div>


                    <!-- CARDS -->
                    <div
                        class="mt-14 grid gap-8 sm:grid-cols-2 lg:grid-cols-3"
                    >

                        <article
                            v-for="tokoh in penerus"
                            :key="tokoh.id"
                            class="group overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200 transition duration-300 hover:-translate-y-1 hover:shadow-xl"
                        >

                            <!-- FOTO -->
                            <div
                                class="relative aspect-[4/3] overflow-hidden bg-slate-200"
                            >

                                <img
                                    :src="`/storage/${tokoh.foto}`"
                                    :alt="tokoh.nama"
                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                />

                            </div>


                            <!-- CONTENT -->
                            <div class="p-6">

                                <p
                                    class="text-xs font-semibold uppercase tracking-wider text-amber-600"
                                >
                                    {{ tokoh.peran }}
                                </p>

                                <h3
                                    class="mt-2 text-xl font-bold text-slate-900"
                                >
                                    {{ tokoh.nama }}
                                </h3>

                                <p
                                    class="mt-4 line-clamp-3 text-sm leading-6 text-slate-600"
                                >
                                    {{ tokoh.deskripsi }}
                                </p>

                                <Link
                                    :href="`/keluarga/${tokoh.slug}`"
                                    class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-slate-900 transition group-hover:text-amber-600"
                                >
                                    Selengkapnya

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke-width="2"
                                        stroke="currentColor"
                                        class="h-4 w-4"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"
                                        />
                                    </svg>

                                </Link>

                            </div>

                        </article>

                    </div>

                </div>

            </section>


            <!-- =====================================================
                 CLOSING
            ====================================================== -->
            <section class="bg-slate-950 py-20">

                <div
                    class="mx-auto max-w-3xl px-6 text-center lg:px-8"
                >

                    <div
                        class="mx-auto mb-6 h-px w-16 bg-amber-500"
                    ></div>

                    <p
                        class="text-2xl font-semibold leading-relaxed text-white sm:text-3xl"
                    >
                        "Menjaga nilai yang diwariskan,
                        meneruskan perjuangan,
                        dan memberikan manfaat bagi umat."
                    </p>

                    <p class="mt-6 text-sm text-slate-400">
                        Keluarga Pendiri Yayasan
                    </p>

                </div>

            </section>

        </div>

    </AppLayout>
</template>