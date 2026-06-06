<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import { ArrowRight, FileText, Save } from "@lucide/vue";
import { ref } from "vue";

const props = defineProps({
    item: {
        type: Object,
        required: true,
    },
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
    arsip_id: props.item.arsip_id,
    to_user_id: props.item.to_user_id,
    to_unit_id: props.item.to_unit_id,
    prioritas: props.item.prioritas,
    instruksi: props.item.instruksi,
    catatan: props.item.catatan,
    due_at: props.item.due_at,
});

const submit = () => {
    form.put(route("disposisi.update", props.item.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head title="Edit Disposisi" />

    <AuthenticatedLayout>
        <template #breadcrumb>Disposisi / Edit</template>
        <template #header>
            <div
                class="flex flex-col justify-between gap-4 md:flex-row md:items-end"
            >
                <div>
                    <h1
                        class="text-2xl font-semibold tracking-normal text-[#1E293B]"
                    >
                        Edit Disposisi
                    </h1>
                    <p class="mt-1 text-sm text-[#64748B]">
                        Perbarui informasi disposisi sebelum tindakan
                        berikutnya.
                    </p>
                </div>
                <Link
                    :href="route('disposisi.show', props.item.id)"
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
                            <FileText class="h-4 w-4" /> Pembaruan Disposisi
                        </div>
                        <p class="mt-4 text-sm text-[#475569]">
                            Gunakan halaman ini untuk memperbarui detail
                            disposisi sebelum perubahan status berikutnya.
                        </p>
                    </div>

                    <button
                        type="button"
                        @click="submit"
                        title="Simpan perubahan disposisi"
                        aria-label="Simpan perubahan disposisi"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#0B6E4F] px-4 py-3 text-sm font-semibold text-white shadow-sm hover:bg-[#095A41]"
                    >
                        <Save class="h-4 w-4" /> Simpan Perubahan
                    </button>
                </aside>
            </div>
        </section>
    </AuthenticatedLayout>
</template>
