<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import {
    ArrowRight,
    CheckCircle2,
    Clock2,
    Flag,
    Send,
    ShieldAlert,
    Sparkles,
    TimerReset,
    XCircle,
} from "@lucide/vue";
import { ref } from "vue";

const props = defineProps({
    item: {
        type: Object,
        required: true,
    },
    timeline: {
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
    can: {
        type: Object,
        required: true,
    },
});

const approveForm = useForm({ catatan: "" });
const rejectForm = useForm({ catatan: "" });
const completeForm = useForm({ catatan: "" });
const forwardForm = useForm({
    to_user_id: null,
    to_unit_id: null,
    catatan: "",
});

const submitApprove = () => {
    approveForm.post(route("disposisi.approve", props.item.id), {
        preserveScroll: true,
    });
};

const submitReject = () => {
    rejectForm.post(route("disposisi.reject", props.item.id), {
        preserveScroll: true,
    });
};

const submitComplete = () => {
    completeForm.post(route("disposisi.complete", props.item.id), {
        preserveScroll: true,
    });
};

const submitForward = () => {
    forwardForm.post(route("disposisi.forward", props.item.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head :title="`Disposisi #${item.id}`" />

    <AuthenticatedLayout>
        <template #breadcrumb>Disposisi / Detail</template>
        <template #header>
            <div
                class="flex flex-col justify-between gap-4 md:flex-row md:items-end"
            >
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-2xl font-semibold text-[#1E293B]">
                            Disposisi #{{ item.id }}
                        </h1>
                        <span
                            class="rounded-xl bg-emerald-50 px-3 py-1 text-xs font-semibold text-[#0B6E4F]"
                            >{{ item.status }}</span
                        >
                    </div>
                    <p class="mt-1 text-sm text-[#64748B]">
                        Arsip: {{ item.arsip?.nomor_arsip }} -
                        {{ item.arsip?.judul }}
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

        <section class="grid gap-5 xl:grid-cols-[1fr_320px]">
            <div
                class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
            >
                <div class="p-5 space-y-6">
                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="rounded-xl border border-slate-100 p-4">
                            <div
                                class="text-xs font-semibold uppercase text-[#64748B]"
                            >
                                Dari
                            </div>
                            <div
                                class="mt-1 text-sm font-semibold text-[#1E293B]"
                            >
                                {{ item.from_user?.name ?? "-" }}
                            </div>
                            <div class="text-sm text-[#64748B]">
                                {{ item.from_unit?.nama ?? "-" }}
                            </div>
                        </div>
                        <div class="rounded-xl border border-slate-100 p-4">
                            <div
                                class="text-xs font-semibold uppercase text-[#64748B]"
                            >
                                Ke
                            </div>
                            <div
                                class="mt-1 text-sm font-semibold text-[#1E293B]"
                            >
                                {{ item.to_user?.name ?? "-" }}
                            </div>
                            <div class="text-sm text-[#64748B]">
                                {{ item.to_unit?.nama ?? "-" }}
                            </div>
                        </div>
                    </div>

                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="rounded-xl border border-slate-100 p-4">
                            <div
                                class="text-xs font-semibold uppercase text-[#64748B]"
                            >
                                Prioritas
                            </div>
                            <div
                                class="mt-1 text-sm font-semibold text-[#1E293B]"
                            >
                                {{ item.prioritas }}
                            </div>
                        </div>
                        <div class="rounded-xl border border-slate-100 p-4">
                            <div
                                class="text-xs font-semibold uppercase text-[#64748B]"
                            >
                                Due Date
                            </div>
                            <div
                                class="mt-1 text-sm font-semibold text-[#1E293B]"
                            >
                                {{ item.due_at ?? "-" }}
                            </div>
                        </div>
                    </div>

                    <div class="rounded-xl border border-slate-100 p-4">
                        <div
                            class="text-xs font-semibold uppercase text-[#64748B]"
                        >
                            Instruksi
                        </div>
                        <div class="mt-1 text-sm text-[#1E293B]">
                            {{
                                item.instruksi ??
                                "Tidak ada instruksi tambahan."
                            }}
                        </div>
                    </div>

                    <div class="rounded-xl border border-slate-100 p-4">
                        <div
                            class="text-xs font-semibold uppercase text-[#64748B]"
                        >
                            Catatan
                        </div>
                        <div class="mt-1 text-sm text-[#1E293B]">
                            {{ item.catatan ?? "Belum ada catatan." }}
                        </div>
                    </div>

                    <div class="rounded-xl border border-slate-100 p-4">
                        <h2
                            class="text-sm font-semibold uppercase text-[#64748B]"
                        >
                            Timeline Disposisi
                        </h2>
                        <div class="mt-4 space-y-4">
                            <div
                                v-for="entry in timeline"
                                :key="entry.id"
                                class="rounded-2xl bg-slate-50 p-4"
                            >
                                <div
                                    class="flex items-center justify-between gap-3 text-sm font-semibold text-[#1E293B]"
                                >
                                    <span>{{ entry.created_at }}</span>
                                    <span
                                        class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-[#334155]"
                                        >{{
                                            entry.from_status
                                                ? `${entry.from_status} → ${entry.to_status}`
                                                : entry.to_status
                                        }}</span
                                    >
                                </div>
                                <p class="mt-2 text-sm text-[#475569]">
                                    {{ entry.catatan }}
                                </p>
                                <p
                                    v-if="entry.actor"
                                    class="mt-2 text-xs uppercase tracking-wide text-slate-400"
                                >
                                    {{ entry.actor }}
                                </p>
                            </div>
                            <div
                                v-if="timeline.length === 0"
                                class="rounded-2xl bg-slate-50 p-6 text-center text-sm text-[#64748B]"
                            >
                                Belum ada aktivitas disposisi.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <aside class="space-y-5">
                <div
                    class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
                >
                    <h2 class="text-sm font-semibold uppercase text-[#64748B]">
                        Aksi
                    </h2>
                    <div class="mt-4 space-y-4">
                        <div
                            v-if="can.approve"
                            class="space-y-3 rounded-2xl border border-slate-100 p-4"
                        >
                            <div
                                class="flex items-center gap-2 text-sm font-semibold text-[#0B6E4F]"
                            >
                                <CheckCircle2 class="h-4 w-4" /> Setujui
                                Disposisi
                            </div>
                            <textarea
                                v-model="approveForm.catatan"
                                rows="3"
                                class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm shadow-sm"
                                placeholder="Catatan persetujuan"
                            ></textarea>
                            <button
                                @click="submitApprove"
                                title="Setujui disposisi dan catat status approval"
                                aria-label="Setujui disposisi dan catat status approval"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#0B6E4F] px-4 py-3 text-sm font-semibold text-white hover:bg-[#095A41]"
                            >
                                Setujui
                            </button>
                        </div>

                        <div
                            v-if="can.reject"
                            class="space-y-3 rounded-2xl border border-red-100 p-4"
                        >
                            <div
                                class="flex items-center gap-2 text-sm font-semibold text-red-700"
                            >
                                <XCircle class="h-4 w-4" /> Tolak Disposisi
                            </div>
                            <textarea
                                v-model="rejectForm.catatan"
                                rows="3"
                                class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm shadow-sm"
                                placeholder="Catatan penolakan"
                            ></textarea>
                            <button
                                @click="submitReject"
                                title="Tolak disposisi dengan catatan penolakan"
                                aria-label="Tolak disposisi dengan catatan penolakan"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-red-600 px-4 py-3 text-sm font-semibold text-white hover:bg-red-700"
                            >
                                Tolak
                            </button>
                        </div>

                        <div
                            v-if="can.complete"
                            class="space-y-3 rounded-2xl border border-slate-100 p-4"
                        >
                            <div
                                class="flex items-center gap-2 text-sm font-semibold text-slate-700"
                            >
                                <CheckCircle2 class="h-4 w-4" /> Tandai Selesai
                            </div>
                            <textarea
                                v-model="completeForm.catatan"
                                rows="3"
                                class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm shadow-sm"
                                placeholder="Catatan penyelesaian"
                            ></textarea>
                            <button
                                @click="submitComplete"
                                title="Tandai disposisi sebagai selesai"
                                aria-label="Tandai disposisi sebagai selesai"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#0B6E4F] px-4 py-3 text-sm font-semibold text-white hover:bg-[#095A41]"
                            >
                                Selesaikan
                            </button>
                        </div>

                        <div
                            v-if="can.approve"
                            class="space-y-3 rounded-2xl border border-slate-100 p-4"
                        >
                            <div
                                class="flex items-center gap-2 text-sm font-semibold text-[#334155]"
                            >
                                <TimerReset class="h-4 w-4" /> Teruskan
                                Disposisi
                            </div>
                            <select
                                v-model="forwardForm.to_user_id"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm"
                            >
                                <option value="">Pilih penerima baru</option>
                                <option
                                    v-for="user in props.users"
                                    :key="user.value"
                                    :value="user.value"
                                >
                                    {{ user.label }}
                                </option>
                            </select>
                            <select
                                v-model="forwardForm.to_unit_id"
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm shadow-sm"
                            >
                                <option value="">Pilih unit tujuan</option>
                                <option
                                    v-for="unit in props.units"
                                    :key="unit.value"
                                    :value="unit.value"
                                >
                                    {{ unit.label }}
                                </option>
                            </select>
                            <textarea
                                v-model="forwardForm.catatan"
                                rows="3"
                                class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm shadow-sm"
                                placeholder="Catatan penerusan"
                            ></textarea>
                            <button
                                @click="submitForward"
                                title="Teruskan disposisi ke user atau unit lain"
                                aria-label="Teruskan disposisi ke user atau unit lain"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-sky-600 px-4 py-3 text-sm font-semibold text-white hover:bg-sky-700"
                            >
                                Teruskan
                            </button>
                        </div>
                    </div>
                </div>

                <div
                    class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
                >
                    <h2 class="text-sm font-semibold uppercase text-[#64748B]">
                        Status Info
                    </h2>
                    <div class="mt-4 space-y-2 text-sm text-[#475569]">
                        <p>
                            Disposisi baru di antara user dan unit. Semua
                            perubahan tercatat di timeline.
                        </p>
                        <p>
                            Jika due date terlewat, status akan otomatis menjadi
                            <strong>OVERDUE</strong>.
                        </p>
                    </div>
                </div>
            </aside>
        </section>
    </AuthenticatedLayout>
</template>
