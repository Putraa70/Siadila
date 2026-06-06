<script setup>
import ArsipForm from "@/Components/Enterprise/ArsipForm.vue";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head } from "@inertiajs/vue3";

defineProps({ units: Array, klasifikasis: Array, options: Object });
</script>

<template>
    <Head title="Tambah Arsip Vital" />
    <AuthenticatedLayout>
        <template #breadcrumb>Arsip Vital / Tambah</template>
        <template #header>
            <h1 class="text-2xl font-semibold text-[#1E293B]">
                Tambah Arsip Vital
            </h1>
            <p class="mt-1 text-sm text-[#64748B]">
                Registrasi dokumen vital dengan akses terbatas dan audit ketat.
            </p>
        </template>
        <ArsipForm
            :units="units"
            :klasifikasis="klasifikasis"
            :options="options"
            route-base="arsip-vital"
            default-type="VITAL"
            submit-label="Buat Arsip Vital"
        />
    </AuthenticatedLayout>
</template>
