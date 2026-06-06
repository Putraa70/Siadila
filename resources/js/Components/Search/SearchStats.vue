<script setup>
defineProps({
    stats: { type: Object, required: true },
});
</script>

<template>
    <section class="grid gap-3 md:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="text-sm text-[#64748B]">Keyword</div>
            <div class="mt-2 truncate text-xl font-semibold text-[#1E293B]">
                {{ stats.keyword || "-" }}
            </div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="text-sm text-[#64748B]">Jumlah Hasil</div>
            <div class="mt-2 text-xl font-semibold text-[#1E293B]">
                {{ stats.result_count ?? 0 }}
            </div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="text-sm text-[#64748B]">Durasi Query</div>
            <div class="mt-2 text-xl font-semibold text-[#1E293B]">
                {{ stats.duration_ms ?? 0 }} ms
            </div>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
            <div class="text-sm text-[#64748B]">Engine</div>
            <div class="mt-2 text-xl font-semibold capitalize text-[#1E293B]">
                {{ stats.engine ?? "database" }}
            </div>
        </div>
    </section>
</template>
