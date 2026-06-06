<script setup>
import Pagination from '@/Components/Enterprise/Pagination.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';

defineProps({ items: Object, filters: Object });
const approve = (item) => router.post(route('arsip-vital.access.approve', item.id), {}, { preserveScroll: true });
const reject = (item) => router.post(route('arsip-vital.access.reject', item.id), {}, { preserveScroll: true });
</script>

<template>
    <Head title="Permintaan Akses" />
    <AuthenticatedLayout>
        <template #breadcrumb>Security / Permintaan Akses</template>
        <template #header><h1 class="text-2xl font-semibold text-[#1E293B]">Permintaan Akses</h1></template>
        <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div v-for="item in items.data" :key="item.id" class="flex items-center justify-between border-b border-slate-100 p-5">
                <div><div class="font-semibold">{{ item.arsip?.nomor_arsip }}</div><div class="text-sm text-[#64748B]">{{ item.requester?.name }} · {{ item.status }}</div></div>
                <div class="flex gap-2"><button class="rounded-xl bg-[#0B6E4F] px-3 py-2 text-sm font-semibold text-white" @click="approve(item)">Approve</button><button class="rounded-xl border border-red-100 px-3 py-2 text-sm font-semibold text-red-600" @click="reject(item)">Reject</button></div>
            </div>
            <div class="p-4"><Pagination :links="items.links" /></div>
        </section>
    </AuthenticatedLayout>
</template>
