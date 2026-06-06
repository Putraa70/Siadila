<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, router } from "@inertiajs/vue3";
import { reactive } from "vue";

const props = defineProps({
    auditLogs: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
});

const form = reactive({
    search: props.filters.search ?? "",
    module: props.filters.module ?? "",
    action: props.filters.action ?? "",
    from_date: props.filters.from_date ?? "",
    to_date: props.filters.to_date ?? "",
});

const applyFilters = () => {
    router.get(route("audit.index"), form, { preserveState: true, replace: true });
};
</script>

<template>
    <Head title="Audit Center" />

    <AuthenticatedLayout>
        <template #breadcrumb>Audit Center</template>
        <template #header>
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Audit Center</h1>
                <p class="mt-1 text-sm text-slate-500">Pencarian global audit log lintas modul.</p>
            </div>
        </template>

        <section class="mb-5 grid gap-3 rounded-lg border border-slate-200 bg-white p-4 shadow-sm lg:grid-cols-6">
            <input v-model="form.search" type="search" placeholder="Search" class="rounded-lg border-slate-300 text-sm lg:col-span-2" @input="applyFilters" />
            <input v-model="form.module" type="text" placeholder="Module" class="rounded-lg border-slate-300 text-sm" @change="applyFilters" />
            <input v-model="form.action" type="text" placeholder="Action" class="rounded-lg border-slate-300 text-sm" @change="applyFilters" />
            <input v-model="form.from_date" type="date" class="rounded-lg border-slate-300 text-sm" @change="applyFilters" />
            <input v-model="form.to_date" type="date" class="rounded-lg border-slate-300 text-sm" @change="applyFilters" />
        </section>

        <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Waktu</th>
                        <th class="px-4 py-3">User</th>
                        <th class="px-4 py-3">Module</th>
                        <th class="px-4 py-3">Action</th>
                        <th class="px-4 py-3">Description</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr v-for="log in auditLogs.data" :key="log.id">
                        <td class="px-4 py-3 text-slate-500">{{ log.created_at }}</td>
                        <td class="px-4 py-3">{{ log.user?.name ?? "-" }}</td>
                        <td class="px-4 py-3">{{ log.log_name }}</td>
                        <td class="px-4 py-3">{{ log.event ?? "-" }}</td>
                        <td class="px-4 py-3">{{ log.description }}</td>
                    </tr>
                    <tr v-if="auditLogs.data.length === 0">
                        <td colspan="5" class="px-4 py-10 text-center text-slate-500">Belum ada audit log.</td>
                    </tr>
                </tbody>
            </table>
        </section>
    </AuthenticatedLayout>
</template>
