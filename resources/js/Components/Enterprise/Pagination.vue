<script setup>
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    links: {
        type: Array,
        required: true,
    },
});

const normalizeLabel = (label) => String(label)
    .replace('&laquo; Previous', 'Sebelumnya')
    .replace('Next &raquo;', 'Berikutnya')
    .replace('&laquo;', 'Sebelumnya')
    .replace('&raquo;', 'Berikutnya');

const previousLink = computed(() => props.links[0] ?? null);
const nextLink = computed(() => props.links[props.links.length - 1] ?? null);
const pageLinks = computed(() => props.links.slice(1, -1).map((link) => ({
    ...link,
    label: normalizeLabel(link.label),
})));
</script>

<template>
    <nav
        v-if="links.length > 3"
        class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row sm:items-center sm:justify-end"
        aria-label="Pagination"
    >
        <div class="grid grid-cols-2 gap-2 sm:hidden">
            <Link
                v-if="previousLink?.url"
                :href="previousLink.url"
                preserve-scroll
                class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-200 bg-white px-3 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50"
            >
                Sebelumnya
            </Link>
            <span
                v-else
                class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-100 bg-slate-50 px-3 text-sm font-semibold text-slate-400"
            >
                Sebelumnya
            </span>

            <Link
                v-if="nextLink?.url"
                :href="nextLink.url"
                preserve-scroll
                class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-200 bg-white px-3 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50"
            >
                Berikutnya
            </Link>
            <span
                v-else
                class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-100 bg-slate-50 px-3 text-sm font-semibold text-slate-400"
            >
                Berikutnya
            </span>
        </div>

        <div class="hidden flex-wrap items-center justify-end gap-2 sm:flex">
            <Link
                v-if="previousLink?.url"
                :href="previousLink.url"
                preserve-scroll
                class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-200 bg-white px-3 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50"
            >
                Sebelumnya
            </Link>
            <span
                v-else
                class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-100 bg-slate-50 px-3 text-sm font-semibold text-slate-400"
            >
                Sebelumnya
            </span>

            <template v-for="link in pageLinks" :key="link.label">
                <Link
                    v-if="link.url"
                    :href="link.url"
                    preserve-scroll
                    class="inline-flex h-10 min-w-10 items-center justify-center rounded-xl border px-3 text-sm font-semibold transition"
                    :class="link.active
                        ? 'border-[#0B6E4F] bg-[#0B6E4F] text-white shadow-sm'
                        : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'"
                    :aria-current="link.active ? 'page' : undefined"
                >
                    {{ link.label }}
                </Link>
                <span
                    v-else
                    class="inline-flex h-10 min-w-10 items-center justify-center rounded-xl border border-slate-100 bg-slate-50 px-3 text-sm font-semibold text-slate-400"
                >
                    {{ link.label }}
                </span>
            </template>

            <Link
                v-if="nextLink?.url"
                :href="nextLink.url"
                preserve-scroll
                class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-200 bg-white px-3 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50"
            >
                Berikutnya
            </Link>
            <span
                v-else
                class="inline-flex h-10 items-center justify-center rounded-xl border border-slate-100 bg-slate-50 px-3 text-sm font-semibold text-slate-400"
            >
                Berikutnya
            </span>
        </div>
    </nav>
</template>
