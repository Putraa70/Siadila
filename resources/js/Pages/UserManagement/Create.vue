<script setup>
import UserForm from '@/Components/Enterprise/UserForm.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

defineProps({
    roles: {
        type: Array,
        required: true,
    },
    units: {
        type: Array,
        required: true,
    },
    statuses: {
        type: Array,
        required: true,
    },
});

const form = useForm({
    unit_id: null,
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
    status: 'active',
    role: '',
});

const submit = () => {
    form.post(route('users.store'));
};
</script>

<template>
    <Head title="Tambah User" />

    <AuthenticatedLayout>
        <template #breadcrumb>User Management / Tambah User</template>

        <template #header>
            <div>
                <h1 class="text-2xl font-semibold tracking-normal text-[#1E293B]">
                    Tambah User
                </h1>
                <p class="mt-1 text-sm text-[#64748B]">
                    Buat akun baru dan tetapkan role akses SIADILA.
                </p>
            </div>
        </template>

        <form @submit.prevent="submit">
            <UserForm
                :form="form"
                :roles="roles"
                :units="units"
                :statuses="statuses"
                submit-label="Buat User"
            />
        </form>
    </AuthenticatedLayout>
</template>
