<script setup>
import { computed } from "vue";

const props = defineProps({
    title: { type: String, required: true },
    type: { type: String, default: "bar" },
    items: { type: Array, default: () => [] },
});

const normalized = computed(() =>
    (props.items ?? []).map((item) => ({
        label: String(item.label ?? "-"),
        value: Number(item.value ?? 0),
    })),
);

const maxValue = computed(() =>
    Math.max(...normalized.value.map((item) => item.value), 1),
);

const linePoints = computed(() => {
    if (normalized.value.length === 0) return "";

    return normalized.value
        .map((item, index) => {
            const x =
                normalized.value.length === 1
                    ? 50
                    : (index / (normalized.value.length - 1)) * 100;
            const y = 100 - (item.value / maxValue.value) * 85;

            return `${x},${y}`;
        })
        .join(" ");
});
</script>

<template>
    <section class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm">
        <div class="mb-4 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-slate-900">{{ title }}</h3>
            <span class="text-xs uppercase text-slate-400">{{ type }}</span>
        </div>

        <div v-if="normalized.length === 0" class="py-10 text-center text-sm text-slate-500">
            Belum ada data.
        </div>

        <div v-else-if="type === 'line' || type === 'area'" class="h-56">
            <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="h-full w-full">
                <polyline
                    v-if="type === 'area'"
                    :points="`0,100 ${linePoints} 100,100`"
                    fill="rgba(43, 182, 115, 0.14)"
                    stroke="none"
                />
                <polyline
                    :points="linePoints"
                    fill="none"
                    stroke="#0B6E4F"
                    stroke-width="2.5"
                    vector-effect="non-scaling-stroke"
                />
            </svg>
            <div class="mt-3 grid grid-cols-3 gap-2 text-xs text-slate-500">
                <span v-for="item in normalized.slice(0, 6)" :key="item.label">
                    {{ item.label }}: {{ item.value }}
                </span>
            </div>
        </div>

        <div v-else-if="type === 'pie'" class="grid gap-3">
            <div
                v-for="(item, index) in normalized.slice(0, 8)"
                :key="item.label"
                class="grid grid-cols-[1fr_auto] items-center gap-3 text-sm"
            >
                <div class="flex items-center gap-2 truncate">
                    <span
                        class="h-3 w-3 rounded-full"
                        :class="index % 3 === 0 ? 'bg-[#0B6E4F]' : index % 3 === 1 ? 'bg-[#1F8A70]' : 'bg-[#2BB673]'"
                    />
                    <span class="truncate text-slate-600">{{ item.label }}</span>
                </div>
                <span class="font-semibold text-slate-900">{{ item.value }}</span>
            </div>
        </div>

        <div v-else class="space-y-3">
            <div v-for="item in normalized.slice(0, 10)" :key="item.label">
                <div class="mb-1 flex justify-between text-xs text-slate-500">
                    <span class="truncate">{{ item.label }}</span>
                    <span>{{ item.value }}</span>
                </div>
                <div class="h-2 rounded-full bg-slate-100">
                    <div
                        class="h-2 rounded-full bg-[#0B6E4F]"
                        :style="{ width: `${Math.max((item.value / maxValue) * 100, 4)}%` }"
                    />
                </div>
            </div>
        </div>
    </section>
</template>
