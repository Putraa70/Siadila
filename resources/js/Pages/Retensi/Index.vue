<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link } from "@inertiajs/vue3";
const props = defineProps({ items: Object, filters: Object });
</script>

<template>
    <Head title="Retensi" />
    <AuthenticatedLayout>
        <template #breadcrumb>Retensi</template>
        <template #header>
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-semibold">Retensi Arsip</h1>
            </div>
        </template>

        <section class="mt-6">
            <div class="rounded-2xl border bg-white p-4">
                <div v-if="items.data.length === 0" class="text-sm text-slate-500">
                    Belum ada data retensi.
                </div>
                <div v-else class="space-y-2">
                    <div
                        v-for="r in items.data"
                        :key="r.id"
                        class="p-3 border rounded"
                    >
                        <div class="flex justify-between">
                            <div>
                                <div class="font-semibold">
                                    {{ r.arsip.nomor_arsip ?? "—" }} —
                                    {{ r.arsip.judul ?? "" }}
                                </div>
                                <div class="text-sm text-slate-500">
                                    Status: {{ r.status }}
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <Link
                                    :href="route('retensi.show', r.id)"
                                    class="text-sm text-blue-600"
                                    >Detail</Link
                                >
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </AuthenticatedLayout>
</template>
