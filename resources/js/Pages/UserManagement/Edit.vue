<script setup>
import UserForm from '@/Components/Enterprise/UserForm.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    managedUser: {
        type: Object,
        required: true,
    },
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
    unit_id: props.managedUser.unit_id,
    name: props.managedUser.name,
    email: props.managedUser.email,
    password: '',
    password_confirmation: '',
    status: props.managedUser.status,
    role: props.managedUser.role ?? '',
});

const submit = () => {
    form.patch(route('users.update', props.managedUser.id));
};
</script>

<template>
    <Head :title="`Edit ${managedUser.name}`" />

    <AuthenticatedLayout>
        <template #breadcrumb>User Management / Edit User</template>

        <template #header>
            <div>
                <h1 class="text-2xl font-semibold tracking-normal text-[#1E293B]">
                    Edit User
                </h1>
                <p class="mt-1 text-sm text-[#64748B]">
                    Perbarui profil, status akun, dan role pengguna.
                </p>
            </div>
        </template>

        <form @submit.prevent="submit">
            <UserForm
                :form="form"
                :roles="roles"
                :units="units"
                :statuses="statuses"
                submit-label="Simpan Perubahan"
                :password-required="false"
            />
        </form>
    </AuthenticatedLayout>
</template>
