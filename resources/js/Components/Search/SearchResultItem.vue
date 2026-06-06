<script setup>
import { Link } from "@inertiajs/vue3";
import { ArrowRight, FileText } from "@lucide/vue";

defineProps({
    item: { type: Object, required: true },
});
</script>

<template>
    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-start">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <FileText class="h-5 w-5 text-[#0B6E4F]" />
                    <h2 class="truncate text-lg font-semibold text-[#1E293B]">
                        {{ item.judul }}
                    </h2>
                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">
                        {{ item.tipe_arsip }}
                    </span>
                </div>
                <p class="mt-1 text-sm font-medium text-[#0B6E4F]">
                    {{ item.nomor_arsip }}
                </p>
                <p class="mt-3 text-sm leading-6 text-[#64748B]">
                    {{ item.perihal ?? item.deskripsi ?? "Tanpa perihal" }}
                </p>
                <div class="mt-3 flex flex-wrap gap-2 text-xs text-[#64748B]">
                    <span>{{ item.unit?.nama ?? "-" }}</span>
                    <span>·</span>
                    <span>{{ item.klasifikasi_arsip?.nama ?? "-" }}</span>
                    <span>·</span>
                    <span>{{ item.status_arsip }}</span>
                    <span>·</span>
                    <span>{{ item.tanggal_surat ?? item.created_at }}</span>
                </div>
            </div>
            <Link
                :href="route('search.open', item.id)"
                class="inline-flex shrink-0 items-center gap-2 rounded-xl border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
            >
                Buka
                <ArrowRight class="h-4 w-4" />
            </Link>
        </div>
    </article>
</template>
