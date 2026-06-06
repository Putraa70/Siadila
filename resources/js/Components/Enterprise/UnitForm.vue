<script setup>
import InputError from '@/Components/InputError.vue';
import { Link } from '@inertiajs/vue3';

defineProps({
    form: Object,
    parents: Array,
    statuses: Array,
    types: Array,
    submitLabel: String,
});
</script>

<template>
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label class="text-sm font-semibold text-[#1E293B]">Kode</label>
                <input v-model="form.kode" placeholder="Contoh: FK-AKD" class="mt-2 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                <InputError class="mt-2" :message="form.errors.kode" />
            </div>
            <div>
                <label class="text-sm font-semibold text-[#1E293B]">Nama</label>
                <input v-model="form.nama" placeholder="Contoh: Akademik Fakultas Kedokteran" class="mt-2 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                <InputError class="mt-2" :message="form.errors.nama" />
            </div>
            <div>
                <label class="text-sm font-semibold text-[#1E293B]">Parent Unit</label>
                <select v-model="form.parent_id" class="mt-2 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]">
                    <option :value="null">Root unit</option>
                    <option v-for="parent in parents" :key="parent.value" :value="parent.value">{{ parent.label }}</option>
                </select>
                <InputError class="mt-2" :message="form.errors.parent_id" />
            </div>
            <div>
                <label class="text-sm font-semibold text-[#1E293B]">Tipe</label>
                <select v-model="form.tipe" class="mt-2 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]">
                    <option v-for="type in types" :key="type.value" :value="type.value">{{ type.label }}</option>
                </select>
                <InputError class="mt-2" :message="form.errors.tipe" />
            </div>
            <div>
                <label class="text-sm font-semibold text-[#1E293B]">Status</label>
                <select v-model="form.status" class="mt-2 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]">
                    <option v-for="status in statuses" :key="status.value" :value="status.value">{{ status.label }}</option>
                </select>
                <InputError class="mt-2" :message="form.errors.status" />
            </div>
            <div class="md:col-span-2">
                <label class="text-sm font-semibold text-[#1E293B]">Alamat</label>
                <textarea v-model="form.alamat" rows="4" placeholder="Alamat kantor/unit kerja" class="mt-2 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                <InputError class="mt-2" :message="form.errors.alamat" />
            </div>
        </div>
        <div class="mt-8 flex justify-end gap-3 border-t border-slate-100 pt-5">
            <Link :href="route('units.index')" title="Batalkan perubahan dan kembali ke daftar unit kerja" aria-label="Batalkan perubahan dan kembali ke daftar unit kerja" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</Link>
            <button :disabled="form.processing" title="Simpan data unit kerja" aria-label="Simpan data unit kerja" class="rounded-xl bg-[#0B6E4F] px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[#095A41] disabled:opacity-60">{{ submitLabel }}</button>
        </div>
    </div>
</template>
