<script setup>
import Pagination from '@/Components/Enterprise/Pagination.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { Edit3, KeyRound, Plus, Search, Trash2 } from '@lucide/vue';
import { reactive, watch } from 'vue';

const props = defineProps({
    users: {
        type: Object,
        required: true,
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
    roles: {
        type: Array,
        default: () => [],
    },
    can: {
        type: Object,
        required: true,
    },
});

const filter = reactive({
    search: props.filters.search ?? '',
    status: props.filters.status ?? '',
    role: props.filters.role ?? '',
});

let debounce;

watch(filter, () => {
    clearTimeout(debounce);
    debounce = setTimeout(() => {
        router.get(route('users.index'), filter, {
            preserveState: true,
            replace: true,
        });
    }, 350);
});

const destroyForm = useForm({});
const resetForm = useForm({});

const deleteUser = (user) => {
    if (confirm(`Nonaktifkan user ${user.name}?`)) {
        destroyForm.delete(route('users.destroy', user.id), {
            preserveScroll: true,
        });
    }
};

const resetPassword = (user) => {
    if (confirm(`Reset password untuk ${user.name}?`)) {
        resetForm.post(route('users.reset-password', user.id), {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <Head title="User Management" />

    <AuthenticatedLayout>
        <template #breadcrumb>User Management</template>

        <template #header>
            <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
                <div>
                    <h1 class="text-2xl font-semibold tracking-normal text-[#1E293B]">
                        User Management
                    </h1>
                    <p class="mt-1 text-sm text-[#64748B]">
                        Kelola akun, status, dan role pengguna SIADILA.
                    </p>
                </div>

                <Link
                    v-if="can.create"
                    :href="route('users.create')"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0B6E4F] px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[#095A41]"
                >
                    <Plus class="h-4 w-4" />
                    Tambah User
                </Link>
            </div>
        </template>

        <section class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="grid gap-3 md:grid-cols-[1fr_180px_220px]">
                <div class="relative">
                    <Search class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
                    <input
                        v-model="filter.search"
                        type="search"
                        placeholder="Cari nama atau email"
                        class="w-full rounded-xl border-slate-200 py-2 pl-10 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"
                    />
                </div>

                <select
                    v-model="filter.status"
                    class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"
                >
                    <option value="">Semua status</option>
                    <option value="active">Aktif</option>
                    <option value="inactive">Nonaktif</option>
                </select>

                <select
                    v-model="filter.role"
                    class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"
                >
                    <option value="">Semua role</option>
                    <option v-for="role in roles" :key="role.value" :value="role.value">
                        {{ role.label }}
                    </option>
                </select>
            </div>
        </section>

        <section class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]">User</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]">Unit</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]">Role</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]">Status</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold uppercase text-[#64748B]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        <tr v-for="user in users.data" :key="user.id" class="hover:bg-slate-50">
                            <td class="px-5 py-4">
                                <div class="font-semibold text-[#1E293B]">{{ user.name }}</div>
                                <div class="text-sm text-[#64748B]">{{ user.email }}</div>
                            </td>
                            <td class="px-5 py-4 text-sm text-[#64748B]">
                                {{ user.unit?.nama ?? '-' }}
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap gap-2">
                                    <span
                                        v-for="role in user.roles"
                                        :key="role.id"
                                        class="rounded-xl bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-[#0B6E4F]"
                                    >
                                        {{ role.name }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                <span
                                    class="rounded-xl px-2.5 py-1 text-xs font-semibold"
                                    :class="user.status === 'active'
                                        ? 'bg-green-50 text-green-700'
                                        : 'bg-slate-100 text-slate-600'"
                                >
                                    {{ user.status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex justify-end gap-2">
                                    <Link
                                        v-if="can.update"
                                        :href="route('users.edit', user.id)"
                                        class="rounded-xl border border-slate-200 p-2 text-slate-600 hover:bg-slate-50"
                                        title="Edit"
                                    >
                                        <Edit3 class="h-4 w-4" />
                                    </Link>
                                    <button
                                        v-if="can.resetPassword"
                                        type="button"
                                        class="rounded-xl border border-slate-200 p-2 text-slate-600 hover:bg-slate-50"
                                        title="Reset password"
                                        @click="resetPassword(user)"
                                    >
                                        <KeyRound class="h-4 w-4" />
                                    </button>
                                    <button
                                        v-if="can.delete"
                                        type="button"
                                        class="rounded-xl border border-red-100 p-2 text-red-600 hover:bg-red-50"
                                        title="Delete"
                                        @click="deleteUser(user)"
                                    >
                                        <Trash2 class="h-4 w-4" />
                                    </button>
                                </div>
                            </td>
                        </tr>

                        <tr v-if="users.data.length === 0">
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-[#64748B]">
                                Tidak ada user yang sesuai filter.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="flex items-center justify-between gap-4 border-t border-slate-100 px-5 py-4">
                <p class="text-sm text-[#64748B]">
                    Menampilkan {{ users.from ?? 0 }}-{{ users.to ?? 0 }} dari {{ users.total }} user
                </p>
                <Pagination :links="users.links" />
            </div>
        </section>
    </AuthenticatedLayout>
</template>
