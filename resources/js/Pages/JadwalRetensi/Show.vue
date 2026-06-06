<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({ item: Object });
</script>

<template>
    <Head :title="item.nama" />
    <AuthenticatedLayout>
        <template #breadcrumb>Master Data / JRA / Detail</template>
        <template #header>
            <div class="flex items-end justify-between gap-4">
                <div><h1 class="text-2xl font-semibold text-[#1E293B]">{{ item.nama }}</h1><p class="mt-1 text-sm text-[#64748B]">{{ item.kode }} / {{ item.nasib_akhir }}</p></div>
                <Link :href="route('jadwal-retensis.index')" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali</Link>
            </div>
        </template>
        <section class="grid gap-5 lg:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
                <dl class="grid gap-4 md:grid-cols-2">
                    <div><dt class="text-sm text-[#64748B]">Retensi Aktif</dt><dd class="mt-1 font-semibold">{{ item.retensi_aktif_tahun }} tahun</dd></div>
                    <div><dt class="text-sm text-[#64748B]">Retensi Inaktif</dt><dd class="mt-1 font-semibold">{{ item.retensi_inaktif_tahun }} tahun</dd></div>
                    <div><dt class="text-sm text-[#64748B]">Status</dt><dd class="mt-1 font-semibold">{{ item.status }}</dd></div>
                    <div><dt class="text-sm text-[#64748B]">Nasib Akhir</dt><dd class="mt-1 font-semibold">{{ item.nasib_akhir }}</dd></div>
                    <div class="md:col-span-2"><dt class="text-sm text-[#64748B]">Dasar Hukum</dt><dd class="mt-1">{{ item.dasar_hukum ?? '-' }}</dd></div>
                    <div class="md:col-span-2"><dt class="text-sm text-[#64748B]">Keterangan</dt><dd class="mt-1">{{ item.keterangan ?? '-' }}</dd></div>
                </dl>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-sm font-semibold text-[#1E293B]">Klasifikasi Terkait</h2>
                <div class="mt-4 space-y-3">
                    <div v-for="klasifikasi in item.klasifikasi_arsips" :key="klasifikasi.id" class="rounded-xl border border-slate-100 p-3">
                        <div class="font-semibold">{{ klasifikasi.kode }}</div><div class="text-sm text-[#64748B]">{{ klasifikasi.nama }}</div>
                    </div>
                    <p v-if="item.klasifikasi_arsips.length === 0" class="text-sm text-[#64748B]">Belum digunakan klasifikasi.</p>
                </div>
            </div>
        </section>
    </AuthenticatedLayout>
</template>
