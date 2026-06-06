<script setup>
import { ref, watch } from "vue";

const model = defineModel({ type: Object, required: true });

defineProps({
    units: { type: Array, default: () => [] },
    klasifikasis: { type: Array, default: () => [] },
    options: { type: Object, default: () => ({}) },
});

const emit = defineEmits(["submit"]);

const suggestions = ref([]);
let timeoutId = null;

watch(
    () => model.value.keyword,
    (keyword) => {
        clearTimeout(timeoutId);
        suggestions.value = [];

        if (!keyword || keyword.length < 2) {
            return;
        }

        timeoutId = setTimeout(async () => {
            const response = await fetch(
                route("search.suggest", { keyword }),
                { headers: { Accept: "application/json" } },
            );

            if (response.ok) {
                const payload = await response.json();
                suggestions.value = payload.data ?? [];
            }
        }, 250);
    },
);

const applySuggestion = (item) => {
    model.value.keyword = item.judul ?? item.nomor_arsip;
    suggestions.value = [];
};
</script>

<template>
    <form
        class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm"
        @submit.prevent="emit('submit')"
    >
        <div class="grid gap-3 lg:grid-cols-[1fr_160px_220px_140px_150px_130px_130px]">
            <div class="relative">
                <input
                    v-model="model.keyword"
                    type="search"
                    placeholder="Cari nomor, judul, perihal, pengirim, penerima"
                    class="w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"
                />
                <div
                    v-if="suggestions.length > 0"
                    class="absolute z-20 mt-2 w-full overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg"
                >
                    <button
                        v-for="item in suggestions"
                        :key="item.id"
                        type="button"
                        class="block w-full px-4 py-3 text-left text-sm hover:bg-emerald-50"
                        @click="applySuggestion(item)"
                    >
                        <span class="font-semibold text-[#1E293B]">
                            {{ item.nomor_arsip }}
                        </span>
                        <span class="ml-2 text-[#64748B]">{{ item.judul }}</span>
                    </button>
                </div>
            </div>
            <select
                v-model="model.unit_id"
                class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"
            >
                <option value="">Semua unit</option>
                <option v-for="unit in units" :key="unit.value" :value="unit.value">
                    {{ unit.label }}
                </option>
            </select>
            <select
                v-model="model.klasifikasi_arsip_id"
                class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"
            >
                <option value="">Semua klasifikasi</option>
                <option
                    v-for="klasifikasi in klasifikasis"
                    :key="klasifikasi.value"
                    :value="klasifikasi.value"
                >
                    {{ klasifikasi.label }}
                </option>
            </select>
            <input
                v-model="model.tahun"
                type="number"
                placeholder="Tahun"
                class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"
            />
            <select
                v-model="model.status_arsip"
                class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"
            >
                <option value="">Semua status</option>
                <option v-for="status in options.statuses" :key="status.value" :value="status.value">
                    {{ status.label }}
                </option>
            </select>
            <select
                v-model="model.tipe_arsip"
                class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"
            >
                <option value="">Semua tipe</option>
                <option v-for="type in options.types" :key="type.value" :value="type.value">
                    {{ type.label }}
                </option>
            </select>
            <select
                v-model="model.sort"
                class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"
            >
                <option v-for="sort in options.sorts" :key="sort.value" :value="sort.value">
                    {{ sort.label }}
                </option>
            </select>
        </div>
        <div class="mt-4 flex justify-end">
            <button
                type="submit"
                class="rounded-xl bg-[#0B6E4F] px-5 py-2 text-sm font-semibold text-white hover:bg-[#095A41]"
            >
                Cari
            </button>
        </div>
    </form>
</template>
