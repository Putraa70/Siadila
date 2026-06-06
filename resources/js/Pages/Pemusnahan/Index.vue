<script setup>
import Pagination from '@/Components/Enterprise/Pagination.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { CheckCircle, Eye, ShieldCheck, Trash2 } from '@lucide/vue';

defineProps({ items: Object, filters: Object, can: Object });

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
    <Head title="Pemusnahan" />
    <AuthenticatedLayout>
        <template #breadcrumb>Pemusnahan</template>
        <template #header>
            <h1 class="text-2xl font-semibold text-[#1E293B]">Pemusnahan Arsip</h1>
        </template>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="divide-y divide-slate-100">
                <div v-for="item in items.data" :key="item.id" class="flex flex-col justify-between gap-4 p-5 lg:flex-row lg:items-center">
                    <div>
                        <div class="font-semibold text-[#1E293B]">{{ item.arsip?.nomor_arsip ?? '-' }}</div>
                        <div class="text-sm text-[#64748B]">{{ item.arsip?.judul ?? '-' }}</div>
                        <div class="mt-1 text-xs text-[#64748B]">Requester: {{ item.requester?.name ?? '-' }}</div>
                    </div>
                    <div class="flex flex-wrap items-center justify-end gap-2">
                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-[#0B6E4F]">{{ item.status }}</span>
                        <Link :href="route('pemusnahan.show', item.id)" title="Lihat detail pemusnahan" aria-label="Lihat detail pemusnahan" class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                            <Eye class="h-4 w-4" />
                            Detail
                        </Link>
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
                <div v-if="items.data.length === 0" class="p-10 text-center text-sm text-[#64748B]">Belum ada pemusnahan.</div>
            </div>
            <div class="border-t border-slate-100 px-5 py-4">
                <Pagination :links="items.links" />
            </div>
        </section>
    </AuthenticatedLayout>
</template>
