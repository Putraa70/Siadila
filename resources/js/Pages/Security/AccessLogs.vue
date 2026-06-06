<script setup>
import Pagination from '@/Components/Enterprise/Pagination.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
defineProps({ items: Object, filters: Object });
</script>
<template>
    <Head title="Riwayat Akses" />
    <AuthenticatedLayout>
        <template #breadcrumb>Security / Riwayat Akses</template>
        <template #header><h1 class="text-2xl font-semibold text-[#1E293B]">Riwayat Akses Arsip Vital</h1></template>
        <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div v-for="item in items.data" :key="item.id" class="border-b border-slate-100 p-5">
                <div class="font-semibold">{{ item.aksi }} · {{ item.arsip?.nomor_arsip }}</div>
                <div class="text-sm text-[#64748B]">{{ item.user?.name ?? '-' }} · {{ item.ip_address ?? '-' }} · {{ item.created_at }}</div>
            </div>
            <div class="p-4"><Pagination :links="items.links" /></div>
        </section>
    </AuthenticatedLayout>
</template>
