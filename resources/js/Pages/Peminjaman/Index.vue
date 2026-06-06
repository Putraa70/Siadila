<script setup>
import Pagination from '@/Components/Enterprise/Pagination.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({ items: Object, filters: Object });
</script>

<template>
    <Head title="Peminjaman" />
    <AuthenticatedLayout>
        <template #breadcrumb>Peminjaman</template>
        <template #header>
            <h1 class="text-2xl font-semibold text-[#1E293B]">Peminjaman Arsip</h1>
        </template>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]">Arsip</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]">Peminjam</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]">Status</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold uppercase text-[#64748B]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="item in items.data" :key="item.id">
                            <td class="px-5 py-4">
                                <div class="font-semibold text-[#1E293B]">{{ item.arsip?.nomor_arsip ?? '-' }}</div>
                                <div class="text-sm text-[#64748B]">{{ item.arsip?.judul ?? '-' }}</div>
                            </td>
                            <td class="px-5 py-4 text-sm text-[#64748B]">{{ item.requested_by?.name ?? '-' }}</td>
                            <td class="px-5 py-4 text-sm font-semibold text-[#0B6E4F]">{{ item.status }}</td>
                            <td class="px-5 py-4 text-right">
                                <Link :href="route('peminjaman.show', item.id)" class="text-sm font-semibold text-[#0B6E4F]">Detail</Link>
                            </td>
                        </tr>
                        <tr v-if="items.data.length === 0">
                            <td colspan="4" class="px-5 py-10 text-center text-sm text-[#64748B]">Belum ada peminjaman.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-100 px-5 py-4">
                <Pagination :links="items.links" />
            </div>
        </section>
    </AuthenticatedLayout>
</template>
