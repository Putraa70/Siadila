<script setup>
import Pagination from '@/Components/Enterprise/Pagination.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
defineProps({ items: Object });
</script>
<template>
    <Head title="Monitoring Backup" />
    <AuthenticatedLayout>
        <template #breadcrumb>Security / Backup</template>
        <template #header><h1 class="text-2xl font-semibold text-[#1E293B]">Monitoring Backup</h1></template>
        <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div v-for="item in items.data" :key="item.id" class="border-b border-slate-100 p-5">
                <div class="font-semibold">{{ item.jenis_backup }} · {{ item.status }}</div>
                <div class="text-sm text-[#64748B]">{{ item.lokasi_file }} · {{ item.ukuran_file }} bytes</div>
            </div>
            <div class="p-4"><Pagination :links="items.links" /></div>
        </section>
    </AuthenticatedLayout>
</template>
