<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import { Download, FileText, History, Layers, Lock, Pencil, Trash2, Upload } from "@lucide/vue";
import { ref } from "vue";

const props = defineProps({
    item: Object,
    auditTrail: Array,
    can: Object,
});

const activeTab = ref("metadata");
const uploadForm = useForm({
    file: null,
    change_note: "",
    is_primary: false,
});
const actionForm = useForm({});
const tabs = [
    { key: "metadata", label: "Metadata", icon: FileText },
    { key: "file", label: "File", icon: Lock },
    { key: "version", label: "Versi", icon: Layers },
    { key: "audit", label: "Audit Log", icon: History },
];

const uploadFile = () =>
    uploadForm.post(route("arsip-statis.files.store", props.item.id), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => uploadForm.reset(),
    });
const deleteFile = (file) => {
    if (confirm(`Hapus file "${file.original_name}"?`)) {
        actionForm.delete(route("arsip-statis.files.destroy", file.id), {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <Head :title="item.judul" />

    <AuthenticatedLayout>
        <template #breadcrumb>Arsip Statis / Detail</template>
        <template #header>
            <div class="flex flex-col justify-between gap-3 md:flex-row md:items-center">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-2xl font-semibold text-[#1E293B]">
                            {{ item.judul }}
                        </h1>
                        <span
                            class="rounded-xl bg-emerald-50 px-3 py-1 text-xs font-semibold text-[#0B6E4F]"
                        >
                            STATIS
                        </span>
                    </div>
                    <p class="mt-1 text-sm text-[#64748B]">
                        {{ item.nomor_arsip }}
                    </p>
                </div>
                <Link
                    v-if="can.update"
                    :href="route('arsip-statis.edit', item.id)"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0B6E4F] px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[#095A41]"
                >
                    <Pencil class="h-4 w-4" />
                    Edit Metadata
                </Link>
            </div>
        </template>

        <section class="grid gap-5 xl:grid-cols-[1fr_320px]">
            <div
                class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
            >
                <div
                    class="flex gap-1 overflow-x-auto border-b border-slate-100 bg-slate-50 p-2"
                >
                    <button
                        v-for="tab in tabs"
                        :key="tab.key"
                        type="button"
                        class="inline-flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-semibold transition"
                        :class="
                            activeTab === tab.key
                                ? 'bg-white text-[#0B6E4F] shadow-sm'
                                : 'text-slate-500 hover:bg-white'
                        "
                        @click="activeTab = tab.key"
                    >
                        <component :is="tab.icon" class="h-4 w-4" />
                        {{ tab.label }}
                    </button>
                </div>

                <div class="p-5">
                    <div
                        v-if="activeTab === 'metadata'"
                        class="grid gap-4 md:grid-cols-2"
                    >
                        <div
                            v-for="row in [
                                ['Unit Kerja', item.unit?.nama],
                                ['Klasifikasi', item.klasifikasi_arsip?.nama],
                                ['Nomor Surat', item.nomor_surat],
                                ['Nomor Agenda', item.nomor_agenda],
                                ['Perihal', item.perihal],
                                ['Kategori', item.kategori_arsip],
                                ['Unit Pengolah', item.unit_pengolah],
                                ['Penyimpan Arsip', item.penyimpan_arsip],
                                ['Media Arsip', item.media_arsip],
                                ['Jumlah Berkas', item.jumlah_berkas],
                                ['Tingkat Akses', item.tingkat_akses],
                                ['Tanggal Surat', item.tanggal_surat],
                                ['Tanggal Terima', item.tanggal_terima],
                                ['Pengirim', item.pengirim],
                                ['Penerima', item.penerima],
                                ['OCR Status', item.ocr_status],
                                ['Indexed At', item.indexed_at],
                            ]"
                            :key="row[0]"
                            class="rounded-xl border border-slate-100 p-4"
                        >
                            <div
                                class="text-xs font-semibold uppercase text-[#64748B]"
                            >
                                {{ row[0] }}
                            </div>
                            <div
                                class="mt-1 text-sm font-semibold text-[#1E293B]"
                            >
                                {{ row[1] ?? "-" }}
                            </div>
                        </div>
                        <div
                            class="rounded-xl border border-slate-100 p-4 md:col-span-2"
                        >
                            <div
                                class="text-xs font-semibold uppercase text-[#64748B]"
                            >
                                Deskripsi
                            </div>
                            <div class="mt-1 text-sm leading-6 text-[#1E293B]">
                                {{ item.deskripsi ?? "-" }}
                            </div>
                        </div>
                        <div
                            class="rounded-xl border border-slate-100 p-4 md:col-span-2"
                        >
                            <div
                                class="text-xs font-semibold uppercase text-[#64748B]"
                            >
                                Lokasi Fisik
                            </div>
                            <div class="mt-3 grid gap-3 md:grid-cols-3">
                                <div
                                    v-for="row in [
                                        ['Gedung', item.gedung],
                                        ['Ruangan', item.ruangan],
                                        ['Lemari', item.lemari],
                                        ['Rak', item.rak],
                                        ['Box', item.box],
                                        ['Folder', item.folder],
                                    ]"
                                    :key="row[0]"
                                    class="rounded-xl bg-slate-50 px-3 py-2"
                                >
                                    <div class="text-xs font-semibold uppercase text-[#64748B]">{{ row[0] }}</div>
                                    <div class="mt-1 text-sm font-semibold text-[#1E293B]">{{ row[1] ?? "-" }}</div>
                                </div>
                            </div>
                            <div class="mt-3 rounded-xl bg-emerald-50 px-3 py-2 text-sm font-semibold text-[#0B6E4F]">
                                {{ item.lokasi_fisik ?? "-" }}
                            </div>
                        </div>
                    </div>

                    <div
                        v-else-if="activeTab === 'file'"
                        class="divide-y divide-slate-100 rounded-xl border border-slate-100"
                    >
                        <form
                            v-if="can.update"
                            class="space-y-3 bg-emerald-50/50 p-4"
                            @submit.prevent="uploadFile"
                        >
                            <div class="grid gap-3 lg:grid-cols-[1fr_220px_auto_auto] lg:items-center">
                                <input
                                    type="file"
                                    title="Pilih file arsip statis untuk diupload"
                                    aria-label="Pilih file arsip statis untuk diupload"
                                    class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm"
                                    @input="uploadForm.file = $event.target.files[0]"
                                />
                                <input
                                    v-model="uploadForm.change_note"
                                    type="text"
                                    placeholder="Catatan versi"
                                    class="rounded-xl border-slate-200 text-sm shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"
                                />
                                <label class="inline-flex items-center gap-2 text-sm font-semibold text-[#1E293B]">
                                    <input
                                        v-model="uploadForm.is_primary"
                                        type="checkbox"
                                        class="rounded border-slate-300 text-[#0B6E4F] focus:ring-[#0B6E4F]"
                                    />
                                    Primary
                                </label>
                                <button
                                    type="submit"
                                    title="Upload file dan buat versi arsip statis"
                                    aria-label="Upload file dan buat versi arsip statis"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0B6E4F] px-4 py-2 text-sm font-semibold text-white hover:bg-[#095A41]"
                                    :disabled="uploadForm.processing"
                                >
                                    <Upload class="h-4 w-4" />
                                    Upload
                                </button>
                            </div>
                            <p v-if="uploadForm.errors.file" class="text-sm text-rose-600">
                                {{ uploadForm.errors.file }}
                            </p>
                        </form>
                        <div
                            v-for="file in item.files"
                            :key="file.id"
                            class="flex flex-col justify-between gap-3 p-4 md:flex-row md:items-center"
                        >
                            <div>
                                <div class="font-semibold text-[#1E293B]">
                                    {{ file.original_name }}
                                </div>
                                <div class="text-sm text-[#64748B]">
                                    {{ file.extension }} ·
                                    {{ Math.ceil(file.size / 1024) }} KB ·
                                    {{ file.is_primary ? "Primary" : "Lampiran" }}
                                </div>
                            </div>
                            <a
                                v-if="can.download"
                                :href="
                                    route(
                                        'arsip-statis.files.download',
                                        file.id,
                                    )
                                "
                                title="Download file arsip statis"
                                aria-label="Download file arsip statis"
                                class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                            >
                                <Download class="h-4 w-4" /> Download
                            </a>
                            <button
                                v-if="can.update"
                                type="button"
                                title="Hapus file arsip statis"
                                aria-label="Hapus file arsip statis"
                                class="inline-flex items-center gap-2 rounded-xl border border-rose-100 px-3 py-2 text-sm font-semibold text-rose-600 hover:bg-rose-50"
                                @click="deleteFile(file)"
                            >
                                <Trash2 class="h-4 w-4" /> Hapus
                            </button>
                        </div>
                        <div
                            v-if="item.files.length === 0"
                            class="p-8 text-center text-sm text-[#64748B]"
                        >
                            Belum ada file arsip.
                        </div>
                    </div>

                    <div
                        v-else-if="activeTab === 'version'"
                        class="divide-y divide-slate-100 rounded-xl border border-slate-100"
                    >
                        <div
                            v-for="version in item.versions"
                            :key="version.id"
                            class="p-4"
                        >
                            <div class="font-semibold text-[#1E293B]">
                                Versi {{ version.version_number }} ·
                                {{ version.file?.original_name }}
                            </div>
                            <div class="mt-1 text-sm text-[#64748B]">
                                {{ version.change_note ?? "Tanpa catatan" }} ·
                                {{ version.creator?.name ?? "-" }} ·
                                {{ version.created_at }}
                            </div>
                        </div>
                        <div
                            v-if="item.versions.length === 0"
                            class="p-8 text-center text-sm text-[#64748B]"
                        >
                            Belum ada versi file.
                        </div>
                    </div>

                    <div
                        v-else
                        class="divide-y divide-slate-100 rounded-xl border border-slate-100"
                    >
                        <div
                            v-for="audit in auditTrail"
                            :key="audit.id"
                            class="p-4"
                        >
                            <div class="font-semibold text-[#1E293B]">
                                {{ audit.description }}
                            </div>
                            <div class="mt-1 text-sm text-[#64748B]">
                                {{ audit.event }} · {{ audit.causer ?? "-" }} ·
                                {{ audit.created_at }}
                            </div>
                        </div>
                        <div
                            v-if="auditTrail.length === 0"
                            class="p-8 text-center text-sm text-[#64748B]"
                        >
                            Belum ada audit log.
                        </div>
                    </div>
                </div>
            </div>

            <aside class="space-y-5">
                <div
                    class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
                >
                    <h2 class="text-sm font-semibold uppercase text-[#64748B]">
                        Retensi
                    </h2>
                    <div class="mt-3 text-2xl font-semibold text-[#1E293B]">
                        {{ item.retensi_due_at ?? "-" }}
                    </div>
                    <p class="mt-1 text-sm text-[#64748B]">
                        {{
                            item.klasifikasi_arsip?.jadwal_retensi?.nama ??
                            "Belum ada JRA"
                        }}
                    </p>
                </div>
                <div
                    class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
                >
                    <h2 class="text-sm font-semibold uppercase text-[#64748B]">
                        Akses
                    </h2>
                    <div
                        class="mt-3 rounded-xl bg-emerald-50 px-3 py-2 text-sm font-semibold text-[#0B6E4F]"
                    >
                        {{ item.tingkat_akses }}
                    </div>
                    <p class="mt-3 text-sm text-[#64748B]">
                        Dibuat oleh {{ item.creator?.name ?? "-" }}
                    </p>
                </div>
            </aside>
        </section>
    </AuthenticatedLayout>
</template>
