<script setup>
import InputError from '@/Components/InputError.vue';
import { Link } from '@inertiajs/vue3';

defineProps({
    form: {
        type: Object,
        required: true,
    },
    roles: {
        type: Array,
        required: true,
    },
    units: {
        type: Array,
        required: true,
    },
    statuses: {
        type: Array,
        required: true,
    },
    submitLabel: {
        type: String,
        default: 'Simpan',
    },
    passwordRequired: {
        type: Boolean,
        default: true,
    },
});

</script>

<template>
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label class="text-sm font-semibold text-[#1E293B]">Nama</label>
                <input
                    v-model="form.name"
                    type="text"
                    placeholder="Contoh: Pak Lis"
                    class="mt-2 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"
                    autocomplete="name"
                />
                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <div>
                <label class="text-sm font-semibold text-[#1E293B]">Email</label>
                <input
                    v-model="form.email"
                    type="email"
                    placeholder="Contoh: arsiparis@siadila.test"
                    class="mt-2 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"
                    autocomplete="email"
                />
                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div>
                <label class="text-sm font-semibold text-[#1E293B]">Unit Kerja</label>
                <select
                    v-model="form.unit_id"
                    class="mt-2 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"
                >
                    <option :value="null">Tanpa unit</option>
                    <option v-for="unit in units" :key="unit.value" :value="unit.value">
                        {{ unit.label }}
                    </option>
                </select>
                <InputError class="mt-2" :message="form.errors.unit_id" />
            </div>

            <div>
                <label class="text-sm font-semibold text-[#1E293B]">Status</label>
                <select
                    v-model="form.status"
                    class="mt-2 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"
                >
                    <option v-for="status in statuses" :key="status.value" :value="status.value">
                        {{ status.label }}
                    </option>
                </select>
                <InputError class="mt-2" :message="form.errors.status" />
            </div>

            <div>
                <label class="text-sm font-semibold text-[#1E293B]">
                    Password
                    <span v-if="!passwordRequired" class="font-normal text-[#64748B]">(opsional)</span>
                </label>
                <input
                    v-model="form.password"
                    type="password"
                    placeholder="Minimal 8 karakter"
                    class="mt-2 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"
                    autocomplete="new-password"
                />
                <InputError class="mt-2" :message="form.errors.password" />
            </div>

            <div>
                <label class="text-sm font-semibold text-[#1E293B]">Konfirmasi Password</label>
                <input
                    v-model="form.password_confirmation"
                    type="password"
                    placeholder="Ulangi password"
                    class="mt-2 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"
                    autocomplete="new-password"
                />
                <InputError class="mt-2" :message="form.errors.password_confirmation" />
            </div>
        </div>

        <div class="mt-6">
            <label class="text-sm font-semibold text-[#1E293B]">Role Utama</label>
            <div class="mt-3 flex flex-wrap gap-2">
                <label
                    v-for="role in roles"
                    :key="role.value"
                    class="inline-flex cursor-pointer items-center gap-2 rounded-xl border px-3 py-2 text-sm font-medium transition"
                    :class="form.role === role.value
                        ? 'border-[#0B6E4F] bg-emerald-50 text-[#0B6E4F]'
                        : 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50'"
                >
                    <input v-model="form.role" type="radio" :value="role.value" class="border-slate-300 text-[#0B6E4F] focus:ring-[#0B6E4F]" />
                    {{ role.label }}
                </label>
            </div>
            <p class="mt-2 text-xs text-[#64748B]">Satu user hanya boleh memiliki satu role utama.</p>
            <InputError class="mt-2" :message="form.errors.role || form.errors.roles" />
        </div>

        <div class="mt-8 flex items-center justify-end gap-3 border-t border-slate-100 pt-5">
            <Link
                :href="route('users.index')"
                title="Batalkan perubahan dan kembali ke User Management"
                aria-label="Batalkan perubahan dan kembali ke User Management"
                class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50"
            >
                Batal
            </Link>
            <button
                type="submit"
                title="Simpan data user dan role utama"
                aria-label="Simpan data user dan role utama"
                class="rounded-xl bg-[#0B6E4F] px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[#095A41] disabled:opacity-60"
                :disabled="form.processing"
            >
                {{ submitLabel }}
            </button>
        </div>
    </div>
</template>
