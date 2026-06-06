<script setup>
import JadwalRetensiForm from '@/Components/Enterprise/JadwalRetensiForm.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

defineProps({ statuses: Array, nasibAkhirOptions: Array });
const form = useForm({ kode: '', nama: '', retensi_aktif_tahun: 0, retensi_inaktif_tahun: 0, nasib_akhir: 'PERMANEN', dasar_hukum: '', keterangan: '', status: 'active' });
const submit = () => form.post(route('jadwal-retensis.store'));
</script>

<template>
    <Head title="Tambah JRA" />
    <AuthenticatedLayout>
        <template #breadcrumb>Master Data / JRA / Tambah</template>
        <template #header><h1 class="text-2xl font-semibold text-[#1E293B]">Tambah Jadwal Retensi Arsip</h1></template>
        <form @submit.prevent="submit">
            <JadwalRetensiForm :form="form" :statuses="statuses" :nasib-akhir-options="nasibAkhirOptions" submit-label="Buat JRA" />
        </form>
    </AuthenticatedLayout>
</template>
