<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { CheckCircle, ShieldCheck, Trash2 } from '@lucide/vue';

defineProps({ item: Object });

const form = useForm({
    nomor_berita_acara: '',
});

const verifyItem = (item) => {
    if (confirm(`Verifikasi pemusnahan arsip ${item.arsip?.nomor_arsip ?? '-'}?`)) {
        form.post(route('pemusnahan.verify', item.id), { preserveScroll: true });
    }
};

const approveItem = (item) => {
    const nomor = prompt('Nomor berita acara (opsional)', item.nomor_berita_acara ?? '');

    if (nomor === null) {
        return;
    }

    form.nomor_berita_acara = nomor;
    form.post(route('pemusnahan.approve', item.id), {
        preserveScroll: true,
        onFinish: () => form.reset('nomor_berita_acara'),
    });
};

const destroyItem = (item) => {
    if (confirm(`Eksekusi pemusnahan arsip ${item.arsip?.nomor_arsip ?? '-'}? Aksi ini mencatat status DIMUSNAHKAN.`)) {
        form.post(route('pemusnahan.destroy-record', item.id), { preserveScroll: true });
    }
};
</script>

<template>
    <Head title="Detail Pemusnahan" />
    <AuthenticatedLayout>
        <template #breadcrumb>Pemusnahan / Detail</template>
        <template #header>
            <div class="flex flex-col justify-between gap-3 md:flex-row md:items-center">
                <h1 class="text-2xl font-semibold text-[#1E293B]">Detail Pemusnahan</h1>
                <div class="flex flex-wrap gap-2">
                    <button v-if="item.can?.verify" type="button" title="Verifikasi usulan pemusnahan" aria-label="Verifikasi usulan pemusnahan" class="inline-flex items-center gap-2 rounded-xl border border-emerald-100 bg-emerald-50 px-3 py-2 text-sm font-semibold text-[#0B6E4F] hover:bg-emerald-100" @click="verifyItem(item)">
                        <ShieldCheck class="h-4 w-4" />
                        Verifikasi
                    </button>
                    <button v-if="item.can?.approve" type="button" title="Setujui pemusnahan dan isi nomor berita acara" aria-label="Setujui pemusnahan dan isi nomor berita acara" class="inline-flex items-center gap-2 rounded-xl border border-blue-100 bg-blue-50 px-3 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-100" @click="approveItem(item)">
                        <CheckCircle class="h-4 w-4" />
                        Setujui
                    </button>
                    <button v-if="item.can?.destroyRecord" type="button" title="Eksekusi pemusnahan arsip" aria-label="Eksekusi pemusnahan arsip" class="inline-flex items-center gap-2 rounded-xl border border-rose-100 bg-rose-50 px-3 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-100" @click="destroyItem(item)">
                        <Trash2 class="h-4 w-4" />
                        Musnahkan
                    </button>
                </div>
            </div>
        </template>

        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <div class="text-xs font-semibold uppercase text-[#64748B]">Arsip</div>
                    <div class="mt-1 font-semibold text-[#1E293B]">{{ item.arsip?.nomor_arsip ?? '-' }}</div>
                    <div class="text-sm text-[#64748B]">{{ item.arsip?.judul ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-xs font-semibold uppercase text-[#64748B]">Status</div>
                    <div class="mt-1 font-semibold text-[#0B6E4F]">{{ item.status }}</div>
                </div>
                <div>
                    <div class="text-xs font-semibold uppercase text-[#64748B]">Requester</div>
                    <div class="mt-1 text-sm text-[#1E293B]">{{ item.requester?.name ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-xs font-semibold uppercase text-[#64748B]">Verifier</div>
                    <div class="mt-1 text-sm text-[#1E293B]">{{ item.verifier?.name ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-xs font-semibold uppercase text-[#64748B]">Approver</div>
                    <div class="mt-1 text-sm text-[#1E293B]">{{ item.approver?.name ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-xs font-semibold uppercase text-[#64748B]">Nomor Berita Acara</div>
                    <div class="mt-1 text-sm text-[#1E293B]">{{ item.nomor_berita_acara ?? '-' }}</div>
                </div>
                <div class="md:col-span-2">
                    <div class="text-xs font-semibold uppercase text-[#64748B]">Alasan</div>
                    <div class="mt-1 text-sm leading-6 text-[#1E293B]">{{ item.alasan ?? '-' }}</div>
                </div>
            </div>
        </section>
    </AuthenticatedLayout>
</template>
