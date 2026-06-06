<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head } from "@inertiajs/vue3";
const props = defineProps({ item: Object });
</script>

<template>
    <Head :title="item.arsip?.judul ?? 'Retensi'" />
    <AuthenticatedLayout>
        <template #breadcrumb>Retensi / Detail</template>
        <template #header>
            <h1 class="text-2xl font-semibold">Detail Retensi</h1>
        </template>

        <section class="mt-6">
            <div class="rounded-2xl border bg-white p-4">
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <div class="font-semibold">
                            Arsip: {{ item.arsip.nomor_arsip }} —
                            {{ item.arsip.judul }}
                        </div>
                        <div class="text-sm text-slate-500">
                            Jadwal:
                            {{
                                item.jadwal_retensi?.nama ??
                                item.jadwalRetensi?.nama
                            }}
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            Tanggal Mulai: {{ item.tanggal_mulai ?? "-" }}
                        </div>
                        <div>
                            Tanggal Aktif Berakhir:
                            {{ item.tanggal_aktif_berakhir ?? "-" }}
                        </div>
                        <div>
                            Tanggal Inaktif Berakhir:
                            {{ item.tanggal_inaktif_berakhir ?? "-" }}
                        </div>
                        <div>Status: {{ item.status }}</div>
                    </div>
                </div>
            </div>
        </section>
    </AuthenticatedLayout>
</template>
