<script setup>
import Pagination from "@/Components/Enterprise/Pagination.vue";
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, router } from "@inertiajs/vue3";
import {
    Archive,
    CheckCircle2,
    Clock2,
    Flag,
    Search,
    Send,
    ShieldAlert,
    Sparkles,
} from "@lucide/vue";
import { reactive, watch } from "vue";

const props = defineProps({
    items: {
        type: Object,
        required: true,
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
    units: {
        type: Array,
        default: () => [],
    },
    priorities: {
        type: Array,
        default: () => [],
    },
    can: {
        type: Object,
        required: true,
    },
});

const filter = reactive({
    search: props.filters.search ?? "",
    status: props.filters.status ?? "",
    prioritas: props.filters.prioritas ?? "",
    unit_id: props.filters.unit_id ?? "",
});

let timer;
watch(filter, () => {
    clearTimeout(timer);
    timer = setTimeout(() => {
        router.get(route("disposisi.index"), filter, {
            preserveState: true,
            replace: true,
        });
    }, 350);
});
</script>

<template>
    <Head title="Disposisi" />

    <AuthenticatedLayout>
        <template #breadcrumb>Disposisi</template>
        <template #header>
            <div
                class="flex flex-col justify-between gap-4 md:flex-row md:items-end"
            >
                <div>
                    <h1
                        class="text-2xl font-semibold tracking-normal text-[#1E293B]"
                    >
                        Disposisi
                    </h1>
                    <p class="mt-1 text-sm text-[#64748B]">
                        Kelola disposisi arsip dan alur kerja digital.
                    </p>
                </div>
                <Link
                    v-if="can.create"
                    :href="route('disposisi.create')"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0B6E4F] px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[#095A41]"
                >
                    <Send class="h-4 w-4" /> Buat Disposisi
                </Link>
            </div>
        </template>

        <section
            class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"
        >
            <div class="grid gap-3 md:grid-cols-[1fr_160px_160px_180px]">
                <div class="relative">
                    <Search
                        class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"
                    />
                    <input
                        v-model="filter.search"
                        type="search"
                        placeholder="Cari arsip, instruksi, atau pengguna"
                        class="w-full rounded-xl border-slate-200 py-2 pl-10 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"
                    />
                </div>

                <select
                    v-model="filter.status"
                    class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"
                >
                    <option value="">Semua Status</option>
                    <option value="PENDING">Pending</option>
                    <option value="DIPROSES">Diproses</option>
                    <option value="DITOLAK">Ditolak</option>
                    <option value="SELESAI">Selesai</option>
                    <option value="OVERDUE">Overdue</option>
                </select>

                <select
                    v-model="filter.prioritas"
                    class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"
                >
                    <option value="">Semua Prioritas</option>
                    <option
                        v-for="priority in priorities"
                        :key="priority.value"
                        :value="priority.value"
                    >
                        {{ priority.label }}
                    </option>
                </select>

                <select
                    v-model="filter.unit_id"
                    class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"
                >
                    <option value="">Semua Unit</option>
                    <option
                        v-for="unit in units"
                        :key="unit.value"
                        :value="unit.value"
                    >
                        {{ unit.label }}
                    </option>
                </select>
            </div>
        </section>

        <section
            class="mt-5 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
        >
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100">
                    <thead class="bg-slate-50">
                        <tr>
                            <th
                                class="px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]"
                            >
                                Arsip
                            </th>
                            <th
                                class="px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]"
                            >
                                Dari / Ke
                            </th>
                            <th
                                class="px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]"
                            >
                                Status
                            </th>
                            <th
                                class="px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]"
                            >
                                Prioritas
                            </th>
                            <th
                                class="px-5 py-3 text-left text-xs font-semibold uppercase text-[#64748B]"
                            >
                                Due Date
                            </th>
                            <th
                                class="px-5 py-3 text-right text-xs font-semibold uppercase text-[#64748B]"
                            >
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        <tr
                            v-for="item in items.data"
                            :key="item.id"
                            class="hover:bg-slate-50"
                        >
                            <td class="px-5 py-4">
                                <div class="font-semibold text-[#1E293B]">
                                    {{ item.arsip?.judul }}
                                </div>
                                <div class="text-sm text-[#64748B]">
                                    {{ item.arsip?.nomor_arsip }}
                                </div>
                            </td>
                            <td class="px-5 py-4 text-sm text-[#64748B]">
                                <div>
                                    Dari: {{ item.from_user?.name ?? "-" }}
                                </div>
                                <div>Ke: {{ item.to_user?.name ?? "-" }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <span
                                    class="inline-flex items-center gap-2 rounded-full px-3 py-1 text-xs font-semibold"
                                    :class="{
                                        'bg-amber-50 text-amber-700':
                                            item.status === 'PENDING',
                                        'bg-sky-50 text-sky-700':
                                            item.status === 'DIPROSES',
                                        'bg-red-50 text-red-700':
                                            item.status === 'DITOLAK',
                                        'bg-emerald-50 text-emerald-700':
                                            item.status === 'SELESAI',
                                        'bg-rose-50 text-rose-700':
                                            item.status === 'OVERDUE',
                                    }"
                                >
                                    <component
                                        :is="
                                            item.status === 'SELESAI'
                                                ? CheckCircle2
                                                : item.status === 'OVERDUE'
                                                  ? ShieldAlert
                                                  : item.status === 'DITOLAK'
                                                    ? Sparkles
                                                    : Clock2
                                        "
                                        class="h-3.5 w-3.5"
                                    />
                                    {{ item.status }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-sm text-[#1E293B]">
                                {{ item.prioritas }}
                            </td>
                            <td class="px-5 py-4 text-sm text-[#64748B]">
                                {{ item.due_at ?? "-" }}
                            </td>
                            <td class="px-5 py-4 text-right">
                                <Link
                                    :href="route('disposisi.show', item.id)"
                                    class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
                                >
                                    <Archive class="h-4 w-4" /> Detail
                                </Link>
                            </td>
                        </tr>
                        <tr v-if="items.data.length === 0">
                            <td
                                colspan="6"
                                class="px-5 py-10 text-center text-sm text-[#64748B]"
                            >
                                Tidak ada disposisi yang sesuai filter.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div
                class="flex items-center justify-between gap-4 border-t border-slate-100 px-5 py-4"
            >
                <p class="text-sm text-[#64748B]">
                    Menampilkan {{ items.from ?? 0 }}-{{ items.to ?? 0 }} dari
                    {{ items.total }} disposisi
                </p>
                <Pagination :links="items.links" />
            </div>
        </section>
    </AuthenticatedLayout>
</template>
