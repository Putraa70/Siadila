<script setup>
import KlasifikasiArsipForm from '@/Components/Enterprise/KlasifikasiArsipForm.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

defineProps({ parents: Array, jadwalRetensis: Array, statuses: Array });
const form = useForm({ parent_id: null, jadwal_retensi_id: null, kode: '', nama: '', deskripsi: '', status: 'active' });
const submit = () => form.post(route('klasifikasi-arsips.store'));
</script>

<template>
    <Head title="Tambah Klasifikasi Arsip" />
    <AuthenticatedLayout>
        <template #breadcrumb>Master Data / Klasifikasi Arsip / Tambah</template>
        <template #header><h1 class="text-2xl font-semibold text-[#1E293B]">Tambah Klasifikasi Arsip</h1></template>
        <form @submit.prevent="submit">
            <KlasifikasiArsipForm :form="form" :parents="parents" :jadwal-retensis="jadwalRetensis" :statuses="statuses" submit-label="Buat Klasifikasi" />
        </form>
    </AuthenticatedLayout>
</template>
