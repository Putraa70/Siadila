<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head } from "@inertiajs/vue3";
import {
    Activity,
    Archive,
    BarChart3,
    FileSearch,
    Layers3,
    LineChart,
    PieChart,
    TrendingUp,
    Users,
} from "@lucide/vue";
import { computed } from "vue";

const props = defineProps({
    analytics: { type: Object, required: true },
});

const normalize = (items = []) =>
    (items ?? []).map((item) => ({
        label: String(item.label ?? "-"),
        value: Number(item.value ?? 0),
    }));

const perUnit = computed(() => normalize(props.analytics.arsipPerUnit));
const perYear = computed(() => normalize(props.analytics.arsipPerTahun));
const perCategory = computed(() => normalize(props.analytics.arsipPerKategori));
const perKlasifikasi = computed(() => normalize(props.analytics.arsipPerKlasifikasi));
const perStatus = computed(() => normalize(props.analytics.arsipPerStatus));
const unitTeraktif = computed(() => normalize(props.analytics.unitTeraktif));
const userTeraktif = computed(() => normalize(props.analytics.userTeraktif));
const arsipPalingDiakses = computed(() => normalize(props.analytics.arsipPalingDiakses));

const totalArchives = computed(() => perStatus.value.reduce((total, item) => total + item.value, 0));
const topUnit = computed(() => perUnit.value[0] ?? { label: "-", value: 0 });
const topCategory = computed(() => perCategory.value[0] ?? { label: "-", value: 0 });
const topKlasifikasi = computed(() => perKlasifikasi.value[0] ?? { label: "-", value: 0 });

const max = (items) => Math.max(...items.map((item) => item.value), 1);
const barWidth = (value, maxValue) => `${Math.max((value / maxValue) * 100, value > 0 ? 6 : 0)}%`;

const maxUnit = computed(() => max(perUnit.value));
const maxCategory = computed(() => max(perCategory.value));
const maxKlasifikasi = computed(() => max(perKlasifikasi.value));
const maxActiveUnit = computed(() => max(unitTeraktif.value));
const maxActiveUser = computed(() => max(userTeraktif.value));
const maxAccessedArchive = computed(() => max(arsipPalingDiakses.value));
const maxYear = computed(() => max(perYear.value));
const hasYearTrend = computed(() => perYear.value.filter((item) => item.value > 0).length > 1);

const statusTotal = computed(() => perStatus.value.reduce((total, item) => total + item.value, 0));
const donutStyle = computed(() => {
    const colors = ["#0B6E4F", "#1F8A70", "#2BB673", "#64748B", "#94A3B8"];

    if (statusTotal.value === 0) {
        return { background: "#E2E8F0" };
    }

    let cursor = 0;
    const stops = perStatus.value.map((item, index) => {
        const start = cursor;
        const end = cursor + (item.value / statusTotal.value) * 100;
        cursor = end;

        return `${colors[index % colors.length]} ${start}% ${end}%`;
    });

    return { background: `conic-gradient(${stops.join(", ")})` };
});

const yearPoints = computed(() => {
    if (!hasYearTrend.value) {
        return "";
    }

    return perYear.value
        .map((item, index) => {
            const x = perYear.value.length === 1 ? 50 : (index / (perYear.value.length - 1)) * 100;
            const y = 92 - (item.value / maxYear.value) * 76;

            return `${x},${y}`;
        })
        .join(" ");
});

const insightCards = computed(() => [
    {
        label: "Total Arsip Dianalisis",
        value: totalArchives.value,
        caption: "Berdasarkan agregasi status",
        icon: Archive,
    },
    {
        label: "Unit Terbesar",
        value: topUnit.value.label,
        caption: `${topUnit.value.value} arsip`,
        icon: Users,
    },
    {
        label: "Kategori Dominan",
        value: topCategory.value.label,
        caption: `${topCategory.value.value} arsip`,
        icon: Layers3,
    },
    {
        label: "Klasifikasi Dominan",
        value: topKlasifikasi.value.label,
        caption: `${topKlasifikasi.value.value} arsip`,
        icon: FileSearch,
    },
]);
</script>

<template>
    <Head title="Analytics Center" />

    <AuthenticatedLayout>
        <template #breadcrumb>Analytics Center</template>
        <template #header>
            <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
                <div>
                    <h1 class="text-2xl font-semibold tracking-normal text-[#1E293B]">
                        Analytics Center
                    </h1>
                    <p class="mt-1 max-w-3xl text-sm leading-6 text-[#64748B]">
                        Analitik agregat untuk membaca distribusi arsip, pola aktivitas, dan unit paling aktif.
                    </p>
                </div>
                <div class="rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-3 text-sm font-semibold text-[#0B6E4F]">
                    Operational Analytics
                </div>
            </div>
        </template>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <article v-for="card in insightCards" :key="card.label" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-[#64748B]">{{ card.label }}</p>
                        <p class="mt-2 truncate text-2xl font-semibold tracking-normal text-[#1E293B]">{{ card.value }}</p>
                    </div>
                    <div class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-emerald-50 text-[#0B6E4F]">
                        <component :is="card.icon" class="h-6 w-6" />
                    </div>
                </div>
                <p class="mt-4 text-sm text-[#64748B]">{{ card.caption }}</p>
            </article>
        </section>

        <section class="mt-6 grid gap-5 xl:grid-cols-[minmax(0,2fr)_minmax(300px,1fr)]">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-base font-semibold text-[#1E293B]">Arsip per Unit</h2>
                        <p class="mt-1 text-sm text-[#64748B]">Top 10 distribusi arsip per unit kerja.</p>
                    </div>
                    <BarChart3 class="h-5 w-5 text-[#0B6E4F]" />
                </div>
                <div class="mt-5 space-y-4">
                    <div v-for="item in perUnit" :key="item.label" class="grid gap-2 md:grid-cols-[220px_1fr_56px] md:items-center">
                        <div class="truncate text-sm font-medium text-slate-600">{{ item.label }}</div>
                        <div class="h-3 rounded-full bg-slate-100">
                            <div class="h-3 rounded-full bg-[#0B6E4F]" :style="{ width: barWidth(item.value, maxUnit) }"></div>
                        </div>
                        <div class="text-sm font-semibold text-[#1E293B] md:text-right">{{ item.value }}</div>
                    </div>
                    <p v-if="perUnit.length === 0" class="rounded-xl border border-dashed border-slate-200 p-8 text-center text-sm text-[#64748B]">Belum ada data unit.</p>
                </div>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-base font-semibold text-[#1E293B]">Status Arsip</h2>
                        <p class="mt-1 text-sm text-[#64748B]">Komposisi status arsip.</p>
                    </div>
                    <PieChart class="h-5 w-5 text-[#0B6E4F]" />
                </div>
                <div class="mt-6 grid place-items-center">
                    <div class="relative h-44 w-44 rounded-full" :style="donutStyle">
                        <div class="absolute inset-8 grid place-items-center rounded-full bg-white text-center shadow-inner">
                            <div>
                                <div class="text-2xl font-semibold text-[#1E293B]">{{ statusTotal }}</div>
                                <div class="text-xs font-medium text-[#64748B]">arsip</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-6 space-y-3">
                    <div v-for="item in perStatus" :key="item.label" class="flex items-center justify-between gap-3 text-sm">
                        <span class="font-medium text-slate-600">{{ item.label }}</span>
                        <span class="font-semibold text-[#1E293B]">{{ item.value }}</span>
                    </div>
                    <p v-if="perStatus.length === 0" class="text-sm text-[#64748B]">Belum ada data status.</p>
                </div>
            </article>
        </section>

        <section class="mt-6 grid gap-5 xl:grid-cols-2">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-base font-semibold text-[#1E293B]">Arsip per Kategori</h2>
                        <p class="mt-1 text-sm text-[#64748B]">Horizontal bar chart kategori utama.</p>
                    </div>
                    <BarChart3 class="h-5 w-5 text-[#0B6E4F]" />
                </div>
                <div class="mt-5 space-y-4">
                    <div v-for="item in perCategory" :key="item.label" class="grid gap-2 sm:grid-cols-[180px_1fr_48px] sm:items-center">
                        <div class="truncate text-sm font-medium text-slate-600">{{ item.label }}</div>
                        <div class="h-3 rounded-full bg-slate-100">
                            <div class="h-3 rounded-full bg-[#1F8A70]" :style="{ width: barWidth(item.value, maxCategory) }"></div>
                        </div>
                        <div class="text-sm font-semibold text-[#1E293B] sm:text-right">{{ item.value }}</div>
                    </div>
                    <p v-if="perCategory.length === 0" class="rounded-xl border border-dashed border-slate-200 p-8 text-center text-sm text-[#64748B]">Belum ada data kategori.</p>
                </div>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-base font-semibold text-[#1E293B]">Arsip per Klasifikasi</h2>
                        <p class="mt-1 text-sm text-[#64748B]">Top klasifikasi arsip yang paling banyak dipakai.</p>
                    </div>
                    <BarChart3 class="h-5 w-5 text-[#0B6E4F]" />
                </div>
                <div class="mt-5 space-y-4">
                    <div v-for="item in perKlasifikasi" :key="item.label" class="grid gap-2 sm:grid-cols-[180px_1fr_48px] sm:items-center">
                        <div class="truncate text-sm font-medium text-slate-600">{{ item.label }}</div>
                        <div class="h-3 rounded-full bg-slate-100">
                            <div class="h-3 rounded-full bg-[#2BB673]" :style="{ width: barWidth(item.value, maxKlasifikasi) }"></div>
                        </div>
                        <div class="text-sm font-semibold text-[#1E293B] sm:text-right">{{ item.value }}</div>
                    </div>
                    <p v-if="perKlasifikasi.length === 0" class="rounded-xl border border-dashed border-slate-200 p-8 text-center text-sm text-[#64748B]">Belum ada data klasifikasi.</p>
                </div>
            </article>
        </section>

        <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-semibold text-[#1E293B]">Tren Arsip per Tahun</h2>
                    <p class="mt-1 text-sm text-[#64748B]">Line chart hanya ditampilkan saat tersedia lebih dari satu titik data.</p>
                </div>
                <LineChart class="h-5 w-5 text-[#0B6E4F]" />
            </div>

            <div v-if="hasYearTrend" class="mt-6">
                <div class="h-64">
                    <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="h-full w-full overflow-visible">
                        <polyline
                            :points="yearPoints"
                            fill="none"
                            stroke="#0B6E4F"
                            stroke-width="3"
                            vector-effect="non-scaling-stroke"
                        />
                    </svg>
                </div>
                <div class="mt-4 grid grid-cols-2 gap-2 text-center text-xs font-semibold text-[#64748B] sm:grid-cols-5">
                    <div v-for="item in perYear" :key="item.label">
                        <div>{{ item.label }}</div>
                        <div class="mt-1 text-[#1E293B]">{{ item.value }}</div>
                    </div>
                </div>
            </div>

            <div v-else class="mt-6 grid gap-4 rounded-2xl bg-slate-50 p-5 sm:grid-cols-2 lg:grid-cols-5">
                <div v-for="item in perYear" :key="item.label" class="rounded-xl bg-white px-4 py-3 text-center shadow-sm">
                    <div class="text-xs font-semibold text-[#64748B]">{{ item.label }}</div>
                    <div class="mt-2 text-2xl font-semibold text-[#1E293B]">{{ item.value }}</div>
                </div>
            </div>
        </section>

        <section class="mt-6 grid gap-5 xl:grid-cols-3">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-4">
                    <h2 class="text-base font-semibold text-[#1E293B]">Unit Teraktif</h2>
                    <TrendingUp class="h-5 w-5 text-[#0B6E4F]" />
                </div>
                <div class="mt-5 space-y-4">
                    <div v-for="item in unitTeraktif" :key="item.label">
                        <div class="mb-1 flex justify-between gap-3 text-sm">
                            <span class="truncate font-medium text-slate-600">{{ item.label }}</span>
                            <span class="font-semibold text-[#1E293B]">{{ item.value }}</span>
                        </div>
                        <div class="h-2 rounded-full bg-slate-100">
                            <div class="h-2 rounded-full bg-[#0B6E4F]" :style="{ width: barWidth(item.value, maxActiveUnit) }"></div>
                        </div>
                    </div>
                </div>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-4">
                    <h2 class="text-base font-semibold text-[#1E293B]">User Teraktif</h2>
                    <Activity class="h-5 w-5 text-[#0B6E4F]" />
                </div>
                <div class="mt-5 space-y-4">
                    <div v-for="item in userTeraktif" :key="item.label">
                        <div class="mb-1 flex justify-between gap-3 text-sm">
                            <span class="truncate font-medium text-slate-600">{{ item.label }}</span>
                            <span class="font-semibold text-[#1E293B]">{{ item.value }}</span>
                        </div>
                        <div class="h-2 rounded-full bg-slate-100">
                            <div class="h-2 rounded-full bg-[#1F8A70]" :style="{ width: barWidth(item.value, maxActiveUser) }"></div>
                        </div>
                    </div>
                    <p v-if="userTeraktif.length === 0" class="text-sm text-[#64748B]">Belum ada aktivitas user.</p>
                </div>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-4">
                    <h2 class="text-base font-semibold text-[#1E293B]">Arsip Paling Diakses</h2>
                    <FileSearch class="h-5 w-5 text-[#0B6E4F]" />
                </div>
                <div class="mt-5 space-y-4">
                    <div v-for="item in arsipPalingDiakses" :key="item.label">
                        <div class="mb-1 flex justify-between gap-3 text-sm">
                            <span class="truncate font-medium text-slate-600">{{ item.label }}</span>
                            <span class="font-semibold text-[#1E293B]">{{ item.value }}</span>
                        </div>
                        <div class="h-2 rounded-full bg-slate-100">
                            <div class="h-2 rounded-full bg-[#2BB673]" :style="{ width: barWidth(item.value, maxAccessedArchive) }"></div>
                        </div>
                    </div>
                    <p v-if="arsipPalingDiakses.length === 0" class="text-sm text-[#64748B]">Belum ada akses arsip tercatat.</p>
                </div>
            </article>
        </section>
    </AuthenticatedLayout>
</template>
