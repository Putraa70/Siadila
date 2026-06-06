<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, router, usePage } from "@inertiajs/vue3";

defineProps({
    monitoring: { type: Object, required: true },
});

const canReprocess = usePage().props.auth.permissions.includes("ocr.reprocess");

const reprocess = (id) => {
    router.post(route("search.ocr.reprocess", id), {}, { preserveScroll: true });
};
</script>

<template>
    <Head title="OCR Monitoring" />

    <AuthenticatedLayout>
        <template #breadcrumb>Search Center / OCR Monitoring</template>
        <template #header>
            <div class="flex flex-col justify-between gap-3 md:flex-row md:items-end">
                <div>
                    <h1 class="text-2xl font-semibold text-[#1E293B]">
                        OCR Monitoring
                    </h1>
                    <p class="mt-1 text-sm text-[#64748B]">
                        Pantau queue OCR untuk file PDF dan image scan.
                    </p>
                </div>
                <Link
                    :href="route('search.analytics')"
                    class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                >
                    Search Analytics
                </Link>
            </div>
        </template>

        <section class="grid gap-4 md:grid-cols-4">
            <article
                v-for="(value, key) in monitoring.counts"
                :key="key"
                class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
            >
                <p class="text-sm capitalize text-[#64748B]">{{ key }}</p>
                <p class="mt-2 text-3xl font-semibold text-[#1E293B]">{{ value }}</p>
            </article>
        </section>

        <section class="mt-6 rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h2 class="text-lg font-semibold text-[#1E293B]">Recent OCR Jobs</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50 text-left text-xs uppercase text-[#64748B]">
                        <tr>
                            <th class="px-5 py-3">Arsip</th>
                            <th class="px-5 py-3">File</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Durasi</th>
                            <th class="px-5 py-3">Error</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="item in monitoring.recent" :key="item.id">
                            <td class="px-5 py-4">
                                <div class="font-semibold text-[#1E293B]">
                                    {{ item.arsip?.nomor_arsip ?? "-" }}
                                </div>
                                <div class="text-xs text-[#64748B]">
                                    {{ item.arsip?.judul ?? "-" }}
                                </div>
                            </td>
                            <td class="px-5 py-4 text-[#64748B]">{{ item.file }}</td>
                            <td class="px-5 py-4 font-semibold text-[#0B6E4F]">
                                {{ item.status }}
                            </td>
                            <td class="px-5 py-4 text-[#64748B]">
                                {{ item.processing_time }} ms
                            </td>
                            <td class="max-w-sm truncate px-5 py-4 text-[#64748B]">
                                {{ item.error_message ?? "-" }}
                            </td>
                            <td class="px-5 py-4 text-right">
                                <button
                                    v-if="canReprocess"
                                    type="button"
                                    class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50"
                                    @click="reprocess(item.id)"
                                >
                                    Reprocess
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div
                    v-if="monitoring.recent.length === 0"
                    class="px-5 py-8 text-center text-sm text-[#64748B]"
                >
                    Belum ada job OCR.
                </div>
            </div>
        </section>
    </AuthenticatedLayout>
</template>
