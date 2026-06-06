<script setup>
import UnitForm from '@/Components/Enterprise/UnitForm.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

defineProps({ parents: Array, statuses: Array, types: Array });
const form = useForm({ parent_id: null, kode: '', nama: '', tipe: 'unit', alamat: '', status: 'active' });
const submit = () => form.post(route('units.store'));
</script>

<template>
    <Head title="Tambah Unit Kerja" />
    <AuthenticatedLayout>
        <template #breadcrumb>Master Data / Unit Kerja / Tambah</template>
        <template #header><h1 class="text-2xl font-semibold text-[#1E293B]">Tambah Unit Kerja</h1></template>
        <form @submit.prevent="submit">
            <UnitForm :form="form" :parents="parents" :statuses="statuses" :types="types" submit-label="Buat Unit" />
        </form>
    </AuthenticatedLayout>
</template>
