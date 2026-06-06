<script setup>
import Pagination from '@/Components/Enterprise/Pagination.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
defineProps({ items: Object, filters: Object });
const approve = (item) => router.post(route('security.recovery.approve', item.id), {}, { preserveScroll: true });
const recovered = (item) => router.post(route('security.recovery.recovered', item.id), {}, { preserveScroll: true });
</script>
<template>
    <Head title="Monitoring Recovery" />
    <AuthenticatedLayout>
        <template #breadcrumb>Security / Recovery</template>
        <template #header><h1 class="text-2xl font-semibold text-[#1E293B]">Monitoring Recovery</h1></template>
        <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div v-for="item in items.data" :key="item.id" class="flex items-center justify-between border-b border-slate-100 p-5">
                <div><div class="font-semibold">{{ item.arsip?.nomor_arsip }} · {{ item.status }}</div><div class="text-sm text-[#64748B]">{{ item.alasan }}</div></div>
                <div class="flex gap-2"><button class="rounded-xl bg-[#0B6E4F] px-3 py-2 text-sm font-semibold text-white" @click="approve(item)">Approve</button><button class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold" @click="recovered(item)">Recovered</button></div>
            </div>
            <div class="p-4"><Pagination :links="items.links" /></div>
        </section>
    </AuthenticatedLayout>
</template>
