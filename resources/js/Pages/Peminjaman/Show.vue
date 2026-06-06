<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps({ peminjaman: Object });
</script>

<template>
    <Head title="Detail Peminjaman" />
    <AuthenticatedLayout>
        <template #breadcrumb>Peminjaman / Detail</template>
        <template #header>
            <h1 class="text-2xl font-semibold text-[#1E293B]">Detail Peminjaman</h1>
        </template>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <div class="text-xs font-semibold uppercase text-[#64748B]">Arsip</div>
                    <div class="mt-1 font-semibold text-[#1E293B]">{{ peminjaman.arsip?.nomor_arsip ?? '-' }}</div>
                    <div class="text-sm text-[#64748B]">{{ peminjaman.arsip?.judul ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-xs font-semibold uppercase text-[#64748B]">Status</div>
                    <div class="mt-1 font-semibold text-[#0B6E4F]">{{ peminjaman.status }}</div>
                </div>
                <div>
                    <div class="text-xs font-semibold uppercase text-[#64748B]">Peminjam</div>
                    <div class="mt-1 font-semibold text-[#1E293B]">{{ peminjaman.requested_by?.name ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-xs font-semibold uppercase text-[#64748B]">Jatuh Tempo</div>
                    <div class="mt-1 font-semibold text-[#1E293B]">{{ peminjaman.tanggal_jatuh_tempo ?? '-' }}</div>
                </div>
                <div class="md:col-span-2">
                    <div class="text-xs font-semibold uppercase text-[#64748B]">Tujuan</div>
                    <div class="mt-1 text-sm leading-6 text-[#1E293B]">{{ peminjaman.tujuan }}</div>
                </div>
            </div>
        </section>
    </AuthenticatedLayout>
</template>
