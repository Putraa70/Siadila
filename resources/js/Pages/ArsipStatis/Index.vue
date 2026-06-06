<script setup>
import Pagination from "@/Components/Enterprise/Pagination.vue";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, router, useForm } from "@inertiajs/vue3";
import { Archive, ArrowRightLeft, Download, Eye, FileDown, Pencil, Plus, RotateCcw, Search, Trash2 } from "@lucide/vue";
import { reactive, watch } from "vue";

const props = defineProps({
    items: Object,
    filters: Object,
    units: Array,
    klasifikasis: Array,
    options: Object,
    can: Object,
});

const filter = reactive({
    search: props.filters.search ?? "",
    unit_id: props.filters.unit_id ?? "",
    klasifikasi_arsip_id: props.filters.klasifikasi_arsip_id ?? "",
    status_arsip: props.filters.status_arsip ?? "",
    tingkat_akses: props.filters.tingkat_akses ?? "",
    tahun: props.filters.tahun ?? "",
    trashed: props.filters.trashed ?? "",
});

let debounce;
const actionForm = useForm({});

const formatDate = (value) => value?.slice?.(0, 10) ?? "-";
const deleteItem = (item) => {
    if (confirm(`Nonaktifkan arsip statis "${item.judul}"?`)) {
        actionForm.delete(route("arsip-statis.destroy", item.id), {
            preserveScroll: true,
        });
    }
};
const restoreItem = (item) =>
    actionForm.post(route("arsip-statis.restore", item.id), {
        preserveScroll: true,
    });

watch(filter, () => {
    clearTimeout(debounce);
    debounce = setTimeout(
        () =>
            router.get(route("arsip-statis.index"), filter, {
                preserveState: true,
                replace: true,
            }),
        350,
    );
});
</script>

<template>
    <Head title="Arsip Statis" />

    <AuthenticatedLayout>
        <template #breadcrumb>Arsip Statis</template>
        <template #header>
            <div class="flex flex-col justify-between gap-3 md:flex-row md:items-center">
                <div>
                    <h1 class="text-2xl font-semibold text-[#1E293B]">
                        Arsip Statis
                    </h1>
                    <p class="mt-1 text-sm text-[#64748B]">
                        Kelola repository arsip permanen, file, versi, dan audit.
                    </p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <Link
                        v-if="can.transfer"
                        :href="route('retensi.index')"
                        title="Buka workflow retensi untuk transfer arsip"
                        aria-label="Buka workflow retensi untuk transfer arsip"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-emerald-100 bg-emerald-50 px-4 py-2 text-sm font-semibold text-[#0B6E4F] hover:bg-emerald-100"
                    >
                        <ArrowRightLeft class="h-4 w-4" />
                        Transfer Arsip
                    </Link>
                    <a
                        v-if="can.export"
                        :href="route('reports.export', { jenis_laporan: 'arsip', format: 'excel', tipe_arsip: 'STATIS' })"
                        title="Export daftar arsip statis ke Excel"
                        aria-label="Export daftar arsip statis ke Excel"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-[#1E293B] shadow-sm hover:bg-slate-50"
                    >
                        <FileDown class="h-4 w-4" />
                        Export Excel
                    </a>
                    <Link
                        v-if="can.create"
                        :href="route('arsip-statis.create')"
                        title="Tambah arsip statis baru"
                        aria-label="Tambah arsip statis baru"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0B6E4F] px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[#095A41]"
                    >
                        <Plus class="h-4 w-4" />
                        Tambah Arsip
                    </Link>
                </div>
            </div>
        </template>

        <section
            class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"
        >
            <div
                class="grid gap-3 lg:grid-cols-[1fr_170px_210px_150px_150px_110px_140px]"
            >
                <div class="relative">
                    <Search
                        class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                    />
                    <input
                        v-model="filter.search"
                        type="search"
                        placeholder="Cari nomor, judul, perihal, pengirim"
                        class="w-full rounded-xl border-slate-200 py-2 pl-10 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"
                    />
                </div>
                <select
                    v-model="filter.unit_id"
                    class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"
                >
                    <option value="">Semua unit</option>
                    <option
                        v-for="unit in units"
                        :key="unit.value"
                        :value="unit.value"
                    >
                        {{ unit.label }}
                    </option>
                </select>
                <select
                    v-model="filter.klasifikasi_arsip_id"
                    class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"
                >
                    <option value="">Semua klasifikasi</option>
                    <option
                        v-for="klasifikasi in klasifikasis"
                        :key="klasifikasi.value"
                        :value="klasifikasi.value"
                    >
                        {{ klasifikasi.label }}
                    </option>
                </select>
                <select
                    v-model="filter.status_arsip"
                    class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"
                >
                    <option value="">Semua status</option>
                    <option
                        v-for="status in options.statuses"
                        :key="status.value"
                        :value="status.value"
                    >
                        {{ status.label }}
                    </option>
                </select>
                <select
                    v-model="filter.tingkat_akses"
                    class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"
                >
                    <option value="">Semua akses</option>
                    <option
                        v-for="level in options.accessLevels"
                        :key="level.value"
                        :value="level.value"
                    >
                        {{ level.label }}
                    </option>
                </select>
                <input
                    v-model="filter.tahun"
                    type="number"
                    placeholder="Tahun"
                    class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"
                />
                <select
                    v-model="filter.trashed"
                    class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"
                >
                    <option value="">Aktif saja</option>
                    <option value="with">Dengan nonaktif</option>
                    <option value="only">Nonaktif saja</option>
                </select>
            </div>
        </section>

        <section
            class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
        >
            <div class="overflow-x-auto">
                <table class="w-full min-w-[1120px] divide-y divide-slate-100">
                    <thead class="bg-slate-50">
                        <tr>
                            <th
                                class="min-w-[300px] px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]"
                            >
                                Arsip
                            </th>
                            <th
                                class="min-w-[200px] px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]"
                            >
                                Unit
                            </th>
                            <th
                                class="min-w-[160px] px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]"
                            >
                                Klasifikasi
                            </th>
                            <th
                                class="min-w-[140px] px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]"
                            >
                                Tanggal
                            </th>
                            <th
                                class="min-w-[160px] px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]"
                            >
                                Akses
                            </th>
                            <th
                                class="w-56 px-5 py-3 text-right text-xs font-semibold uppercase text-[#64748B]"
                            >
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr
                            v-for="item in items.data"
                            :key="item.id"
                            class="hover:bg-slate-50"
                        >
                            <td class="px-5 py-4">
                                <div class="font-semibold text-[#1E293B]">
                                    {{ item.nomor_arsip }}
                                </div>
                                <div class="text-sm text-[#64748B]">
                                    {{ item.judul }}
                                </div>
                                <div
                                    v-if="item.deleted_at"
                                    class="mt-2 inline-flex rounded-full bg-rose-50 px-2 py-0.5 text-xs font-semibold text-rose-700"
                                >
                                    Nonaktif
                                </div>
                            </td>
                            <td class="px-5 py-4 text-sm text-[#64748B]">
                                {{ item.unit?.nama ?? "-" }}
                            </td>
                            <td class="px-5 py-4 text-sm text-[#64748B]">
                                {{ item.klasifikasi_arsip?.kode ?? "-" }}
                            </td>
                            <td class="px-5 py-4 text-sm text-[#64748B]">
                                {{ formatDate(item.tanggal_surat ?? item.tanggal_terima) }}
                            </td>
                            <td class="px-5 py-4">
                                <span
                                    class="rounded-xl bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-[#0B6E4F]"
                                >
                                    {{ item.tingkat_akses }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    <Link
                                        :href="route('arsip-statis.show', item.id)"
                                        title="Lihat detail arsip statis"
                                        aria-label="Lihat detail arsip statis"
                                        class="rounded-xl border border-slate-200 p-2 text-slate-600 hover:bg-slate-50"
                                    >
                                        <Eye class="h-4 w-4" />
                                    </Link>
                                    <a
                                        v-if="can.download && item.primary_file"
                                        :href="
                                            route(
                                                'arsip-statis.files.download',
                                                item.primary_file.id,
                                            )
                                        "
                                        title="Download file utama arsip statis"
                                        aria-label="Download file utama arsip statis"
                                        class="rounded-xl border border-slate-200 p-2 text-slate-600 hover:bg-slate-50"
                                    >
                                        <Download class="h-4 w-4" />
                                    </a>
                                    <Link
                                        v-if="can.update && !item.deleted_at"
                                        :href="route('arsip-statis.edit', item.id)"
                                        title="Edit metadata arsip statis"
                                        aria-label="Edit metadata arsip statis"
                                        class="rounded-xl border border-slate-200 p-2 text-slate-600 hover:bg-slate-50"
                                    >
                                        <Pencil class="h-4 w-4" />
                                    </Link>
                                    <button
                                        v-if="can.delete && !item.deleted_at"
                                        type="button"
                                        title="Nonaktifkan arsip statis"
                                        aria-label="Nonaktifkan arsip statis"
                                        class="rounded-xl border border-rose-100 p-2 text-rose-600 hover:bg-rose-50"
                                        @click="deleteItem(item)"
                                    >
                                        <Trash2 class="h-4 w-4" />
                                    </button>
                                    <button
                                        v-if="can.restore && item.deleted_at"
                                        type="button"
                                        title="Restore arsip statis nonaktif"
                                        aria-label="Restore arsip statis nonaktif"
                                        class="rounded-xl border border-emerald-100 p-2 text-[#0B6E4F] hover:bg-emerald-50"
                                        @click="restoreItem(item)"
                                    >
                                        <RotateCcw class="h-4 w-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr v-if="items.data.length === 0">
                            <td colspan="6" class="px-5 py-12 text-center">
                                <Archive
                                    class="mx-auto h-10 w-10 text-slate-300"
                                />
                                <div
                                    class="mt-2 text-sm font-semibold text-[#1E293B]"
                                >
                                    Belum ada arsip statis
                                </div>
                                <div class="text-sm text-[#64748B]">
                                    Arsip statis muncul setelah transfer dari
                                    workflow retensi.
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div
                class="flex flex-col gap-3 border-t border-slate-100 px-5 py-4 md:flex-row md:items-center md:justify-between"
            >
                <p class="text-center text-sm text-[#64748B] md:text-left">
                    Menampilkan {{ items.from ?? 0 }}-{{ items.to ?? 0 }} dari
                    {{ items.total }} arsip
                </p>
                <Pagination :links="items.links" />
            </div>
        </section>
    </AuthenticatedLayout>
</template>
