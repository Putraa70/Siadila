<script setup>
import ArsipForm from '@/Components/Enterprise/ArsipForm.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

defineProps({ item: Object, units: Array, klasifikasis: Array, options: Object });
</script>

<template>
    <Head title="Edit Arsip Dinamis" />
    <AuthenticatedLayout>
        <template #breadcrumb>Arsip Dinamis / Edit</template>
        <template #header>
            <h1 class="text-2xl font-semibold text-[#1E293B]">Edit Arsip Dinamis</h1>
            <p class="mt-1 text-sm text-[#64748B]">Perbarui metadata dan retensi otomatis mengikuti klasifikasi.</p>
        </template>
        <ArsipForm :item="item" :units="units" :klasifikasis="klasifikasis" :options="options" submit-label="Update Arsip" />
    </AuthenticatedLayout>
</template>
