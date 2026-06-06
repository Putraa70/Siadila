<script setup>
import JadwalRetensiForm from '@/Components/Enterprise/JadwalRetensiForm.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({ item: Object, statuses: Array, nasibAkhirOptions: Array });
const form = useForm({
    kode: props.item.kode,
    nama: props.item.nama,
    retensi_aktif_tahun: props.item.retensi_aktif_tahun,
    retensi_inaktif_tahun: props.item.retensi_inaktif_tahun,
    nasib_akhir: props.item.nasib_akhir,
    dasar_hukum: props.item.dasar_hukum,
    keterangan: props.item.keterangan,
    status: props.item.status,
});
const submit = () => form.patch(route('jadwal-retensis.update', props.item.id));
</script>

<template>
    <Head :title="`Edit ${item.nama}`" />
    <AuthenticatedLayout>
        <template #breadcrumb>Master Data / JRA / Edit</template>
        <template #header><h1 class="text-2xl font-semibold text-[#1E293B]">Edit Jadwal Retensi Arsip</h1></template>
        <form @submit.prevent="submit">
            <JadwalRetensiForm :form="form" :statuses="statuses" :nasib-akhir-options="nasibAkhirOptions" submit-label="Simpan Perubahan" />
        </form>
    </AuthenticatedLayout>
</template>
