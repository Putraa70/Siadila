<script setup>
import Pagination from '@/Components/Enterprise/Pagination.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { Eye, Plus, RotateCcw, Search, SquarePen, Trash2 } from '@lucide/vue';
import { reactive, watch } from 'vue';

const props = defineProps({ items: Object, filters: Object, can: Object });
const filter = reactive({
    search: props.filters.search ?? '',
    status: props.filters.status ?? '',
    trashed: props.filters.trashed ?? '',
});
let debounce;
watch(filter, () => {
    clearTimeout(debounce);
    debounce = setTimeout(() => router.get(route('units.index'), filter, { preserveState: true, replace: true }), 350);
});
const form = useForm({});
const destroyItem = (item) => confirm(`Hapus unit ${item.nama}?`) && form.delete(route('units.destroy', item.id), { preserveScroll: true });
const restoreItem = (item) => form.post(route('units.restore', item.id), { preserveScroll: true });
</script>

<template>
    <Head title="Unit Kerja" />
    <AuthenticatedLayout>
        <template #breadcrumb>Master Data / Unit Kerja</template>
        <template #header>
            <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div>
                    <h1 class="text-2xl font-semibold text-[#1E293B]">Unit Kerja</h1>
                    <p class="mt-1 text-sm text-[#64748B]">Kelola struktur unit kerja hierarkis SIADILA.</p>
                </div>
                <Link v-if="can.create" :href="route('units.create')" class="inline-flex items-center gap-2 rounded-xl bg-[#0B6E4F] px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[#095A41]">
                    <Plus class="h-4 w-4" /> Tambah Unit
                </Link>
            </div>
        </template>

        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="grid gap-3 md:grid-cols-[1fr_180px_180px]">
                <div class="relative">
                    <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                    <input v-model="filter.search" type="search" placeholder="Cari kode, nama, tipe" class="w-full rounded-xl border-slate-200 py-2 pl-10 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                </div>
                <select v-model="filter.status" class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]">
                    <option value="">Semua status</option>
                    <option value="active">Aktif</option>
                    <option value="inactive">Nonaktif</option>
                </select>
                <select v-model="filter.trashed" class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]">
                    <option value="">Aktif saja</option>
                    <option value="with">Dengan terhapus</option>
                    <option value="only">Terhapus saja</option>
                </select>
            </div>
        </section>

        <section class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]">Unit</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]">Parent</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]">Tipe</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]">Status</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold uppercase text-[#64748B]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="item in items.data" :key="item.id" class="hover:bg-slate-50">
                            <td class="px-5 py-4">
                                <div class="font-semibold text-[#1E293B]">{{ item.kode }}</div>
                                <div class="text-sm text-[#64748B]">{{ item.nama }}</div>
                            </td>
                            <td class="px-5 py-4 text-sm text-[#64748B]">{{ item.parent?.nama ?? '-' }}</td>
                            <td class="px-5 py-4 text-sm text-[#64748B]">{{ item.tipe }}</td>
                            <td class="px-5 py-4">
                                <span class="rounded-xl px-2.5 py-1 text-xs font-semibold" :class="item.deleted_at ? 'bg-red-50 text-red-700' : item.status === 'active' ? 'bg-green-50 text-green-700' : 'bg-slate-100 text-slate-600'">
                                    {{ item.deleted_at ? 'Terhapus' : item.status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    <Link :href="route('units.show', item.id)" title="Lihat detail unit kerja" aria-label="Lihat detail unit kerja" class="rounded-xl border border-slate-200 p-2 text-slate-600 hover:bg-slate-50"><Eye class="h-4 w-4" /></Link>
                                    <Link v-if="can.update && !item.deleted_at" :href="route('units.edit', item.id)" title="Edit unit kerja" aria-label="Edit unit kerja" class="rounded-xl border border-slate-200 p-2 text-slate-600 hover:bg-slate-50"><SquarePen class="h-4 w-4" /></Link>
                                    <button v-if="can.update && item.deleted_at" type="button" title="Restore unit kerja" aria-label="Restore unit kerja" class="rounded-xl border border-emerald-100 p-2 text-[#0B6E4F] hover:bg-emerald-50" @click="restoreItem(item)"><RotateCcw class="h-4 w-4" /></button>
                                    <button v-if="can.delete && !item.deleted_at" type="button" title="Hapus unit kerja secara soft delete" aria-label="Hapus unit kerja secara soft delete" class="rounded-xl border border-red-100 p-2 text-red-600 hover:bg-red-50" @click="destroyItem(item)"><Trash2 class="h-4 w-4" /></button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="items.data.length === 0"><td colspan="5" class="px-5 py-10 text-center text-sm text-[#64748B]">Belum ada unit kerja.</td></tr>
                    </tbody>
                </table>
            </div>
            <div class="flex items-center justify-between gap-4 border-t border-slate-100 px-5 py-4">
                <p class="text-sm text-[#64748B]">Menampilkan {{ items.from ?? 0 }}-{{ items.to ?? 0 }} dari {{ items.total }} unit</p>
                <Pagination :links="items.links" />
            </div>
        </section>
    </AuthenticatedLayout>
</template>
