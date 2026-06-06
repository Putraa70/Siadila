<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Download, LockKeyhole, Pencil, Trash2 } from '@lucide/vue';

const props = defineProps({
    item: Object,
    hasTemporaryAccess: Boolean,
    hasFullAccess: Boolean,
    canDownload: Boolean,
    can: {
        type: Object,
        default: () => ({}),
    },
    metadataRestricted: {
        type: Boolean,
        default: false,
    },
});
const accessForm = useForm({ alasan: '' });
const recoveryForm = useForm({ alasan: '' });
const actionForm = useForm({});
const accessControlLabel = () => {
    if (props.hasFullAccess) {
        return 'Akses penuh role: Aktif';
    }

    return `Akses sementara: ${props.hasTemporaryAccess ? 'Aktif' : 'Tidak aktif'}`;
};

const requestAccess = () => accessForm.post(route('arsip-vital.request-access', props.item.id), { preserveScroll: true, onSuccess: () => accessForm.reset() });
const requestRecovery = () => recoveryForm.post(route('security.recovery.request', props.item.id), { preserveScroll: true, onSuccess: () => recoveryForm.reset() });
const archiveVital = () => {
    if (confirm(`Arsipkan/nonaktifkan arsip vital "${props.item.judul}"?`)) {
        actionForm.delete(route('arsip-vital.archive', props.item.id), { preserveScroll: true });
    }
};
</script>

<template>
    <Head :title="metadataRestricted ? 'Request Access Arsip Vital' : item.judul" />
    <AuthenticatedLayout>
        <template #breadcrumb>Arsip Vital / Detail</template>
        <template #header>
            <div class="flex flex-col justify-between gap-3 md:flex-row md:items-center">
                <div>
                    <h1 class="text-2xl font-semibold text-[#1E293B]">
                        {{ metadataRestricted ? 'Request Access Arsip Vital' : item.judul }}
                    </h1>
                    <p class="mt-1 text-sm text-[#64748B]">
                        {{ metadataRestricted ? 'Metadata arsip vital dilindungi sampai akses disetujui.' : item.nomor_arsip }}
                    </p>
                </div>
                <div v-if="!metadataRestricted" class="flex flex-wrap gap-2">
                    <Link
                        v-if="can.update"
                        :href="route('arsip-vital.edit', item.id)"
                        class="inline-flex items-center gap-2 rounded-xl bg-[#0B6E4F] px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[#095A41]"
                    >
                        <Pencil class="h-4 w-4" />
                        Edit Metadata
                    </Link>
                    <button
                        v-if="can.archive"
                        type="button"
                        class="inline-flex items-center gap-2 rounded-xl border border-rose-100 px-4 py-2 text-sm font-semibold text-rose-600 hover:bg-rose-50"
                        @click="archiveVital"
                    >
                        <Trash2 class="h-4 w-4" />
                        Arsipkan
                    </button>
                </div>
            </div>
        </template>

        <section v-if="metadataRestricted" class="mx-auto max-w-xl rounded-2xl border border-red-100 bg-white p-6 shadow-sm">
            <div class="flex items-center gap-2 text-red-700">
                <LockKeyhole class="h-5 w-5" />
                <span class="font-semibold">Akses Terbatas</span>
            </div>
            <p class="mt-3 text-sm leading-6 text-[#64748B]">
                Detail metadata, klasifikasi, dan nama file arsip vital hanya tersedia setelah permintaan akses disetujui.
            </p>
            <form class="mt-5 space-y-3" @submit.prevent="requestAccess">
                <textarea v-model="accessForm.alasan" rows="4" placeholder="Alasan akses" class="w-full rounded-xl border-slate-200 text-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"></textarea>
                <button class="w-full rounded-xl bg-[#0B6E4F] px-4 py-2 text-sm font-semibold text-white">Ajukan Akses</button>
            </form>
        </section>

        <section v-else class="grid gap-5 xl:grid-cols-[1fr_340px]">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="grid gap-4 md:grid-cols-2">
                    <div v-for="row in [
                        ['Unit', item.unit?.nama],
                        ['Klasifikasi', item.klasifikasi_arsip?.nama],
                        ['Nomor Surat', item.nomor_surat],
                        ['Nomor Agenda', item.nomor_agenda],
                        ['Kategori', item.kategori_arsip],
                        ['Akses', item.tingkat_akses],
                        ['Status', item.status_arsip],
                        ['Tanggal Surat', item.tanggal_surat],
                        ['Unit Pengolah', item.unit_pengolah],
                        ['Penyimpan Arsip', item.penyimpan_arsip],
                        ['Media Arsip', item.media_arsip],
                        ['Jumlah Berkas', item.jumlah_berkas],
                    ]" :key="row[0]" class="rounded-xl border border-slate-100 p-4">
                        <div class="text-xs font-semibold uppercase text-[#64748B]">{{ row[0] }}</div>
                        <div class="mt-1 font-semibold text-[#1E293B]">{{ row[1] ?? '-' }}</div>
                    </div>
                </div>

                <div class="mt-5 rounded-xl border border-slate-100 p-4">
                    <div class="text-xs font-semibold uppercase text-[#64748B]">Lokasi Fisik</div>
                    <div class="mt-3 grid gap-3 md:grid-cols-3">
                        <div v-for="row in [
                            ['Gedung', item.gedung],
                            ['Ruangan', item.ruangan],
                            ['Lemari', item.lemari],
                            ['Rak', item.rak],
                            ['Box', item.box],
                            ['Folder', item.folder],
                        ]" :key="row[0]" class="rounded-xl bg-slate-50 px-3 py-2">
                            <div class="text-xs font-semibold uppercase text-[#64748B]">{{ row[0] }}</div>
                            <div class="mt-1 text-sm font-semibold text-[#1E293B]">{{ row[1] ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="mt-3 rounded-xl bg-emerald-50 px-3 py-2 text-sm font-semibold text-[#0B6E4F]">
                        {{ item.lokasi_fisik ?? '-' }}
                    </div>
                </div>

                <div class="mt-5 rounded-xl border border-slate-100 p-4">
                    <div class="text-xs font-semibold uppercase text-[#64748B]">File Vital</div>
                    <div class="mt-3 space-y-2">
                        <div v-for="file in item.files" :key="file.id" class="flex items-center justify-between rounded-xl bg-slate-50 px-3 py-2">
                            <span class="text-sm font-semibold text-[#1E293B]">{{ file.original_name }}</span>
                            <a v-if="canDownload" :href="route('arsip-vital.files.download', file.id)" class="inline-flex items-center gap-2 text-sm font-semibold text-[#0B6E4F]"><Download class="h-4 w-4" /> Download</a>
                            <span v-else class="text-xs font-semibold text-red-600">Perlu akses</span>
                        </div>
                    </div>
                </div>
            </div>

            <aside class="space-y-5">
                <div class="rounded-2xl border border-red-100 bg-white p-5 shadow-sm">
                    <div class="flex items-center gap-2 text-red-700"><LockKeyhole class="h-5 w-5" /><span class="font-semibold">Access Control</span></div>
                    <p class="mt-2 text-sm font-semibold" :class="hasFullAccess || hasTemporaryAccess ? 'text-[#0B6E4F]' : 'text-[#64748B]'">{{ accessControlLabel() }}</p>
                    <p v-if="hasFullAccess" class="mt-1 text-xs leading-5 text-[#64748B]">Role ini memiliki akses baca dan download Arsip Vital tanpa permintaan akses sementara.</p>
                    <form v-if="$page.props.auth.permissions.includes('arsipvital.request')" class="mt-4 space-y-3" @submit.prevent="requestAccess">
                        <textarea v-model="accessForm.alasan" rows="3" placeholder="Alasan akses" class="w-full rounded-xl border-slate-200 text-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"></textarea>
                        <button class="w-full rounded-xl bg-[#0B6E4F] px-4 py-2 text-sm font-semibold text-white">Ajukan Akses</button>
                    </form>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="font-semibold text-[#1E293B]">Recovery Workflow</div>
                    <form v-if="can.recover" class="mt-4 space-y-3" @submit.prevent="requestRecovery">
                        <textarea v-model="recoveryForm.alasan" rows="3" placeholder="Alasan recovery" class="w-full rounded-xl border-slate-200 text-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"></textarea>
                        <button class="w-full rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700">Request Recovery</button>
                    </form>
                    <p v-else class="mt-3 text-sm text-[#64748B]">Recovery hanya tersedia untuk role yang memiliki kewenangan recovery.</p>
                </div>
            </aside>
        </section>
    </AuthenticatedLayout>
</template>
