<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, router } from "@inertiajs/vue3";
import {
    Archive,
    BarChart3,
    CalendarClock,
    Clock3,
    FileArchive,
    FileClock,
    FileText,
    FolderKanban,
    HeartPulse,
    LineChart,
    PieChart,
} from "@lucide/vue";
import { computed, reactive } from "vue";

const props = defineProps({
    dashboard: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
});

const form = reactive({
    tahun: props.filters.tahun ?? "",
    unit_id: props.filters.unit_id ?? "",
    klasifikasi_arsip_id: props.filters.klasifikasi_arsip_id ?? "",
    tipe_arsip: props.filters.tipe_arsip ?? "",
});

const metrics = computed(() => props.dashboard.metrics ?? {});
const charts = computed(() => props.dashboard.charts ?? {});

const normalize = (items = []) =>
    (items ?? []).map((item) => ({
        label: String(item.label ?? "-"),
        value: Number(item.value ?? 0),
    }));

const byUnit = computed(() => normalize(charts.value.byUnit));
const byCategory = computed(() => normalize(charts.value.byCategory));
const byType = computed(() => normalize(charts.value.byType));
const trendFiveYears = computed(() => normalize(charts.value.trendFiveYears));
const latestActivities = computed(() => charts.value.latestActivities ?? []);

const maxUnit = computed(() => Math.max(...byUnit.value.map((item) => item.value), 1));
const maxCategory = computed(() => Math.max(...byCategory.value.map((item) => item.value), 1));
const maxTrend = computed(() => Math.max(...trendFiveYears.value.map((item) => item.value), 1));
const hasTrendLine = computed(() => trendFiveYears.value.filter((item) => item.value > 0).length > 1);
const totalByType = computed(() => byType.value.reduce((total, item) => total + item.value, 0));

const donutStyle = computed(() => {
    const colors = ["#0B6E4F", "#1F8A70", "#2BB673", "#64748B"];

    if (totalByType.value === 0) {
        return { background: "#E2E8F0" };
    }

    let cursor = 0;
    const stops = byType.value.map((item, index) => {
        const start = cursor;
        const end = cursor + (item.value / totalByType.value) * 100;
        cursor = end;

        return `${colors[index % colors.length]} ${start}% ${end}%`;
    });

    return { background: `conic-gradient(${stops.join(", ")})` };
});

const trendPoints = computed(() => {
    if (!hasTrendLine.value) {
        return "";
    }

    return trendFiveYears.value
        .map((item, index) => {
            const x = trendFiveYears.value.length === 1 ? 50 : (index / (trendFiveYears.value.length - 1)) * 100;
            const y = 92 - (item.value / maxTrend.value) * 76;

            return `${x},${y}`;
        })
        .join(" ");
});

const kpiCards = computed(() => [
    {
        label: "Total Arsip",
        value: metrics.value.totalArsip ?? 0,
        caption: "Seluruh arsip enterprise",
        icon: Archive,
        tone: "emerald",
    },
    {
        label: "Arsip Dinamis",
        value: metrics.value.arsipDinamis ?? 0,
        caption: "Dokumen operasional aktif",
        icon: FileText,
        tone: "teal",
    },
    {
        label: "Arsip Statis",
        value: metrics.value.arsipStatis ?? 0,
        caption: "Dokumen permanen",
        icon: FileArchive,
        tone: "slate",
    },
    {
        label: "Arsip Vital",
        value: metrics.value.arsipVital ?? 0,
        caption: "Aset informasi kritis",
        icon: HeartPulse,
        tone: "rose",
    },
]);

const summaryCards = computed(() => [
    {
        label: "Retensi Akan Habis",
        value: metrics.value.retensiAkanHabis ?? 0,
        caption: "Jatuh tempo 90 hari",
        icon: CalendarClock,
    },
    {
        label: "Peminjaman Aktif",
        value: metrics.value.peminjamanAktif ?? 0,
        caption: "Sedang dipinjam",
        icon: Clock3,
    },
    {
        label: "Arsip Bulan Ini",
        value: metrics.value.arsipBulanIni ?? 0,
        caption: "Registrasi bulan berjalan",
        icon: FolderKanban,
    },
]);

const barWidth = (value, max) => `${Math.max((value / max) * 100, value > 0 ? 6 : 0)}%`;

const applyFilters = () => {
    router.get(route("executive.dashboard"), form, {
        preserveState: true,
        replace: true,
    });
};
</script>

<template>
    <Head title="Executive Dashboard" />

    <AuthenticatedLayout>
        <template #breadcrumb>Executive Dashboard</template>
        <template #header>
            <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
                <div>
                    <h1 class="text-2xl font-semibold tracking-normal text-[#1E293B]">
                        Executive Dashboard
                    </h1>
                    <p class="mt-1 max-w-3xl text-sm leading-6 text-[#64748B]">
                        Ikhtisar pimpinan fakultas untuk monitoring arsip, retensi, peminjaman, dan kesiapan akreditasi.
                    </p>
                </div>
                <div class="rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm font-semibold text-[#0B6E4F]">
                    Read-only Executive View
                </div>
            </div>
        </template>

        <section class="mb-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-5">
                <input v-model="form.tahun" type="number" placeholder="Tahun" class="h-11 rounded-xl border-slate-200 text-sm shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" @change="applyFilters" />
                <input v-model="form.unit_id" type="number" placeholder="Unit ID" class="h-11 rounded-xl border-slate-200 text-sm shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" @change="applyFilters" />
                <input v-model="form.klasifikasi_arsip_id" type="number" placeholder="Klasifikasi ID" class="h-11 rounded-xl border-slate-200 text-sm shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" @change="applyFilters" />
                <select v-model="form.tipe_arsip" class="h-11 rounded-xl border-slate-200 text-sm shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" @change="applyFilters">
                    <option value="">Semua Jenis</option>
                    <option>DINAMIS</option>
                    <option>STATIS</option>
                    <option>VITAL</option>
                </select>
                <button class="h-11 rounded-xl bg-[#0B6E4F] px-4 text-sm font-semibold text-white shadow-sm hover:bg-[#095A41]" @click="applyFilters">
                    Terapkan Filter
                </button>
            </div>
        </section>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article v-for="card in kpiCards" :key="card.label" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-[#64748B]">{{ card.label }}</p>
                        <p class="mt-2 text-3xl font-semibold tracking-normal text-[#1E293B]">{{ card.value }}</p>
                    </div>
                    <div class="grid h-12 w-12 place-items-center rounded-2xl bg-emerald-50 text-[#0B6E4F]">
                        <component :is="card.icon" class="h-6 w-6" />
                    </div>
                </div>
                <p class="mt-4 text-sm text-[#64748B]">{{ card.caption }}</p>
            </article>
        </section>

        <section class="mt-6 grid gap-5 xl:grid-cols-[minmax(0,2fr)_minmax(280px,1fr)]">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-base font-semibold text-[#1E293B]">Arsip per Unit</h2>
                        <p class="mt-1 text-sm text-[#64748B]">Distribusi arsip lintas unit kerja.</p>
                    </div>
                    <BarChart3 class="h-5 w-5 text-[#0B6E4F]" />
                </div>
                <div class="mt-5 space-y-4">
                    <div v-for="item in byUnit" :key="item.label" class="grid gap-2 sm:grid-cols-[180px_1fr_48px] sm:items-center">
                        <div class="truncate text-sm font-medium text-slate-600">{{ item.label }}</div>
                        <div class="h-3 rounded-full bg-slate-100">
                            <div class="h-3 rounded-full bg-[#0B6E4F]" :style="{ width: barWidth(item.value, maxUnit) }"></div>
                        </div>
                        <div class="text-sm font-semibold text-[#1E293B] sm:text-right">{{ item.value }}</div>
                    </div>
                    <p v-if="byUnit.length === 0" class="rounded-xl border border-dashed border-slate-200 p-8 text-center text-sm text-[#64748B]">Belum ada data unit.</p>
                </div>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-base font-semibold text-[#1E293B]">Komposisi Arsip</h2>
                        <p class="mt-1 text-sm text-[#64748B]">Donut chart berdasarkan jenis.</p>
                    </div>
                    <PieChart class="h-5 w-5 text-[#0B6E4F]" />
                </div>
                <div class="mt-6 grid place-items-center">
                    <div class="relative h-44 w-44 rounded-full" :style="donutStyle">
                        <div class="absolute inset-8 grid place-items-center rounded-full bg-white text-center shadow-inner">
                            <div>
                                <div class="text-2xl font-semibold text-[#1E293B]">{{ totalByType }}</div>
                                <div class="text-xs font-medium text-[#64748B]">arsip</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-6 space-y-3">
                    <div v-for="item in byType" :key="item.label" class="flex items-center justify-between gap-3 text-sm">
                        <span class="font-medium text-slate-600">{{ item.label }}</span>
                        <span class="font-semibold text-[#1E293B]">{{ item.value }}</span>
                    </div>
                </div>
            </article>
        </section>

        <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-semibold text-[#1E293B]">Arsip per Kategori</h2>
                    <p class="mt-1 text-sm text-[#64748B]">Horizontal bar chart untuk kategori arsip utama.</p>
                </div>
                <BarChart3 class="h-5 w-5 text-[#0B6E4F]" />
            </div>
            <div class="mt-5 space-y-4">
                <div v-for="item in byCategory" :key="item.label" class="grid gap-2 md:grid-cols-[220px_1fr_56px] md:items-center">
                    <div class="truncate text-sm font-medium text-slate-600">{{ item.label }}</div>
                    <div class="h-3 rounded-full bg-slate-100">
                        <div class="h-3 rounded-full bg-[#1F8A70]" :style="{ width: barWidth(item.value, maxCategory) }"></div>
                    </div>
                    <div class="text-sm font-semibold text-[#1E293B] md:text-right">{{ item.value }}</div>
                </div>
                <p v-if="byCategory.length === 0" class="rounded-xl border border-dashed border-slate-200 p-8 text-center text-sm text-[#64748B]">Belum ada data kategori.</p>
            </div>
        </section>

        <section class="mt-6 grid gap-4 lg:grid-cols-4">
            <article v-for="card in summaryCards" :key="card.label" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <component :is="card.icon" class="h-5 w-5 text-[#0B6E4F]" />
                <p class="mt-4 text-sm font-medium text-[#64748B]">{{ card.label }}</p>
                <p class="mt-2 text-3xl font-semibold text-[#1E293B]">{{ card.value }}</p>
                <p class="mt-2 text-sm text-[#64748B]">{{ card.caption }}</p>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <FileClock class="h-5 w-5 text-[#0B6E4F]" />
                <p class="mt-4 text-sm font-medium text-[#64748B]">Aktivitas Terbaru</p>
                <div class="mt-3 space-y-3">
                    <div v-for="activity in latestActivities.slice(0, 3)" :key="`${activity.log_name}-${activity.created_at}-${activity.description}`" class="border-b border-slate-100 pb-2 last:border-b-0 last:pb-0">
                        <div class="truncate text-sm font-semibold text-[#1E293B]">{{ activity.description }}</div>
                        <div class="mt-1 text-xs text-[#64748B]">{{ activity.log_name }} · {{ activity.created_at }}</div>
                    </div>
                    <p v-if="latestActivities.length === 0" class="text-sm text-[#64748B]">Belum ada aktivitas.</p>
                </div>
            </article>
        </section>

        <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-semibold text-[#1E293B]">Tren Arsip 5 Tahun</h2>
                    <p class="mt-1 text-sm text-[#64748B]">Line chart hanya ditampilkan saat tersedia lebih dari satu titik data.</p>
                </div>
                <LineChart class="h-5 w-5 text-[#0B6E4F]" />
            </div>

            <div v-if="hasTrendLine" class="mt-6">
                <div class="h-64">
                    <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="h-full w-full overflow-visible">
                        <polyline
                            :points="trendPoints"
                            fill="none"
                            stroke="#0B6E4F"
                            stroke-width="3"
                            vector-effect="non-scaling-stroke"
                        />
                    </svg>
                </div>
                <div class="mt-4 grid grid-cols-5 gap-2 text-center text-xs font-semibold text-[#64748B]">
                    <div v-for="item in trendFiveYears" :key="item.label">
                        <div>{{ item.label }}</div>
                        <div class="mt-1 text-[#1E293B]">{{ item.value }}</div>
                    </div>
                </div>
            </div>

            <div v-else class="mt-6 grid gap-4 rounded-2xl bg-slate-50 p-5 sm:grid-cols-5">
                <div v-for="item in trendFiveYears" :key="item.label" class="rounded-xl bg-white px-4 py-3 text-center shadow-sm">
                    <div class="text-xs font-semibold text-[#64748B]">{{ item.label }}</div>
                    <div class="mt-2 text-2xl font-semibold text-[#1E293B]">{{ item.value }}</div>
                </div>
            </div>
        </section>
    </AuthenticatedLayout>
</template>
