<script setup>
import Pagination from "@/Components/Enterprise/Pagination.vue";
import SearchFilters from "@/Components/Search/SearchFilters.vue";
import SearchResultItem from "@/Components/Search/SearchResultItem.vue";
import SearchStats from "@/Components/Search/SearchStats.vue";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, router, usePage } from "@inertiajs/vue3";
import { reactive } from "vue";

const props = defineProps({
    results: { type: Object, required: true },
    stats: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
    units: { type: Array, default: () => [] },
    klasifikasis: { type: Array, default: () => [] },
    options: { type: Object, default: () => ({}) },
});

const form = reactive({
    keyword: props.filters.keyword ?? "",
    unit_id: props.filters.unit_id ?? "",
    klasifikasi_arsip_id: props.filters.klasifikasi_arsip_id ?? "",
    tahun: props.filters.tahun ?? "",
    status_arsip: props.filters.status_arsip ?? "",
    tipe_arsip: props.filters.tipe_arsip ?? "",
    sort: props.filters.sort ?? "relevance",
});

const permissions = usePage().props.auth.permissions ?? [];

const submit = () =>
    router.get(route("search.results"), form, {
        preserveState: true,
        replace: true,
    });
</script>

<template>
    <Head title="Search Results" />

    <AuthenticatedLayout>
        <template #breadcrumb>Search Center / Results</template>
        <template #header>
            <div class="flex flex-col justify-between gap-3 md:flex-row md:items-end">
                <div>
                    <h1 class="text-2xl font-semibold text-[#1E293B]">
                        Search Results
                    </h1>
                    <p class="mt-1 text-sm text-[#64748B]">
                        Hasil pencarian metadata dan OCR text arsip.
                    </p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <Link
                        :href="route('search.analytics')"
                        class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                    >
                        Analytics
                    </Link>
                    <Link
                        :href="route('search.index-monitoring')"
                        class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                    >
                        Index
                    </Link>
                    <Link
                        v-if="permissions.includes('ocr.view')"
                        :href="route('search.ocr-monitoring')"
                        class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                    >
                        OCR
                    </Link>
                </div>
            </div>
        </template>

        <div class="space-y-5">
            <SearchFilters
                v-model="form"
                :units="units"
                :klasifikasis="klasifikasis"
                :options="options"
                @submit="submit"
            />

            <SearchStats :stats="stats" />

            <section class="space-y-3">
                <SearchResultItem
                    v-for="item in results.data"
                    :key="item.id"
                    :item="item"
                />
                <div
                    v-if="results.data.length === 0"
                    class="rounded-2xl border border-dashed border-slate-200 bg-white p-10 text-center text-sm text-[#64748B]"
                >
                    Tidak ada arsip yang cocok dengan pencarian.
                </div>
            </section>

            <div
                class="flex items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white px-5 py-4"
            >
                <p class="text-sm text-[#64748B]">
                    Menampilkan {{ results.from ?? 0 }}-{{ results.to ?? 0 }}
                    dari {{ results.total }} hasil
                </p>
                <Pagination :links="results.links" />
            </div>
        </div>
    </AuthenticatedLayout>
</template>
