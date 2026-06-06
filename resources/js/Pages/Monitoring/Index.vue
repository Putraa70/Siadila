<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head } from "@inertiajs/vue3";

defineProps({
    activity: { type: Object, required: true },
    systemHealth: { type: Object, required: true },
});
</script>

<template>
    <Head title="Monitoring Center" />

    <AuthenticatedLayout>
        <template #breadcrumb>Monitoring Center</template>
        <template #header>
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Monitoring Center</h1>
                <p class="mt-1 text-sm text-slate-500">Aktivitas harian dan kondisi teknis sistem.</p>
            </div>
        </template>

        <section class="grid gap-4 md:grid-cols-5">
            <div v-for="(value, key) in activity" :key="key" class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <div class="text-sm capitalize text-slate-500">{{ key.replace(/([A-Z])/g, " $1") }}</div>
                <div class="mt-3 text-3xl font-semibold text-slate-900">{{ value }}</div>
            </div>
        </section>

        <section class="mt-6 grid gap-4 md:grid-cols-5">
            <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <div class="text-sm text-slate-500">Storage</div>
                <div class="mt-3 text-2xl font-semibold text-slate-900">{{ systemHealth.widgets.storageUsage }}%</div>
            </div>
            <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <div class="text-sm text-slate-500">Queue</div>
                <div class="mt-3 text-2xl font-semibold text-[#0B6E4F]">{{ systemHealth.widgets.queueStatus }}</div>
            </div>
            <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <div class="text-sm text-slate-500">Database</div>
                <div class="mt-3 text-2xl font-semibold text-[#0B6E4F]">{{ systemHealth.widgets.databaseStatus }}</div>
            </div>
            <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <div class="text-sm text-slate-500">OCR Queue</div>
                <div class="mt-3 text-2xl font-semibold text-[#0B6E4F]">{{ systemHealth.widgets.ocrQueue }}</div>
            </div>
            <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
                <div class="text-sm text-slate-500">Search Queue</div>
                <div class="mt-3 text-2xl font-semibold text-[#0B6E4F]">{{ systemHealth.widgets.searchQueue }}</div>
            </div>
        </section>
    </AuthenticatedLayout>
</template>
