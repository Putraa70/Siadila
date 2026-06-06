<script setup>
import Dropdown from "@/Components/Dropdown.vue";
import DropdownLink from "@/Components/DropdownLink.vue";
import { Link, router, usePage } from "@inertiajs/vue3";
import {
    Archive,
    AreaChart,
    Bell,
    CalendarClock,
    ChevronRight,
    ClipboardList,
    FileBarChart,
    FolderArchive,
    LayoutDashboard,
    Menu,
    Search,
    Send,
    Settings,
    ShieldCheck,
    Siren,
    Tags,
    Users,
    X,
} from "@lucide/vue";
import { computed, ref } from "vue";

const page = usePage();
const sidebarOpen = ref(false);
const topbarKeyword = ref("");

const user = computed(() => page.props.auth.user);
const permissions = computed(() => page.props.auth.permissions ?? []);
const roles = computed(() => page.props.auth.roles ?? []);
const currentCategory = computed(() =>
    new URLSearchParams((page.url ?? "").split("?")[1] ?? "").get(
        "kategori_arsip",
    ),
);

const hasRole = (...allowedRoles) =>
    allowedRoles.some((role) => roles.value.includes(role));
const can = (permission) =>
    hasRole("Super Admin") || permissions.value.includes(permission);
const canForRole = (permission, allowedRoles) =>
    can(permission) && hasRole(...allowedRoles);
const submitTopbarSearch = () => {
    const keyword = topbarKeyword.value.trim();

    if (!keyword || !can("search.view")) {
        return;
    }

    router.get(route("search.results"), {
        keyword,
        sort: "relevance",
    });
};
const isActive = (item) => {
    if (item.category) {
        return route().current(item.routeName) && currentCategory.value === item.category;
    }

    if (item.routeName === "arsip-dinamis.*") {
        return route().current(item.routeName) && !currentCategory.value;
    }

    return route().current(item.routeName);
};

const navigationGroups = computed(() => [
    {
        label: "MASTER DATA",
        items: [
            {
                label: "Unit Kerja",
                routeName: "units.*",
                href: route("units.index"),
                icon: FolderArchive,
                visible: canForRole("unit.view", ["Super Admin"]),
            },
            {
                label: "Klasifikasi Arsip",
                routeName: "klasifikasi-arsips.*",
                href: route("klasifikasi-arsips.index"),
                icon: Tags,
                visible: canForRole("klasifikasi.view", ["Super Admin"]),
            },
            {
                label: "Jadwal Retensi",
                routeName: "jadwal-retensis.*",
                href: route("jadwal-retensis.index"),
                icon: CalendarClock,
                visible: canForRole("jra.view", ["Super Admin"]),
            },
        ],
    },
    {
        label: "ARSIP",
        items: [
            {
                label: "Arsip Dinamis",
                routeName: "arsip-dinamis.*",
                href: route("arsip-dinamis.index"),
                icon: Archive,
                visible: canForRole("arsip.view", [
                    "Super Admin",
                    "Arsiparis",
                    "Pimpinan",
                    "Admin Unit",
                ]),
            },
            {
                label: "Arsip Statis",
                routeName: "arsip-statis.*",
                href: route("arsip-statis.index"),
                icon: FolderArchive,
                visible: canForRole("arsipstatis.view", [
                    "Super Admin",
                    "Arsiparis",
                    "Pimpinan",
                ]),
            },
            {
                label: "Arsip Vital",
                routeName: "arsip-vital.*",
                href: route("arsip-vital.index"),
                icon: Siren,
                visible:
                    (can("arsipvital.view") || can("arsipvital.request")) &&
                    hasRole("Super Admin", "Arsiparis", "Pimpinan"),
            },
            {
                label: "Search Center",
                routeName: "search.*",
                href: route("search.index"),
                icon: Search,
                visible: canForRole("search.view", [
                    "Super Admin",
                    "Arsiparis",
                    "Pimpinan",
                    "Admin Unit",
                    "User",
                ]),
            },
        ],
    },
    {
        label: "PROSES",
        items: [
            {
                label: "Disposisi",
                routeName: "disposisi.*",
                href: route("disposisi.index"),
                icon: Send,
                visible: canForRole("disposisi.view", [
                    "Super Admin",
                    "Arsiparis",
                    "Admin Unit",
                ]),
            },
            {
                label: "Disposisi Saya",
                routeName: "disposisi.my-task",
                href: route("disposisi.my-task"),
                icon: Send,
                visible: canForRole("disposisi.view", ["User"]),
            },
            {
                label: "Peminjaman",
                routeName: "peminjaman.*",
                href: route("peminjaman.index"),
                icon: ClipboardList,
                visible: canForRole("peminjaman.view", [
                    "Super Admin",
                    "Arsiparis",
                    "Admin Unit",
                ]),
            },
            {
                label: "Peminjaman Saya",
                routeName: "peminjaman.*",
                href: route("peminjaman.index"),
                icon: ClipboardList,
                visible: canForRole("peminjaman.view", ["User"]),
            },
            {
                label: "Retensi",
                routeName: "retensi.*",
                href: route("retensi.index"),
                icon: CalendarClock,
                visible: canForRole("retensi.view", ["Super Admin", "Arsiparis"]),
            },
            {
                label: "Pemusnahan",
                routeName: "pemusnahan.*",
                href: route("pemusnahan.index"),
                icon: ShieldCheck,
                visible: canForRole("pemusnahan.view", [
                    "Super Admin",
                    "Arsiparis",
                ]),
            },
        ],
    },
    {
        label: "MONITORING",
        items: [
            {
                label: "Dashboard",
                routeName: "dashboard",
                href: route("dashboard"),
                icon: LayoutDashboard,
                visible: canForRole("dashboard.view", [
                    "Super Admin",
                    "Arsiparis",
                    "Pimpinan",
                    "Admin Unit",
                    "User",
                ]),
            },
            {
                label: "Executive Dashboard",
                routeName: "executive.*",
                href: route("executive.dashboard"),
                icon: AreaChart,
                visible: canForRole("dashboard.view", ["Super Admin", "Arsiparis", "Pimpinan"]),
            },
            {
                label: "Analytics Center",
                routeName: "analytics.*",
                href: route("analytics.index"),
                icon: FileBarChart,
                visible: canForRole("analytics.view", ["Super Admin"]),
            },
            {
                label: "Audit Center",
                routeName: "audit.*",
                href: route("audit.index"),
                icon: ShieldCheck,
                visible: canForRole("audit.view", ["Super Admin"]),
            },
            {
                label: "Security Center",
                routeName: "security.*",
                href: route("security.dashboard"),
                icon: ShieldCheck,
                visible:
                    (can("arsipvital.view") || can("backup.view")) &&
                    hasRole("Super Admin", "Arsiparis"),
            },
            {
                label: "Monitoring Center",
                routeName: "monitoring.*",
                href: route("monitoring.index"),
                icon: ClipboardList,
                visible: canForRole("dashboard.view", ["Super Admin"]),
            },
            {
                label: "Report Center",
                routeName: "reports.*",
                href: route("reports.index"),
                icon: FileBarChart,
                visible: canForRole("report.view", [
                    "Super Admin",
                    "Arsiparis",
                    "Pimpinan",
                ]),
            },
        ],
    },
    {
        label: "SISTEM",
        items: [
            {
                label: "User Management",
                routeName: "users.*",
                href: route("users.index"),
                icon: Users,
                visible: canForRole("users.view", ["Super Admin"]),
            },
            {
                label: "Settings",
                routeName: "settings.*",
                href: "#",
                icon: Settings,
                visible: canForRole("settings.manage", ["Super Admin"]),
                disabled: true,
            },
        ],
    },
]);

const visibleGroups = computed(() =>
    navigationGroups.value
        .map((group) => ({
            ...group,
            items: group.items.filter((item) => item.visible),
        }))
        .filter((group) => group.items.length > 0),
);
</script>

<template>
    <div class="min-h-screen bg-[#F8FAFC] text-[#1E293B]">
        <aside
            class="fixed inset-y-0 left-0 z-40 w-72 border-r border-slate-200 bg-white transition-transform duration-200 lg:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <div class="flex h-full flex-col">
                <div
                    class="flex h-16 items-center justify-between border-b border-slate-100 px-5"
                >
                    <Link
                        :href="route('dashboard')"
                        class="flex items-center gap-3"
                    >
                        <div
                            class="grid h-10 w-10 place-items-center rounded-2xl bg-[#0B6E4F] text-sm font-bold text-white shadow-sm"
                        >
                            SD
                        </div>
                        <div>
                            <div
                                class="text-base font-semibold tracking-normal text-[#1E293B]"
                            >
                                SIADILA
                            </div>
                            <div class="text-xs text-[#64748B]">
                                Arsip Digital Enterprise
                            </div>
                        </div>
                    </Link>

                    <button
                        type="button"
                        class="rounded-xl p-2 text-slate-500 hover:bg-slate-100 lg:hidden"
                        @click="sidebarOpen = false"
                    >
                        <X class="h-5 w-5" />
                    </button>
                </div>

                <nav class="min-h-0 flex-1 space-y-5 overflow-y-auto px-3 py-5">
                    <section
                        v-for="group in visibleGroups"
                        :key="group.label"
                        class="space-y-1"
                    >
                        <div
                            class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400"
                        >
                            {{ group.label }}
                        </div>
                        <template v-for="item in group.items" :key="`${group.label}-${item.label}`">
                            <Link
                                v-if="!item.disabled"
                                :href="item.href"
                                class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition"
                                :class="
                                    isActive(item)
                                        ? 'bg-[#0B6E4F] text-white shadow-sm'
                                        : 'text-slate-600 hover:bg-emerald-50 hover:text-[#0B6E4F]'
                                "
                            >
                                <component :is="item.icon" class="h-5 w-5 shrink-0" />
                                <span>{{ item.label }}</span>
                            </Link>

                            <div
                                v-else
                                class="flex cursor-not-allowed items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-400"
                            >
                                <component :is="item.icon" class="h-5 w-5 shrink-0" />
                                <span>{{ item.label }}</span>
                            </div>
                        </template>
                    </section>
                </nav>

                <div class="border-t border-slate-100 p-4">
                    <div class="rounded-2xl bg-emerald-50 p-4">
                        <div class="text-sm font-semibold text-[#0B6E4F]">
                            SIADILA Enterprise
                        </div>
                        <p class="mt-1 text-xs leading-5 text-[#64748B]">
                            Foundation, master data, dan arsip dinamis siap
                            dikembangkan bertahap.
                        </p>
                    </div>
                </div>
            </div>
        </aside>

        <div class="lg:pl-72">
            <header
                class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur"
            >
                <div
                    class="flex h-16 items-center justify-between px-4 sm:px-6 lg:px-8"
                >
                    <div class="flex items-center gap-3">
                        <button
                            type="button"
                            class="rounded-xl p-2 text-slate-500 hover:bg-slate-100 lg:hidden"
                            @click="sidebarOpen = true"
                        >
                            <Menu class="h-5 w-5" />
                        </button>

                        <form
                            v-if="can('search.view')"
                            class="hidden items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-500 focus-within:border-[#0B6E4F] focus-within:bg-white md:flex md:w-96"
                            @submit.prevent="submitTopbarSearch"
                        >
                            <Search class="h-4 w-4" />
                            <input
                                v-model="topbarKeyword"
                                type="search"
                                class="min-w-0 flex-1 border-0 bg-transparent p-0 text-sm text-[#1E293B] placeholder:text-slate-400 focus:ring-0"
                                placeholder="Cari metadata arsip..."
                            />
                        </form>
                    </div>

                    <div class="flex items-center gap-3">
                        <button
                            type="button"
                            class="relative rounded-xl border border-slate-200 bg-white p-2 text-slate-500 shadow-sm hover:bg-slate-50"
                        >
                            <Bell class="h-5 w-5" />
                            <span
                                class="absolute right-2 top-2 h-2 w-2 rounded-full bg-[#2BB673]"
                            ></span>
                        </button>

                        <Dropdown align="right" width="48">
                            <template #trigger>
                                <button
                                    type="button"
                                    class="flex items-center gap-3 rounded-xl border border-slate-200 bg-white px-3 py-2 text-left shadow-sm hover:bg-slate-50"
                                >
                                    <div
                                        class="grid h-8 w-8 place-items-center rounded-xl bg-[#1F8A70] text-xs font-semibold text-white"
                                    >
                                        {{
                                            user?.name
                                                ?.slice(0, 2)
                                                .toUpperCase()
                                        }}
                                    </div>
                                    <div class="hidden sm:block">
                                        <div
                                            class="text-sm font-semibold text-[#1E293B]"
                                        >
                                            {{ user?.name }}
                                        </div>
                                        <div class="text-xs text-[#64748B]">
                                            {{
                                                page.props.auth.roles?.[0] ??
                                                "User"
                                            }}
                                        </div>
                                    </div>
                                </button>
                            </template>

                            <template #content>
                                <DropdownLink :href="route('profile.edit')">
                                    Profile
                                </DropdownLink>
                                <DropdownLink
                                    :href="route('logout')"
                                    method="post"
                                    as="button"
                                >
                                    Log Out
                                </DropdownLink>
                            </template>
                        </Dropdown>
                    </div>
                </div>
            </header>

            <main class="px-4 py-6 sm:px-6 lg:px-8">
                <div
                    v-if="$page.props.flash.success"
                    class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-[#0B6E4F]"
                >
                    {{ $page.props.flash.success }}
                </div>

                <div
                    v-if="$page.props.flash.error"
                    class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700"
                >
                    {{ $page.props.flash.error }}
                </div>

                <div class="mb-6">
                    <div class="flex items-center gap-2 text-sm text-[#64748B]">
                        <Link
                            :href="route('dashboard')"
                            class="hover:text-[#0B6E4F]"
                        >
                            SIADILA
                        </Link>
                        <ChevronRight class="h-4 w-4" />
                        <span>
                            <slot name="breadcrumb">Dashboard</slot>
                        </span>
                    </div>

                    <div v-if="$slots.header" class="mt-3">
                        <slot name="header" />
                    </div>
                </div>

                <slot />
            </main>
        </div>

        <div
            v-if="sidebarOpen"
            class="fixed inset-0 z-30 bg-slate-900/30 lg:hidden"
            @click="sidebarOpen = false"
        />
    </div>
</template>
