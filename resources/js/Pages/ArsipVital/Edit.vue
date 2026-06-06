<script setup>
import ArsipForm from "@/Components/Enterprise/ArsipForm.vue";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head } from "@inertiajs/vue3";

defineProps({ item: Object, units: Array, klasifikasis: Array, options: Object });
</script>

<template>
    <Head title="Edit Arsip Vital" />
    <AuthenticatedLayout>
        <template #breadcrumb>Arsip Vital / Edit</template>
        <template #header>
            <h1 class="text-2xl font-semibold text-[#1E293B]">
                Edit Arsip Vital
            </h1>
            <p class="mt-1 text-sm text-[#64748B]">
                Perbarui metadata dokumen vital. Penghapusan permanen tidak tersedia.
            </p>
        </template>
        <ArsipForm
            :item="item"
            :units="units"
            :klasifikasis="klasifikasis"
            :options="options"
            route-base="arsip-vital"
            default-type="VITAL"
            submit-label="Update Arsip Vital"
        />
    </AuthenticatedLayout>
</template>
