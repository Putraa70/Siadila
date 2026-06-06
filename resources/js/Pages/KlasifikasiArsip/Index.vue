<script setup>
import Pagination from '@/Components/Enterprise/Pagination.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { Eye, Plus, RotateCcw, Search, SquarePen, Trash2 } from '@lucide/vue';
import { reactive, watch } from 'vue';

const props = defineProps({ items: Object, filters: Object, jadwalRetensis: Array, can: Object });
const filter = reactive({ search: props.filters.search ?? '', status: props.filters.status ?? '', jadwal_retensi_id: props.filters.jadwal_retensi_id ?? '', trashed: props.filters.trashed ?? '' });
let debounce;
watch(filter, () => { clearTimeout(debounce); debounce = setTimeout(() => router.get(route('klasifikasi-arsips.index'), filter, { preserveState: true, replace: true }), 350); });
const form = useForm({});
const destroyItem = (item) => confirm(`Hapus klasifikasi ${item.nama}?`) && form.delete(route('klasifikasi-arsips.destroy', item.id), { preserveScroll: true });
const restoreItem = (item) => form.post(route('klasifikasi-arsips.restore', item.id), { preserveScroll: true });
</script>

<template>
    <Head title="Klasifikasi Arsip" />
    <AuthenticatedLayout>
        <template #breadcrumb>Master Data / Klasifikasi Arsip</template>
        <template #header>
            <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div><h1 class="text-2xl font-semibold text-[#1E293B]">Klasifikasi Arsip</h1><p class="mt-1 text-sm text-[#64748B]">Kelola struktur klasifikasi dan relasi Jadwal Retensi Arsip.</p></div>
                <Link v-if="can.create" :href="route('klasifikasi-arsips.create')" class="inline-flex items-center gap-2 rounded-xl bg-[#0B6E4F] px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[#095A41]"><Plus class="h-4 w-4" /> Tambah Klasifikasi</Link>
            </div>
        </template>
        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="grid gap-3 md:grid-cols-[1fr_180px_260px_180px]">
                <div class="relative"><Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" /><input v-model="filter.search" type="search" placeholder="Cari kode, nama, deskripsi" class="w-full rounded-xl border-slate-200 py-2 pl-10 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" /></div>
                <select v-model="filter.status" class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"><option value="">Semua status</option><option value="active">Aktif</option><option value="inactive">Nonaktif</option></select>
                <select v-model="filter.jadwal_retensi_id" class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"><option value="">Semua JRA</option><option v-for="jra in jadwalRetensis" :key="jra.value" :value="jra.value">{{ jra.label }}</option></select>
                <select v-model="filter.trashed" class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"><option value="">Aktif saja</option><option value="with">Dengan terhapus</option><option value="only">Terhapus saja</option></select>
            </div>
        </section>
        <section class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto"><table class="min-w-full divide-y divide-slate-100">
                <thead class="bg-slate-50"><tr><th class="px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]">Klasifikasi</th><th class="px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]">Parent</th><th class="px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]">JRA</th><th class="px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]">Status</th><th class="px-5 py-3 text-right text-xs font-semibold uppercase text-[#64748B]">Aksi</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                    <tr v-for="item in items.data" :key="item.id" class="hover:bg-slate-50">
                        <td class="px-5 py-4"><div class="font-semibold text-[#1E293B]">{{ item.kode }}</div><div class="text-sm text-[#64748B]">{{ item.nama }}</div></td>
                        <td class="px-5 py-4 text-sm text-[#64748B]">{{ item.parent?.nama ?? '-' }}</td>
                        <td class="px-5 py-4"><div class="font-semibold text-sm">{{ item.jadwal_retensi?.kode }}</div><div class="text-xs text-[#64748B]">{{ item.jadwal_retensi?.nasib_akhir }}</div></td>
                        <td class="px-5 py-4"><span class="rounded-xl px-2.5 py-1 text-xs font-semibold" :class="item.deleted_at ? 'bg-red-50 text-red-700' : item.status === 'active' ? 'bg-green-50 text-green-700' : 'bg-slate-100 text-slate-600'">{{ item.deleted_at ? 'Terhapus' : item.status === 'active' ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="px-5 py-4"><div class="flex justify-end gap-2"><Link :href="route('klasifikasi-arsips.show', item.id)" title="Lihat detail klasifikasi" aria-label="Lihat detail klasifikasi" class="rounded-xl border border-slate-200 p-2 text-slate-600 hover:bg-slate-50"><Eye class="h-4 w-4" /></Link><Link v-if="can.update && !item.deleted_at" :href="route('klasifikasi-arsips.edit', item.id)" title="Edit klasifikasi arsip" aria-label="Edit klasifikasi arsip" class="rounded-xl border border-slate-200 p-2 text-slate-600 hover:bg-slate-50"><SquarePen class="h-4 w-4" /></Link><button v-if="can.update && item.deleted_at" title="Restore klasifikasi arsip" aria-label="Restore klasifikasi arsip" class="rounded-xl border border-emerald-100 p-2 text-[#0B6E4F] hover:bg-emerald-50" @click="restoreItem(item)"><RotateCcw class="h-4 w-4" /></button><button v-if="can.delete && !item.deleted_at" title="Hapus klasifikasi secara soft delete" aria-label="Hapus klasifikasi secara soft delete" class="rounded-xl border border-red-100 p-2 text-red-600 hover:bg-red-50" @click="destroyItem(item)"><Trash2 class="h-4 w-4" /></button></div></td>
                    </tr>
                    <tr v-if="items.data.length === 0"><td colspan="5" class="px-5 py-10 text-center text-sm text-[#64748B]">Belum ada klasifikasi arsip.</td></tr>
                </tbody>
            </table></div>
            <div class="flex items-center justify-between gap-4 border-t border-slate-100 px-5 py-4"><p class="text-sm text-[#64748B]">Menampilkan {{ items.from ?? 0 }}-{{ items.to ?? 0 }} dari {{ items.total }} klasifikasi</p><Pagination :links="items.links" /></div>
        </section>
    </AuthenticatedLayout>
</template>
