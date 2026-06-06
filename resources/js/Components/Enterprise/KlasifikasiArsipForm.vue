<script setup>
import InputError from '@/Components/InputError.vue';
import { Link } from '@inertiajs/vue3';

defineProps({
    form: Object,
    parents: Array,
    jadwalRetensis: Array,
    statuses: Array,
    submitLabel: String,
});
</script>

<template>
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label class="text-sm font-semibold text-[#1E293B]">Kode</label>
                <input v-model="form.kode" placeholder="Contoh: AKD-001" class="mt-2 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                <InputError class="mt-2" :message="form.errors.kode" />
            </div>
            <div>
                <label class="text-sm font-semibold text-[#1E293B]">Nama</label>
                <input v-model="form.nama" placeholder="Contoh: Akademik" class="mt-2 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                <InputError class="mt-2" :message="form.errors.nama" />
            </div>
            <div>
                <label class="text-sm font-semibold text-[#1E293B]">Parent Klasifikasi</label>
                <select v-model="form.parent_id" class="mt-2 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]">
                    <option :value="null">Root klasifikasi</option>
                    <option v-for="parent in parents" :key="parent.value" :value="parent.value">{{ parent.label }}</option>
                </select>
                <InputError class="mt-2" :message="form.errors.parent_id" />
            </div>
            <div>
                <label class="text-sm font-semibold text-[#1E293B]">Jadwal Retensi</label>
                <select v-model="form.jadwal_retensi_id" class="mt-2 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]">
                    <option :value="null" disabled>Pilih JRA</option>
                    <option v-for="jra in jadwalRetensis" :key="jra.value" :value="jra.value">
                        {{ jra.label }} - {{ jra.retensi }} - {{ jra.nasib_akhir }}
                    </option>
                </select>
                <InputError class="mt-2" :message="form.errors.jadwal_retensi_id" />
            </div>
            <div>
                <label class="text-sm font-semibold text-[#1E293B]">Status</label>
                <select v-model="form.status" class="mt-2 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]">
                    <option v-for="status in statuses" :key="status.value" :value="status.value">{{ status.label }}</option>
                </select>
                <InputError class="mt-2" :message="form.errors.status" />
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-semibold text-[#1E293B]">Deskripsi</label>
                <textarea v-model="form.deskripsi" rows="4" placeholder="Deskripsi singkat klasifikasi arsip" class="mt-2 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                <InputError class="mt-2" :message="form.errors.deskripsi" />
            </div>
        </div>
        <div class="mt-8 flex justify-end gap-3 border-t border-slate-100 pt-5">
            <Link :href="route('klasifikasi-arsips.index')" title="Batalkan perubahan dan kembali ke daftar klasifikasi" aria-label="Batalkan perubahan dan kembali ke daftar klasifikasi" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</Link>
            <button :disabled="form.processing" title="Simpan data klasifikasi arsip" aria-label="Simpan data klasifikasi arsip" class="rounded-xl bg-[#0B6E4F] px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[#095A41] disabled:opacity-60">{{ submitLabel }}</button>
        </div>
    </div>
</template>
