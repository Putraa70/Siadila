<script setup>
import ArsipForm from '@/Components/Enterprise/ArsipForm.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps({ units: Array, klasifikasis: Array, options: Object });
</script>

<template>
    <Head title="Tambah Arsip Dinamis" />
    <AuthenticatedLayout>
        <template #breadcrumb>Arsip Dinamis / Tambah</template>
        <template #header>
            <h1 class="text-2xl font-semibold text-[#1E293B]">Tambah Arsip Dinamis</h1>
            <p class="mt-1 text-sm text-[#64748B]">Input metadata inti. Nomor arsip dan retensi dihitung otomatis.</p>
        </template>
        <ArsipForm :units="units" :klasifikasis="klasifikasis" :options="options" submit-label="Buat Arsip" />
    </AuthenticatedLayout>
</template>
