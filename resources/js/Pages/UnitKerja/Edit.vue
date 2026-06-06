<script setup>
import UnitForm from '@/Components/Enterprise/UnitForm.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({ item: Object, parents: Array, statuses: Array, types: Array });
const form = useForm({
    parent_id: props.item.parent_id,
    kode: props.item.kode,
    nama: props.item.nama,
    tipe: props.item.tipe,
    alamat: props.item.alamat,
    status: props.item.status,
});
const submit = () => form.patch(route('units.update', props.item.id));
</script>

<template>
    <Head :title="`Edit ${item.nama}`" />
    <AuthenticatedLayout>
        <template #breadcrumb>Master Data / Unit Kerja / Edit</template>
        <template #header><h1 class="text-2xl font-semibold text-[#1E293B]">Edit Unit Kerja</h1></template>
        <form @submit.prevent="submit">
            <UnitForm :form="form" :parents="parents" :statuses="statuses" :types="types" submit-label="Simpan Perubahan" />
        </form>
    </AuthenticatedLayout>
</template>
