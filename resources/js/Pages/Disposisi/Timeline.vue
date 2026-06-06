<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link } from "@inertiajs/vue3";
import { ArrowRight, Clock3, History, Layers } from "@lucide/vue";

const props = defineProps({
    item: {
        type: Object,
        required: true,
    },
    timeline: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <Head title="Timeline Disposisi" />

    <AuthenticatedLayout>
        <template #breadcrumb>Disposisi / Timeline</template>
        <template #header>
            <div
                class="flex flex-col justify-between gap-4 md:flex-row md:items-end"
            >
                <div>
                    <h1
                        class="text-2xl font-semibold tracking-normal text-[#1E293B]"
                    >
                        Timeline Disposisi
                    </h1>
                    <p class="mt-1 text-sm text-[#64748B]">
                        Visualisasi riwayat status dan workflow disposisi.
                    </p>
                </div>
                <Link
                    :href="route('disposisi.show', item.id)"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50"
                >
                    <ArrowRight class="h-4 w-4" /> Kembali
                </Link>
            </div>
        </template>

        <section
            class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
        >
            <div class="mb-6 grid gap-4 md:grid-cols-2">
                <div class="rounded-2xl border border-slate-100 p-4">
                    <div class="text-xs font-semibold uppercase text-[#64748B]">
                        Arsip
                    </div>
                    <div class="mt-2 text-lg font-semibold text-[#1E293B]">
                        {{ item.arsip?.judul }}
                    </div>
                    <div class="mt-1 text-sm text-[#64748B]">
                        {{ item.arsip?.nomor_arsip }}
                    </div>
                </div>
                <div class="rounded-2xl border border-slate-100 p-4">
                    <div class="text-xs font-semibold uppercase text-[#64748B]">
                        Status Sekarang
                    </div>
                    <div class="mt-2 text-lg font-semibold text-[#1E293B]">
                        {{ item.status }}
                    </div>
                    <div
                        class="mt-1 flex flex-wrap gap-2 text-sm text-[#64748B]"
                    >
                        <span class="rounded-full bg-slate-100 px-3 py-1"
                            >Prioritas: {{ item.prioritas }}</span
                        >
                        <span class="rounded-full bg-slate-100 px-3 py-1"
                            >Due: {{ item.due_at ?? "-" }}</span
                        >
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div
                    v-for="event in timeline"
                    :key="event.id"
                    class="grid gap-4 md:grid-cols-[auto_1fr]"
                >
                    <div
                        class="flex flex-col items-center gap-3 text-slate-400"
                    >
                        <div
                            class="grid h-10 w-10 place-items-center rounded-2xl bg-slate-100 text-slate-700"
                        >
                            <History class="h-5 w-5" />
                        </div>
                        <span class="text-xs uppercase tracking-wide">{{
                            event.created_at
                        }}</span>
                    </div>
                    <div
                        class="rounded-3xl border border-slate-100 bg-slate-50 p-4 shadow-sm"
                    >
                        <div
                            class="flex flex-wrap items-center gap-3 text-sm font-semibold text-[#1E293B]"
                        >
                            <span>{{ event.actor ?? "Sistem" }}</span>
                            <span
                                class="rounded-full bg-white px-2 py-1 text-xs text-slate-500"
                                >{{
                                    event.from_status
                                        ? `${event.from_status} → ${event.to_status}`
                                        : event.to_status
                                }}</span
                            >
                        </div>
                        <p class="mt-2 text-sm text-[#475569]">
                            {{ event.catatan }}
                        </p>
                    </div>
                </div>
                <div
                    v-if="timeline.length === 0"
                    class="rounded-3xl border border-slate-100 bg-slate-50 p-8 text-center text-sm text-[#64748B]"
                >
                    Timeline disposisi belum tersedia.
                </div>
            </div>
        </section>
    </AuthenticatedLayout>
</template>
