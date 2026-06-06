<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";

defineProps({
    scheduledReports: { type: Object, required: true },
});

const form = useForm({
    nama: "",
    jenis_laporan: "arsip",
    frekuensi: "BULANAN",
    email_tujuan: "",
    status: "ACTIVE",
});

const submit = () => form.post(route("reports.schedules.store"), { preserveScroll: true });
</script>

<template>
    <Head title="Scheduled Reports" />

    <AuthenticatedLayout>
        <template #breadcrumb>Scheduled Reports</template>
        <template #header>
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-semibold text-slate-900">Scheduled Reports</h1>
                    <p class="mt-1 text-sm text-slate-500">Jadwal otomatis laporan eksekutif.</p>
                </div>
                <Link :href="route('reports.index')" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700">Report Center</Link>
            </div>
        </template>

        <section class="mb-6 rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
            <form class="grid gap-4 md:grid-cols-5" @submit.prevent="submit">
                <input v-model="form.nama" type="text" placeholder="Nama" class="rounded-lg border-slate-300 text-sm" />
                <select v-model="form.jenis_laporan" class="rounded-lg border-slate-300 text-sm">
                    <option>arsip</option>
                    <option>disposisi</option>
                    <option>retensi</option>
                    <option>peminjaman</option>
                    <option>pemusnahan</option>
                </select>
                <select v-model="form.frekuensi" class="rounded-lg border-slate-300 text-sm">
                    <option>HARIAN</option>
                    <option>MINGGUAN</option>
                    <option>BULANAN</option>
                </select>
                <input v-model="form.email_tujuan" type="email" placeholder="Email tujuan" class="rounded-lg border-slate-300 text-sm" />
                <button class="rounded-lg bg-[#0B6E4F] px-4 py-2 text-sm font-semibold text-white">Simpan</button>
            </form>
        </section>

        <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Jenis</th>
                        <th class="px-4 py-3">Frekuensi</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr v-for="report in scheduledReports.data" :key="report.id">
                        <td class="px-4 py-3 font-medium">{{ report.nama }}</td>
                        <td class="px-4 py-3">{{ report.jenis_laporan }}</td>
                        <td class="px-4 py-3">{{ report.frekuensi }}</td>
                        <td class="px-4 py-3">{{ report.email_tujuan }}</td>
                        <td class="px-4 py-3">{{ report.status }}</td>
                    </tr>
                    <tr v-if="scheduledReports.data.length === 0">
                        <td colspan="5" class="px-4 py-10 text-center text-slate-500">Belum ada jadwal laporan.</td>
                    </tr>
                </tbody>
            </table>
        </section>
    </AuthenticatedLayout>
</template>
