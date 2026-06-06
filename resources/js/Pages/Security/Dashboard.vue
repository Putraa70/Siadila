<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({ metrics: Object });
</script>

<template>
    <Head title="Security Dashboard" />
    <AuthenticatedLayout>
        <template #breadcrumb>Security Center</template>
        <template #header>
            <h1 class="text-2xl font-semibold text-[#1E293B]">Security Dashboard</h1>
        </template>
        <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <article v-for="card in [
                ['Total Arsip Vital', metrics.totalVital],
                ['Permintaan Akses', metrics.accessRequests],
                ['Download Hari Ini', metrics.downloadsToday],
                ['Akses Ditolak', metrics.deniedAccess],
                ['Recovery Request', metrics.recoveryRequests],
                ['Backup Terakhir', metrics.lastBackup?.status ?? '-'],
            ]" :key="card[0]" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="text-sm font-medium text-[#64748B]">{{ card[0] }}</div>
                <div class="mt-2 text-3xl font-semibold text-[#1E293B]">{{ card[1] }}</div>
            </article>
        </section>
        <section class="mt-5 flex flex-wrap gap-3">
            <Link :href="route('security.access-requests')" class="rounded-xl bg-[#0B6E4F] px-4 py-2 text-sm font-semibold text-white">Permintaan Akses</Link>
            <Link :href="route('security.access-logs')" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700">Riwayat Akses</Link>
            <Link :href="route('security.backups')" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700">Backup</Link>
            <Link :href="route('security.recoveries')" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700">Recovery</Link>
        </section>
    </AuthenticatedLayout>
</template>
