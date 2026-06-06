<script setup>
import Pagination from '@/Components/Enterprise/Pagination.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ArchiveRestore, Download, FileDown, Pencil, Plus, Search, ShieldAlert, Trash2 } from '@lucide/vue';
import { reactive, watch } from 'vue';

const props = defineProps({ items: Object, filters: Object, categories: Array, can: Object });
const filter = reactive({
    search: props.filters.search ?? '',
    kategori_arsip: props.filters.kategori_arsip ?? '',
    trashed: props.filters.trashed ?? '',
});
let debounce;
const actionForm = useForm({});
const archiveItem = (item) => {
    if (confirm(`Arsipkan/nonaktifkan arsip vital "${item.judul}"?`)) {
        actionForm.delete(route('arsip-vital.archive', item.id), { preserveScroll: true });
    }
};
const restoreItem = (item) => actionForm.post(route('arsip-vital.restore', item.id), { preserveScroll: true });
watch(filter, () => {
    clearTimeout(debounce);
    debounce = setTimeout(() => router.get(route('arsip-vital.index'), filter, { preserveState: true, replace: true }), 350);
});
</script>

<template>
    <Head title="Arsip Vital" />
    <AuthenticatedLayout>
        <template #breadcrumb>Arsip Vital</template>
        <template #header>
            <div class="flex flex-col justify-between gap-3 md:flex-row md:items-center">
                <div>
                    <h1 class="text-2xl font-semibold text-[#1E293B]">Arsip Vital</h1>
                    <p class="mt-1 text-sm text-[#64748B]">Kelola dokumen vital, akses, recovery, backup, dan audit.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a
                        v-if="can.export"
                        :href="route('reports.export', { jenis_laporan: 'arsip', format: 'excel', tipe_arsip: 'VITAL' })"
                        title="Export daftar arsip vital ke Excel"
                        aria-label="Export daftar arsip vital ke Excel"
                        class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                    >
                        <FileDown class="h-4 w-4" />
                        Export Excel
                    </a>
                    <Link
                        v-if="can.create"
                        :href="route('arsip-vital.create')"
                        title="Tambah arsip vital baru"
                        aria-label="Tambah arsip vital baru"
                        class="inline-flex items-center gap-2 rounded-xl bg-[#0B6E4F] px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[#095A41]"
                    >
                        <Plus class="h-4 w-4" />
                        Tambah Arsip Vital
                    </Link>
                </div>
            </div>
        </template>

        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="grid gap-3 md:grid-cols-[1fr_240px_180px]">
                <div class="relative">
                    <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                    <input v-model="filter.search" type="search" placeholder="Cari nomor, judul, kategori" class="w-full rounded-xl border-slate-200 py-2 pl-10 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                </div>
                <select v-model="filter.kategori_arsip" class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]">
                    <option value="">Semua kategori</option>
                    <option v-for="category in categories" :key="category" :value="category">{{ category }}</option>
                </select>
                <select v-model="filter.trashed" class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]">
                    <option value="">Aktif saja</option>
                    <option value="with">Dengan arsip nonaktif</option>
                    <option value="only">Nonaktif saja</option>
                </select>
            </div>
        </section>

        <section class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="divide-y divide-slate-100">
                <div v-for="item in items.data" :key="item.id" class="flex flex-col justify-between gap-4 p-5 md:flex-row md:items-center">
                    <div class="flex items-start gap-3">
                        <div class="rounded-xl bg-red-50 p-2 text-red-600"><ShieldAlert class="h-5 w-5" /></div>
                        <div>
                            <div class="font-semibold text-[#1E293B]">{{ item.nomor_arsip }}</div>
                            <div class="text-sm text-[#64748B]">{{ item.judul }}</div>
                            <div class="mt-1 text-xs font-semibold text-red-600">{{ item.kategori_arsip ?? 'Dokumen Vital' }}</div>
                            <div v-if="item.deleted_at" class="mt-2 inline-flex rounded-full bg-rose-50 px-2 py-0.5 text-xs font-semibold text-rose-700">Nonaktif</div>
                        </div>
                    </div>
                    <div class="flex flex-wrap justify-end gap-2">
                        <a
                            v-if="can.download && item.primary_file"
                            :href="route('arsip-vital.files.download', item.primary_file.id)"
                            title="Download file arsip vital"
                            aria-label="Download file arsip vital"
                            class="rounded-xl border border-slate-200 p-2 text-slate-600 hover:bg-slate-50"
                        >
                            <Download class="h-4 w-4" />
                        </a>
                        <Link :href="route('arsip-vital.show', item.id)" title="Lihat detail atau ajukan akses arsip vital" aria-label="Lihat detail atau ajukan akses arsip vital" class="rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-[#0B6E4F] hover:bg-emerald-50">Detail</Link>
                        <Link
                            v-if="can.update && !item.deleted_at"
                            :href="route('arsip-vital.edit', item.id)"
                            title="Edit metadata arsip vital"
                            aria-label="Edit metadata arsip vital"
                            class="rounded-xl border border-slate-200 p-2 text-slate-600 hover:bg-slate-50"
                        >
                            <Pencil class="h-4 w-4" />
                        </Link>
                        <button
                            v-if="can.archive && !item.deleted_at"
                            type="button"
                            title="Arsipkan/nonaktifkan arsip vital tanpa hard delete"
                            aria-label="Arsipkan atau nonaktifkan arsip vital tanpa hard delete"
                            class="rounded-xl border border-rose-100 p-2 text-rose-600 hover:bg-rose-50"
                            @click="archiveItem(item)"
                        >
                            <Trash2 class="h-4 w-4" />
                        </button>
                        <button
                            v-if="can.restore && item.deleted_at"
                            type="button"
                            title="Restore arsip vital yang diarsipkan"
                            aria-label="Restore arsip vital yang diarsipkan"
                            class="rounded-xl border border-emerald-100 p-2 text-[#0B6E4F] hover:bg-emerald-50"
                            @click="restoreItem(item)"
                        >
                            <ArchiveRestore class="h-4 w-4" />
                        </button>
                    </div>
                </div>
                <div v-if="items.data.length === 0" class="p-10 text-center text-sm text-[#64748B]">Belum ada arsip vital.</div>
            </div>
            <div class="border-t border-slate-100 px-5 py-4">
                <Pagination :links="items.links" />
            </div>
        </section>
    </AuthenticatedLayout>
</template>
