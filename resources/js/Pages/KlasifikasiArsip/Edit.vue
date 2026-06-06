<script setup>
import KlasifikasiArsipForm from '@/Components/Enterprise/KlasifikasiArsipForm.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({ item: Object, parents: Array, jadwalRetensis: Array, statuses: Array });
const form = useForm({
    parent_id: props.item.parent_id,
    jadwal_retensi_id: props.item.jadwal_retensi_id,
    kode: props.item.kode,
    nama: props.item.nama,
    deskripsi: props.item.deskripsi,
    status: props.item.status,
});
const submit = () => form.patch(route('klasifikasi-arsips.update', props.item.id));
</script>

<template>
    <Head :title="`Edit ${item.nama}`" />
    <AuthenticatedLayout>
        <template #breadcrumb>Master Data / Klasifikasi Arsip / Edit</template>
        <template #header><h1 class="text-2xl font-semibold text-[#1E293B]">Edit Klasifikasi Arsip</h1></template>
        <form @submit.prevent="submit">
            <KlasifikasiArsipForm :form="form" :parents="parents" :jadwal-retensis="jadwalRetensis" :statuses="statuses" submit-label="Simpan Perubahan" />
        </form>
    </AuthenticatedLayout>
</template>
