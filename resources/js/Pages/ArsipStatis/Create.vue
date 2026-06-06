<script setup>
import ArsipForm from "@/Components/Enterprise/ArsipForm.vue";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head } from "@inertiajs/vue3";

defineProps({ units: Array, klasifikasis: Array, options: Object });
</script>

<template>
    <Head title="Tambah Arsip Statis" />
    <AuthenticatedLayout>
        <template #breadcrumb>Arsip Statis / Tambah</template>
        <template #header>
            <h1 class="text-2xl font-semibold text-[#1E293B]">
                Tambah Arsip Statis
            </h1>
            <p class="mt-1 text-sm text-[#64748B]">
                Input metadata arsip permanen untuk repository statis.
            </p>
        </template>
        <ArsipForm
            :units="units"
            :klasifikasis="klasifikasis"
            :options="options"
            route-base="arsip-statis"
            default-type="STATIS"
            submit-label="Buat Arsip Statis"
        />
    </AuthenticatedLayout>
</template>
