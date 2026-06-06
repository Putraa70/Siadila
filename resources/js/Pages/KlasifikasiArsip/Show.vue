<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({ item: Object });
</script>

<template>
    <Head :title="item.nama" />
    <AuthenticatedLayout>
        <template #breadcrumb>Master Data / Klasifikasi Arsip / Detail</template>
        <template #header>
            <div class="flex items-end justify-between gap-4">
                <div><h1 class="text-2xl font-semibold text-[#1E293B]">{{ item.nama }}</h1><p class="mt-1 text-sm text-[#64748B]">{{ item.kode }}</p></div>
                <Link :href="route('klasifikasi-arsips.index')" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali</Link>
            </div>
        </template>
        <section class="grid gap-5 lg:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
                <dl class="grid gap-4 md:grid-cols-2">
                    <div><dt class="text-sm text-[#64748B]">Parent</dt><dd class="mt-1 font-semibold">{{ item.parent?.nama ?? 'Root klasifikasi' }}</dd></div>
                    <div><dt class="text-sm text-[#64748B]">Status</dt><dd class="mt-1 font-semibold">{{ item.status }}</dd></div>
                    <div><dt class="text-sm text-[#64748B]">JRA</dt><dd class="mt-1 font-semibold">{{ item.jadwal_retensi?.kode }} - {{ item.jadwal_retensi?.nama }}</dd></div>
                    <div><dt class="text-sm text-[#64748B]">Retensi</dt><dd class="mt-1 font-semibold">{{ item.jadwal_retensi?.retensi_aktif_tahun }} + {{ item.jadwal_retensi?.retensi_inaktif_tahun }} tahun</dd></div>
                    <div class="md:col-span-2"><dt class="text-sm text-[#64748B]">Deskripsi</dt><dd class="mt-1">{{ item.deskripsi ?? '-' }}</dd></div>
                </dl>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-sm font-semibold text-[#1E293B]">Child Klasifikasi</h2>
                <div class="mt-4 space-y-3">
                    <div v-for="child in item.children" :key="child.id" class="rounded-xl border border-slate-100 p-3"><div class="font-semibold">{{ child.kode }}</div><div class="text-sm text-[#64748B]">{{ child.nama }}</div></div>
                    <p v-if="item.children.length === 0" class="text-sm text-[#64748B]">Belum ada child klasifikasi.</p>
                </div>
            </div>
        </section>
    </AuthenticatedLayout>
</template>
