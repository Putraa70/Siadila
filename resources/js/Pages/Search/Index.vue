<script setup>
import SearchFilters from "@/Components/Search/SearchFilters.vue";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, router, usePage } from "@inertiajs/vue3";
import { reactive } from "vue";

defineProps({
    units: { type: Array, default: () => [] },
    klasifikasis: { type: Array, default: () => [] },
    options: { type: Object, default: () => ({}) },
});

const form = reactive({
    keyword: "",
    unit_id: "",
    klasifikasi_arsip_id: "",
    tahun: "",
    status_arsip: "",
    tipe_arsip: "",
    sort: "relevance",
});

const permissions = usePage().props.auth.permissions ?? [];

const submit = () => router.get(route("search.results"), form);
</script>

<template>
    <Head title="Search Center" />

    <AuthenticatedLayout>
        <template #breadcrumb>Search Center</template>
        <template #header>
            <div class="flex flex-col justify-between gap-3 md:flex-row md:items-end">
                <div>
                    <h1 class="text-2xl font-semibold text-[#1E293B]">
                        Search Center
                    </h1>
                    <p class="mt-1 text-sm text-[#64748B]">
                        Cari metadata dan OCR text lintas unit, klasifikasi, tipe, dan tahun.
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

        <SearchFilters
            v-model="form"
            :units="units"
            :klasifikasis="klasifikasis"
            :options="options"
            @submit="submit"
        />
    </AuthenticatedLayout>
</template>
