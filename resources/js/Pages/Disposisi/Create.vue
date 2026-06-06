<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import {
    ArrowRight,
    CheckCircle2,
    FileText,
    Send,
    SquarePlus,
} from "@lucide/vue";
import { ref } from "vue";

const props = defineProps({
    arsips: {
        type: Array,
        default: () => [],
    },
    users: {
        type: Array,
        default: () => [],
    },
    units: {
        type: Array,
        default: () => [],
    },
    priorities: {
        type: Array,
        default: () => [],
    },
});

const form = useForm({
    arsip_id: null,
    to_user_id: null,
    to_unit_id: null,
    prioritas: "NORMAL",
    instruksi: "",
    catatan: "",
    due_at: "",
});

const submit = () => {
    form.post(route("disposisi.store"), { preserveScroll: true });
};
</script>

<template>
    <Head title="Buat Disposisi" />

    <AuthenticatedLayout>
        <template #breadcrumb>Disposisi / Buat</template>
        <template #header>
            <div
                class="flex flex-col justify-between gap-4 md:flex-row md:items-end"
            >
                <div>
                    <h1
                        class="text-2xl font-semibold tracking-normal text-[#1E293B]"
                    >
                        Buat Disposisi
                    </h1>
                    <p class="mt-1 text-sm text-[#64748B]">
                        Tambahkan alur disposisi baru untuk arsip.
                    </p>
                </div>
                <Link
                    :href="route('disposisi.index')"
                    class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50"
                >
                    <ArrowRight class="h-4 w-4" /> Kembali
                </Link>
            </div>
        </template>

        <section
            class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
        >
            <div class="grid gap-6 lg:grid-cols-[1fr_320px]">
                <div class="space-y-5">
                    <div>
                        <label
                            class="mb-2 block text-sm font-semibold text-[#334155]"
                            >Arsip</label
                        >
                        <select
                            v-model="form.arsip_id"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm"
                        >
                            <option value="">Pilih arsip</option>
                            <option
                                v-for="item in arsips"
                                :key="item.value"
                                :value="item.value"
                            >
                                {{ item.label }}
                            </option>
                        </select>
                        <p
                            class="mt-2 text-sm text-red-600"
                            v-if="form.errors.arsip_id"
                        >
                            {{ form.errors.arsip_id }}
                        </p>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label
                                class="mb-2 block text-sm font-semibold text-[#334155]"
                                >Tujuan User</label
                            >
                            <select
                                v-model="form.to_user_id"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm"
                            >
                                <option value="">Pilih penerima</option>
                                <option
                                    v-for="user in users"
                                    :key="user.value"
                                    :value="user.value"
                                >
                                    {{ user.label }}
                                </option>
                            </select>
                            <p
                                class="mt-2 text-sm text-red-600"
                                v-if="form.errors.to_user_id"
                            >
                                {{ form.errors.to_user_id }}
                            </p>
                        </div>
                        <div>
                            <label
                                class="mb-2 block text-sm font-semibold text-[#334155]"
                                >Unit Tujuan</label
                            >
                            <select
                                v-model="form.to_unit_id"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm"
                            >
                                <option value="">Pilih unit</option>
                                <option
                                    v-for="unit in units"
                                    :key="unit.value"
                                    :value="unit.value"
                                >
                                    {{ unit.label }}
                                </option>
                            </select>
                            <p
                                class="mt-2 text-sm text-red-600"
                                v-if="form.errors.to_unit_id"
                            >
                                {{ form.errors.to_unit_id }}
                            </p>
                        </div>
                    </div>

                    <div>
                        <label
                            class="mb-2 block text-sm font-semibold text-[#334155]"
                            >Prioritas</label
                        >
                        <select
                            v-model="form.prioritas"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm"
                        >
                            <option
                                v-for="priority in priorities"
                                :key="priority.value"
                                :value="priority.value"
                            >
                                {{ priority.label }}
                            </option>
                        </select>
                        <p
                            class="mt-2 text-sm text-red-600"
                            v-if="form.errors.prioritas"
                        >
                            {{ form.errors.prioritas }}
                        </p>
                    </div>

                    <div>
                        <label
                            class="mb-2 block text-sm font-semibold text-[#334155]"
                            >Instruksi</label
                        >
                        <textarea
                            v-model="form.instruksi"
                            rows="4"
                            placeholder="Contoh: Mohon ditindaklanjuti dan dilaporkan hasilnya."
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm"
                        ></textarea>
                        <p
                            class="mt-2 text-sm text-red-600"
                            v-if="form.errors.instruksi"
                        >
                            {{ form.errors.instruksi }}
                        </p>
                    </div>

                    <div>
                        <label
                            class="mb-2 block text-sm font-semibold text-[#334155]"
                            >Catatan</label
                        >
                        <textarea
                            v-model="form.catatan"
                            rows="3"
                            placeholder="Catatan tambahan untuk penerima disposisi"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm"
                        ></textarea>
                        <p
                            class="mt-2 text-sm text-red-600"
                            v-if="form.errors.catatan"
                        >
                            {{ form.errors.catatan }}
                        </p>
                    </div>
                </div>

                <aside
                    class="space-y-5 rounded-2xl border border-slate-100 bg-slate-50 p-5"
                >
                    <div class="rounded-2xl bg-white p-5 shadow-sm">
                        <div
                            class="flex items-center gap-3 text-sm font-semibold text-[#0B6E4F]"
                        >
                            <CheckCircle2 class="h-4 w-4" /> Alur Disposisi
                        </div>
                        <ol class="mt-4 space-y-3 text-sm text-[#475569]">
                            <li>1. Admin Unit membuat disposisi.</li>
                            <li>2. Pimpinan menerima dan memproses.</li>
                            <li>3. Unit tujuan menindaklanjuti.</li>
                            <li>4. Disposisi selesai dan tercatat.</li>
                        </ol>
                    </div>

                    <div class="rounded-2xl bg-white p-5 shadow-sm">
                        <div
                            class="flex items-center gap-3 text-sm font-semibold text-[#0B6E4F]"
                        >
                            <FileText class="h-4 w-4" /> Detail SLA
                        </div>
                        <div class="mt-4 space-y-2 text-sm text-[#475569]">
                            <p>
                                Pastikan due date diisi untuk memantau
                                keterlambatan.
                            </p>
                            <p>
                                Jika terlewat, status akan menjadi
                                <strong>OVERDUE</strong>.
                            </p>
                        </div>
                    </div>

                    <button
                        type="button"
                        @click="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#0B6E4F] px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-[#095A41]"
                    >
                        <Send class="h-4 w-4" /> Kirim Disposisi
                    </button>
                </aside>
            </div>
        </section>
    </AuthenticatedLayout>
</template>
