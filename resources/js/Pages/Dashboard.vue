<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link } from "@inertiajs/vue3";
import {
    Archive,
    CheckCircle2,
    Clock3,
    FileCheck,
    FileClock,
    Files,
    KeyRound,
    ListChecks,
    LockKeyhole,
    Search,
    ShieldCheck,
    TrendingUp,
    UserCheck,
    Users,
} from "@lucide/vue";

defineProps({
    metrics: {
        type: Object,
        required: true,
    },
});

const cards = (metrics) => [
    {
        label: "Total User",
        value: metrics.totalUsers,
        caption: "Akun terdaftar",
        icon: Users,
        tone: "emerald",
        visible: metrics.canViewSystemMetrics,
    },
    {
        label: "User Aktif",
        value: metrics.activeUsers,
        caption: "Dapat mengakses sistem",
        icon: UserCheck,
        tone: "teal",
        visible: metrics.canViewSystemMetrics,
    },
    {
        label: "Total Role",
        value: metrics.totalRoles,
        caption: "Role blueprint SIADILA",
        icon: ShieldCheck,
        tone: "amber",
        visible: metrics.canViewSystemMetrics,
    },
    {
        label: "Total Permission",
        value: metrics.totalPermissions,
        caption: "Kontrol akses granular",
        icon: KeyRound,
        tone: "slate",
        visible: metrics.canViewSystemMetrics,
    },
    {
        label: "Total Arsip",
        value: metrics.totalArsips,
        caption: "Arsip terlihat sesuai role",
        icon: Archive,
        tone: "emerald",
    },
    {
        label: "Arsip Dinamis",
        value: metrics.dynamicArsips,
        caption: "Arsip dinamis dalam scope akses",
        icon: Files,
        tone: "teal",
    },
    {
        label: "Arsip Statis",
        value: metrics.staticArsips,
        caption: "Arsip statis dalam scope akses",
        icon: Archive,
        tone: "slate",
    },
    {
        label: "Arsip Vital",
        value: metrics.vitalArsips,
        caption: "Arsip vital yang boleh dilihat",
        icon: LockKeyhole,
        tone: "rose",
    },
    {
        label: "Arsip Aktif",
        value: metrics.activeArsips,
        caption: "Dokumen dalam masa aktif",
        icon: FileCheck,
        tone: "teal",
    },
    {
        label: "Draft Arsip",
        value: metrics.draftArsips,
        caption: "Metadata belum final",
        icon: FileClock,
        tone: "amber",
    },
    {
        label: "Akses Terbatas",
        value: metrics.restrictedArsips,
        caption: "Rahasia dan sangat rahasia",
        icon: LockKeyhole,
        tone: "rose",
    },
    {
        label: "Metadata Fisik",
        value: metrics.physicalArchiveCompleteness,
        caption: "Arsip dengan agenda dan lokasi fisik",
        icon: FileCheck,
        tone: "emerald",
    },
    {
        label: "Arsip Akan Retensi",
        value: metrics.retentionSoon,
        caption: "Jatuh tempo dalam 6 bulan",
        icon: FileClock,
        tone: "amber",
    },
    {
        label: "Peminjaman Aktif",
        value: metrics.activeLoans,
        caption: "Dipinjam atau terlambat",
        icon: Clock3,
        tone: "sky",
    },
    {
        label: "Disposisi Pending",
        value: metrics.pendingDisposisi,
        caption: "Menunggu persetujuan atau penerusan",
        icon: Clock3,
        tone: "amber",
    },
    {
        label: "Disposisi Diproses",
        value: metrics.diprosesDisposisi,
        caption: "Dalam penanganan unit tujuan",
        icon: TrendingUp,
        tone: "sky",
    },
    {
        label: "Disposisi Terlambat",
        value: metrics.overdueDisposisi,
        caption: "Disposisi melewati SLA",
        icon: ShieldCheck,
        tone: "rose",
    },
    {
        label: "Disposisi Selesai",
        value: metrics.selesaiDisposisi,
        caption: "Workflow disposisi lengkap",
        icon: CheckCircle2,
        tone: "emerald",
    },
    {
        label: "Indexed Documents",
        value: metrics.indexedDocuments,
        caption: "Dokumen tersinkron ke index",
        icon: ListChecks,
        tone: "teal",
    },
    {
        label: "OCR Completed",
        value: metrics.ocrCompleted,
        caption: "File selesai diekstraksi",
        icon: FileCheck,
        tone: "emerald",
    },
    {
        label: "OCR Failed",
        value: metrics.ocrFailed,
        caption: "File perlu diproses ulang",
        icon: FileClock,
        tone: "rose",
    },
    {
        label: "Search Hari Ini",
        value: metrics.searchesToday,
        caption: "Aktivitas pencarian hari ini",
        icon: Search,
        tone: "sky",
    },
    {
        label: "Top Keyword",
        value: metrics.topKeyword,
        caption: "Term paling sering dicari",
        icon: Search,
        tone: "slate",
    },
    {
        label: "Avg Search Time",
        value: `${metrics.averageSearchTime} ms`,
        caption: "Rata-rata durasi query",
        icon: TrendingUp,
        tone: "amber",
    },
].filter((card) => card.visible !== false);
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #breadcrumb>Dashboard</template>

        <template #header>
            <div
                class="flex flex-col justify-between gap-4 md:flex-row md:items-end"
            >
                <div>
                    <h1
                        class="text-2xl font-semibold tracking-normal text-[#1E293B]"
                    >
                        Dashboard SIADILA
                    </h1>
                    <p class="mt-1 text-sm text-[#64748B]">
                        Ringkasan foundation, master data, dan arsip dinamis
                        SIADILA.
                    </p>
                </div>

                <Link
                    v-if="$page.props.auth.permissions.includes('arsip.create')"
                    :href="route('arsip-dinamis.create')"
                    class="inline-flex items-center justify-center rounded-xl bg-[#0B6E4F] px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[#095A41]"
                >
                    Tambah Arsip
                </Link>
            </div>
        </template>

        <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <article
                v-for="card in cards(metrics)"
                :key="card.label"
                class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
            >
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <p class="text-sm font-medium text-[#64748B]">
                            {{ card.label }}
                        </p>
                        <p
                            class="mt-2 text-3xl font-semibold tracking-normal text-[#1E293B]"
                        >
                            {{ card.value }}
                        </p>
                    </div>
                    <div
                        class="grid h-12 w-12 place-items-center rounded-2xl bg-emerald-50 text-[#0B6E4F]"
                    >
                        <component :is="card.icon" class="h-6 w-6" />
                    </div>
                </div>
                <p class="mt-4 text-sm text-[#64748B]">
                    {{ card.caption }}
                </p>
            </article>
        </section>

        <section class="mt-6 grid gap-5 xl:grid-cols-3">
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-[#1E293B]">Arsip per Kategori</h2>
                <div class="mt-4 space-y-3">
                    <div v-for="item in metrics.archivesByCategory" :key="item.label" class="space-y-1">
                        <div class="flex justify-between gap-3 text-sm">
                            <span class="font-medium text-slate-600">{{ item.label }}</span>
                            <span class="font-semibold text-[#0B6E4F]">{{ item.total }}</span>
                        </div>
                        <div class="h-2 rounded-full bg-slate-100">
                            <div class="h-2 rounded-full bg-[#2BB673]" :style="{ width: `${Math.min(100, item.total * 8)}%` }"></div>
                        </div>
                    </div>
                    <p v-if="!metrics.archivesByCategory?.length" class="text-sm text-slate-500">Belum ada data kategori.</p>
                </div>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-[#1E293B]">Arsip per Unit</h2>
                <div class="mt-4 space-y-3">
                    <div v-for="item in metrics.archivesByUnit" :key="item.label" class="flex items-center justify-between gap-4 rounded-xl bg-slate-50 px-3 py-2">
                        <span class="truncate text-sm font-medium text-slate-600">{{ item.label }}</span>
                        <span class="text-sm font-semibold text-[#0B6E4F]">{{ item.total }}</span>
                    </div>
                    <p v-if="!metrics.archivesByUnit?.length" class="text-sm text-slate-500">Belum ada data unit.</p>
                </div>
            </article>

            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-[#1E293B]">Aktivitas Terbaru</h2>
                <div class="mt-4 space-y-3">
                    <div v-for="activity in metrics.recentActivities" :key="`${activity.log_name}-${activity.created_at}-${activity.description}`" class="border-b border-slate-100 pb-3 last:border-b-0 last:pb-0">
                        <div class="text-sm font-medium text-slate-700">{{ activity.description }}</div>
                        <div class="mt-1 text-xs text-slate-500">{{ activity.log_name }} · {{ activity.created_at }}</div>
                    </div>
                    <p v-if="!metrics.recentActivities?.length" class="text-sm text-slate-500">Belum ada aktivitas terbaru.</p>
                </div>
            </article>
        </section>
    </AuthenticatedLayout>
</template>
