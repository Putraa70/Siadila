<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link } from "@inertiajs/vue3";

defineProps({
    analytics: { type: Object, required: true },
});
</script>

<template>
    <Head title="Search Analytics" />

    <AuthenticatedLayout>
        <template #breadcrumb>Search Center / Analytics</template>
        <template #header>
            <div class="flex flex-col justify-between gap-3 md:flex-row md:items-end">
                <div>
                    <h1 class="text-2xl font-semibold text-[#1E293B]">
                        Search Analytics
                    </h1>
                    <p class="mt-1 text-sm text-[#64748B]">
                        Ringkasan keyword, durasi query, dan aktivitas pencarian.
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
                <p class="text-sm text-[#64748B]">Search Hari Ini</p>
                <p class="mt-2 text-3xl font-semibold text-[#1E293B]">
                    {{ analytics.searchToday }}
                </p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-[#64748B]">Total Search</p>
                <p class="mt-2 text-3xl font-semibold text-[#1E293B]">
                    {{ analytics.totalSearches }}
                </p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-[#64748B]">Top Keyword</p>
                <p class="mt-2 truncate text-3xl font-semibold text-[#1E293B]">
                    {{ analytics.mostSearchedTerm }}
                </p>
            </article>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-[#64748B]">Average Search Time</p>
                <p class="mt-2 text-3xl font-semibold text-[#1E293B]">
                    {{ analytics.averageSearchTime }} ms
                </p>
            </article>
        </section>

        <section class="mt-6 rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="text-lg font-semibold text-[#1E293B]">Top Keyword</h2>
            </div>
            <div class="divide-y divide-slate-100">
                <div
                    v-for="item in analytics.topKeywords"
                    :key="item.keyword"
                    class="grid gap-3 px-5 py-4 text-sm md:grid-cols-[1fr_140px_180px]"
                >
                    <span class="font-semibold text-[#1E293B]">{{ item.keyword }}</span>
                    <span class="text-[#64748B]">{{ item.searches }} search</span>
                    <span class="text-[#64748B]">{{ item.average_duration }} ms avg</span>
                </div>
                <div
                    v-if="analytics.topKeywords.length === 0"
                    class="px-5 py-8 text-center text-sm text-[#64748B]"
                >
                    Belum ada data pencarian.
                </div>
            </div>
        </section>
    </AuthenticatedLayout>
</template>
