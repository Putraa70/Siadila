<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link } from "@inertiajs/vue3";

defineProps({
    monitoring: { type: Object, required: true },
});
</script>

<template>
    <Head title="Index Monitoring" />

    <AuthenticatedLayout>
        <template #breadcrumb>Search Center / Index Monitoring</template>
        <template #header>
            <div class="flex flex-col justify-between gap-3 md:flex-row md:items-end">
                <div>
                    <h1 class="text-2xl font-semibold text-[#1E293B]">
                        Index Monitoring
                    </h1>
                    <p class="mt-1 text-sm text-[#64748B]">
                        Pantau sinkronisasi dokumen arsip ke OpenSearch.
                    </p>
                </div>
                <Link
                    :href="route('search.index')"
                    class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                >
                    Search Center
                </Link>
            </div>
        </template>

        <section class="grid gap-4 md:grid-cols-4">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-[#64748B]">OpenSearch Health</p>
                <p class="mt-2 text-2xl font-semibold" :class="monitoring.health ? 'text-[#0B6E4F]' : 'text-rose-700'">
                    {{ monitoring.health ? "Healthy" : "Unavailable" }}
                </p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-[#64748B]">Index</p>
                <p class="mt-2 truncate text-2xl font-semibold text-[#1E293B]">
                    {{ monitoring.index }}
                </p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-[#64748B]">Indexed Documents</p>
                <p class="mt-2 text-3xl font-semibold text-[#1E293B]">
                    {{ monitoring.totalIndexedDocuments }}
                </p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-[#64748B]">Pending Index</p>
                <p class="mt-2 text-3xl font-semibold text-[#1E293B]">
                    {{ monitoring.pendingIndexDocuments }}
                </p>
            </article>
        </section>

        <section class="mt-6 rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="text-lg font-semibold text-[#1E293B]">Recent Indexed</h2>
            </div>
            <div class="divide-y divide-slate-100">
                <div
                    v-for="item in monitoring.recentIndexed"
                    :key="item.id"
                    class="grid gap-3 px-5 py-4 text-sm md:grid-cols-[180px_1fr_120px_180px]"
                >
                    <span class="font-semibold text-[#1E293B]">{{ item.nomor_arsip }}</span>
                    <span class="text-[#64748B]">{{ item.judul }}</span>
                    <span class="text-[#64748B]">{{ item.tipe_arsip }}</span>
                    <span class="text-[#64748B]">{{ item.indexed_at }}</span>
                </div>
                <div
                    v-if="monitoring.recentIndexed.length === 0"
                    class="px-5 py-8 text-center text-sm text-[#64748B]"
                >
                    Belum ada dokumen yang terindeks.
                </div>
            </div>
        </section>
    </AuthenticatedLayout>
</template>
