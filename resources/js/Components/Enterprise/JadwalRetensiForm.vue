<script setup>
import InputError from '@/Components/InputError.vue';
import { Link } from '@inertiajs/vue3';

defineProps({
    form: Object,
    statuses: Array,
    nasibAkhirOptions: Array,
    submitLabel: String,
});
</script>

<template>
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label class="text-sm font-semibold text-[#1E293B]">Kode</label>
                <input v-model="form.kode" placeholder="Contoh: JRA-AKD" class="mt-2 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                <InputError class="mt-2" :message="form.errors.kode" />
            </div>
            <div>
                <label class="text-sm font-semibold text-[#1E293B]">Nama</label>
                <input v-model="form.nama" placeholder="Contoh: Arsip Akademik" class="mt-2 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                <InputError class="mt-2" :message="form.errors.nama" />
            </div>
            <div>
                <label class="text-sm font-semibold text-[#1E293B]">Retensi Aktif (tahun)</label>
                <input v-model="form.retensi_aktif_tahun" type="number" min="0" placeholder="Contoh: 5" class="mt-2 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                <InputError class="mt-2" :message="form.errors.retensi_aktif_tahun" />
            </div>
            <div>
                <label class="text-sm font-semibold text-[#1E293B]">Retensi Inaktif (tahun)</label>
                <input v-model="form.retensi_inaktif_tahun" type="number" min="0" placeholder="Contoh: 5" class="mt-2 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                <InputError class="mt-2" :message="form.errors.retensi_inaktif_tahun" />
            </div>
            <div>
                <label class="text-sm font-semibold text-[#1E293B]">Nasib Akhir</label>
                <select v-model="form.nasib_akhir" class="mt-2 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]">
                    <option v-for="option in nasibAkhirOptions" :key="option.value" :value="option.value">{{ option.label }}</option>
                </select>
                <InputError class="mt-2" :message="form.errors.nasib_akhir" />
            </div>
            <div>
                <label class="text-sm font-semibold text-[#1E293B]">Status</label>
                <select v-model="form.status" class="mt-2 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]">
                    <option v-for="status in statuses" :key="status.value" :value="status.value">{{ status.label }}</option>
                </select>
                <InputError class="mt-2" :message="form.errors.status" />
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-semibold text-[#1E293B]">Dasar Hukum</label>
                <textarea v-model="form.dasar_hukum" rows="3" placeholder="Contoh: Peraturan ANRI atau kebijakan fakultas terkait" class="mt-2 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                <InputError class="mt-2" :message="form.errors.dasar_hukum" />
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-semibold text-[#1E293B]">Keterangan</label>
                <textarea v-model="form.keterangan" rows="3" placeholder="Catatan tambahan terkait retensi arsip" class="mt-2 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                <InputError class="mt-2" :message="form.errors.keterangan" />
            </div>
        </div>
        <div class="mt-8 flex justify-end gap-3 border-t border-slate-100 pt-5">
            <Link :href="route('jadwal-retensis.index')" title="Batalkan perubahan dan kembali ke daftar JRA" aria-label="Batalkan perubahan dan kembali ke daftar JRA" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</Link>
            <button :disabled="form.processing" title="Simpan jadwal retensi arsip" aria-label="Simpan jadwal retensi arsip" class="rounded-xl bg-[#0B6E4F] px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[#095A41] disabled:opacity-60">{{ submitLabel }}</button>
        </div>
    </div>
</template>
