<script setup>
import Pagination from '@/Components/Enterprise/Pagination.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { Archive, Eye, FileDown, Plus, RotateCcw, Search, SquarePen, Trash2 } from '@lucide/vue';
import { reactive, ref, watch } from 'vue';

const props = defineProps({
    items: Object,
    filters: Object,
    units: Array,
    klasifikasis: Array,
    options: Object,
    can: Object,
});

const filter = reactive({
    search: props.filters.search ?? '',
    unit_id: props.filters.unit_id ?? '',
    klasifikasi_arsip_id: props.filters.klasifikasi_arsip_id ?? '',
    kategori_arsip: props.filters.kategori_arsip ?? '',
    status_arsip: props.filters.status_arsip ?? '',
    tingkat_akses: props.filters.tingkat_akses ?? '',
    tahun: props.filters.tahun ?? '',
    trashed: props.filters.trashed ?? '',
});

const selected = ref([]);
const form = useForm({});
let debounce;

watch(filter, () => {
    clearTimeout(debounce);
    debounce = setTimeout(() => router.get(route('arsip-dinamis.index'), filter, { preserveState: true, replace: true }), 350);
});

const destroyItem = (item) => confirm(`Hapus arsip ${item.nomor_arsip}?`) && form.delete(route('arsip-dinamis.destroy', item.id), { preserveScroll: true });
const restoreItem = (item) => form.post(route('arsip-dinamis.restore', item.id), { preserveScroll: true });
const toggleAll = (event) => selected.value = event.target.checked ? props.items.data.map((item) => item.id) : [];
const formatDate = (value) => {
    if (!value) {
        return '-';
    }

    return String(value).slice(0, 10);
};
</script>

<template>
    <Head title="Arsip Dinamis" />
    <AuthenticatedLayout>
        <template #breadcrumb>Arsip Dinamis</template>
        <template #header>
            <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div>
                    <h1 class="text-2xl font-semibold text-[#1E293B]">Arsip Dinamis</h1>
                    <p class="mt-1 text-sm text-[#64748B]">Kelola metadata, file, versi, retensi, dan audit arsip aktif/inaktif.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a v-if="can.export" :href="route('reports.export', { jenis_laporan: 'arsip', format: 'excel', tipe_arsip: 'DINAMIS' })" title="Export daftar arsip dinamis ke Excel" aria-label="Export daftar arsip dinamis ke Excel" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-[#1E293B] shadow-sm hover:bg-slate-50">
                        <FileDown class="h-4 w-4" /> Export Excel
                    </a>
                    <Link v-if="can.create" :href="route('arsip-dinamis.create')" title="Tambah arsip dinamis baru" aria-label="Tambah arsip dinamis baru" class="inline-flex items-center gap-2 rounded-xl bg-[#0B6E4F] px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[#095A41]">
                        <Plus class="h-4 w-4" /> Tambah Arsip
                    </Link>
                </div>
            </div>
        </template>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4 2xl:grid-cols-[minmax(260px,1.4fr)_minmax(150px,1fr)_minmax(170px,1fr)_minmax(150px,1fr)_minmax(140px,0.8fr)_minmax(140px,0.8fr)_minmax(100px,0.7fr)_minmax(140px,0.8fr)]">
                <div class="relative sm:col-span-2 xl:col-span-4 2xl:col-span-1">
                    <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                    <input v-model="filter.search" type="search" placeholder="Cari nomor, judul, perihal, pengirim" class="h-11 w-full min-w-0 rounded-xl border-slate-200 py-2 pl-10 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                </div>
                <select v-model="filter.unit_id" class="h-11 min-w-0 rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]">
                    <option value="">Semua unit</option>
                    <option v-for="unit in units" :key="unit.value" :value="unit.value">{{ unit.label }}</option>
                </select>
                <select v-model="filter.klasifikasi_arsip_id" class="h-11 min-w-0 rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]">
                    <option value="">Semua klasifikasi</option>
                    <option v-for="klasifikasi in klasifikasis" :key="klasifikasi.value" :value="klasifikasi.value">{{ klasifikasi.label }}</option>
                </select>
                <select v-model="filter.kategori_arsip" class="h-11 min-w-0 rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]">
                    <option value="">Semua kategori</option>
                    <option value="Akademik">Akademik</option>
                    <option value="Kepegawaian">Kepegawaian</option>
                    <option value="Kemahasiswaan">Kemahasiswaan</option>
                    <option value="Penelitian">Penelitian</option>
                    <option value="Pengabdian">Pengabdian</option>
                    <option value="BMN">BMN</option>
                    <option value="Kerja Sama">Kerja Sama</option>
                </select>
                <select v-model="filter.status_arsip" class="h-11 min-w-0 rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]">
                    <option value="">Semua status</option>
                    <option v-for="status in options.statuses" :key="status.value" :value="status.value">{{ status.label }}</option>
                </select>
                <select v-model="filter.tingkat_akses" class="h-11 min-w-0 rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]">
                    <option value="">Semua akses</option>
                    <option v-for="level in options.accessLevels" :key="level.value" :value="level.value">{{ level.label }}</option>
                </select>
                <input v-model="filter.tahun" type="number" placeholder="Tahun" class="h-11 min-w-0 rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                <select v-model="filter.trashed" class="h-11 min-w-0 rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]">
                    <option value="">Aktif saja</option>
                    <option value="with">Dengan terhapus</option>
                    <option value="only">Terhapus saja</option>
                </select>
            </div>
            <div v-if="selected.length" class="mt-3 rounded-xl bg-slate-50 px-3 py-2 text-sm font-medium text-[#64748B]">
                {{ selected.length }} arsip dipilih untuk bulk action.
            </div>
        </section>

        <section class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1120px] divide-y divide-slate-100">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="w-16 px-5 py-3 text-left"><input type="checkbox" class="rounded border-slate-300 text-[#0B6E4F] focus:ring-[#0B6E4F]" @change="toggleAll" /></th>
                            <th class="min-w-[300px] px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]">Arsip</th>
                            <th class="min-w-[180px] px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]">Unit</th>
                            <th class="min-w-[160px] px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]">Klasifikasi</th>
                            <th class="min-w-[140px] px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]">Tanggal</th>
                            <th class="min-w-[160px] px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]">Status</th>
                            <th class="w-40 px-5 py-3 text-right text-xs font-semibold uppercase text-[#64748B]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="item in items.data" :key="item.id" class="hover:bg-slate-50">
                            <td class="px-5 py-4"><input v-model="selected" :value="item.id" type="checkbox" class="rounded border-slate-300 text-[#0B6E4F] focus:ring-[#0B6E4F]" /></td>
                            <td class="max-w-[280px] px-5 py-4">
                                <div class="break-words font-semibold text-[#1E293B]">{{ item.nomor_arsip }}</div>
                                <div class="text-sm text-[#64748B]">{{ item.judul }}</div>
                            </td>
                            <td class="px-5 py-4 text-sm text-[#64748B]">{{ item.unit?.nama ?? '-' }}</td>
                            <td class="px-5 py-4 text-sm text-[#64748B]">{{ item.klasifikasi_arsip?.kode ?? '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-sm text-[#64748B]">{{ formatDate(item.tanggal_surat ?? item.tanggal_terima) }}</td>
                            <td class="px-5 py-4">
                                <div class="flex flex-col gap-1">
                                    <span class="w-max rounded-xl px-2.5 py-1 text-xs font-semibold" :class="item.deleted_at ? 'bg-red-50 text-red-700' : item.status_arsip === 'AKTIF' ? 'bg-green-50 text-green-700' : 'bg-slate-100 text-slate-600'">
                                        {{ item.deleted_at ? 'Terhapus' : item.status_arsip }}
                                    </span>
                                    <span class="text-xs text-[#64748B]">{{ item.tingkat_akses }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    <Link :href="route('arsip-dinamis.show', item.id)" title="Lihat detail arsip" aria-label="Lihat detail arsip" class="rounded-xl border border-slate-200 p-2 text-slate-600 hover:bg-slate-50"><Eye class="h-4 w-4" /></Link>
                                    <Link v-if="can.update && !item.deleted_at" :href="route('arsip-dinamis.edit', item.id)" title="Edit metadata arsip" aria-label="Edit metadata arsip" class="rounded-xl border border-slate-200 p-2 text-slate-600 hover:bg-slate-50"><SquarePen class="h-4 w-4" /></Link>
                                    <button v-if="can.restore && item.deleted_at" type="button" title="Restore arsip yang terhapus" aria-label="Restore arsip yang terhapus" class="rounded-xl border border-emerald-100 p-2 text-[#0B6E4F] hover:bg-emerald-50" @click="restoreItem(item)"><RotateCcw class="h-4 w-4" /></button>
                                    <button v-if="can.delete && !item.deleted_at" type="button" title="Hapus arsip secara soft delete" aria-label="Hapus arsip secara soft delete" class="rounded-xl border border-red-100 p-2 text-red-600 hover:bg-red-50" @click="destroyItem(item)"><Trash2 class="h-4 w-4" /></button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="items.data.length === 0">
                            <td colspan="7" class="px-5 py-12 text-center">
                                <Archive class="mx-auto h-10 w-10 text-slate-300" />
                                <div class="mt-2 text-sm font-semibold text-[#1E293B]">Belum ada arsip dinamis</div>
                                <div class="text-sm text-[#64748B]">Tambah arsip pertama untuk mulai mengelola metadata dan file.</div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="flex flex-col gap-3 border-t border-slate-100 px-5 py-4 md:flex-row md:items-center md:justify-between">
                <p class="text-center text-sm text-[#64748B] md:text-left">Menampilkan {{ items.from ?? 0 }}-{{ items.to ?? 0 }} dari {{ items.total }} arsip</p>
                <Pagination :links="items.links" />
            </div>
        </section>
    </AuthenticatedLayout>
</template>
