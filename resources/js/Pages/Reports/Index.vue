<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link } from "@inertiajs/vue3";
import { reactive } from "vue";

defineProps({
    jenisLaporan: { type: Array, required: true },
    formats: { type: Array, required: true },
});

const form = reactive({
    jenis_laporan: "arsip",
    format: "excel",
    tahun: "",
    status: "",
    from_date: "",
    to_date: "",
});

const exportHref = () => route("reports.export", form);
</script>

<template>
    <Head title="Report Center" />

    <AuthenticatedLayout>
        <template #breadcrumb>Report Center</template>
        <template #header>
            <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
                <div>
                    <h1 class="text-2xl font-semibold text-slate-900">Report Center</h1>
                    <p class="mt-1 text-sm text-slate-500">Generate laporan arsip, workflow, retensi, peminjaman, dan pemusnahan.</p>
                </div>
                <Link :href="route('reports.schedules')" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">Scheduled Reports</Link>
            </div>
        </template>

        <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <div class="grid gap-4 md:grid-cols-3">
                <select v-model="form.jenis_laporan" class="rounded-lg border-slate-300 text-sm">
                    <option v-for="jenis in jenisLaporan" :key="jenis" :value="jenis">{{ jenis }}</option>
                </select>
                <select v-model="form.format" class="rounded-lg border-slate-300 text-sm" title="Format file laporan yang akan diunduh">
                    <option v-for="format in formats" :key="format" :value="format">{{ format }}</option>
                </select>
                <input v-model="form.tahun" type="number" placeholder="Tahun" class="rounded-lg border-slate-300 text-sm" />
                <input v-model="form.status" type="text" placeholder="Status" class="rounded-lg border-slate-300 text-sm" />
                <input v-model="form.from_date" type="date" class="rounded-lg border-slate-300 text-sm" />
                <input v-model="form.to_date" type="date" class="rounded-lg border-slate-300 text-sm" />
            </div>
            <a :href="exportHref()" title="Unduh laporan dalam format Excel" aria-label="Unduh laporan dalam format Excel" class="mt-5 inline-flex rounded-lg bg-[#0B6E4F] px-4 py-2 text-sm font-semibold text-white">Export Excel</a>
        </section>
    </AuthenticatedLayout>
</template>
