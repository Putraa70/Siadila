<script setup>
import { Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    item: { type: Object, default: null },
    units: { type: Array, required: true },
    klasifikasis: { type: Array, required: true },
    options: { type: Object, required: true },
    submitLabel: { type: String, default: 'Simpan Arsip' },
    routeBase: { type: String, default: 'arsip-dinamis' },
    defaultType: { type: String, default: 'DINAMIS' },
    cancelHref: { type: String, default: null },
});

const form = useForm({
    unit_id: props.item?.unit_id ?? '',
    klasifikasi_arsip_id: props.item?.klasifikasi_arsip_id ?? '',
    nomor_surat: props.item?.nomor_surat ?? '',
    nomor_agenda: props.item?.nomor_agenda ?? '',
    judul: props.item?.judul ?? '',
    perihal: props.item?.perihal ?? '',
    deskripsi: props.item?.deskripsi ?? '',
    tipe_arsip: props.item?.tipe_arsip ?? props.defaultType,
    kategori_arsip: props.item?.kategori_arsip ?? '',
    unit_pengolah: props.item?.unit_pengolah ?? '',
    penyimpan_arsip: props.item?.penyimpan_arsip ?? '',
    media_arsip: props.item?.media_arsip ?? 'FISIK_DAN_DIGITAL',
    jumlah_berkas: props.item?.jumlah_berkas ?? '',
    gedung: props.item?.gedung ?? '',
    ruangan: props.item?.ruangan ?? '',
    lemari: props.item?.lemari ?? '',
    rak: props.item?.rak ?? '',
    box: props.item?.box ?? '',
    folder: props.item?.folder ?? '',
    lokasi_fisik: props.item?.lokasi_fisik ?? '',
    status_arsip: props.item?.status_arsip ?? 'DRAFT',
    tanggal_surat: props.item?.tanggal_surat?.slice?.(0, 10) ?? '',
    tanggal_terima: props.item?.tanggal_terima?.slice?.(0, 10) ?? '',
    pengirim: props.item?.pengirim ?? '',
    penerima: props.item?.penerima ?? '',
    tingkat_akses: props.item?.tingkat_akses ?? 'INTERNAL',
    file: null,
    change_note: 'Berkas awal arsip',
    is_primary: true,
});

const selectedKlasifikasi = computed(() => props.klasifikasis.find((item) => item.value === form.klasifikasi_arsip_id));

const submit = () => {
    if (props.item?.id) {
        form.put(route(`${props.routeBase}.update`, props.item.id), {
            forceFormData: true,
        });
        return;
    }

    form.post(route(`${props.routeBase}.store`), {
        forceFormData: true,
    });
};
</script>

<template>
    <form class="space-y-5" @submit.prevent="submit">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="grid gap-4 lg:grid-cols-2">
                <div>
                    <label class="text-sm font-semibold text-[#1E293B]">Unit Kerja</label>
                    <select v-model="form.unit_id" class="mt-1 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]">
                        <option value="">Pilih unit</option>
                        <option v-for="unit in units" :key="unit.value" :value="unit.value">{{ unit.label }}</option>
                    </select>
                    <p v-if="form.errors.unit_id" class="mt-1 text-sm text-red-600">{{ form.errors.unit_id }}</p>
                </div>

                <div>
                    <label class="text-sm font-semibold text-[#1E293B]">Klasifikasi Arsip</label>
                    <select v-model="form.klasifikasi_arsip_id" class="mt-1 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]">
                        <option value="">Pilih klasifikasi</option>
                        <option v-for="klasifikasi in klasifikasis" :key="klasifikasi.value" :value="klasifikasi.value">{{ klasifikasi.label }}</option>
                    </select>
                    <p v-if="form.errors.klasifikasi_arsip_id" class="mt-1 text-sm text-red-600">{{ form.errors.klasifikasi_arsip_id }}</p>
                    <div v-if="selectedKlasifikasi?.retensi" class="mt-2 rounded-xl bg-emerald-50 px-3 py-2 text-xs font-medium text-[#0B6E4F]">
                        Retensi: {{ selectedKlasifikasi.retensi.retensi_aktif_tahun }} tahun aktif, {{ selectedKlasifikasi.retensi.retensi_inaktif_tahun }} tahun inaktif, {{ selectedKlasifikasi.retensi.nasib_akhir }}
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <label class="text-sm font-semibold text-[#1E293B]">Judul Arsip</label>
                    <input v-model="form.judul" type="text" placeholder="Contoh: Surat Keputusan Dekan tentang Akademik" class="mt-1 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                    <p v-if="form.errors.judul" class="mt-1 text-sm text-red-600">{{ form.errors.judul }}</p>
                </div>

                <div>
                    <label class="text-sm font-semibold text-[#1E293B]">Nomor Surat</label>
                    <input v-model="form.nomor_surat" type="text" placeholder="Contoh: 123/UN/FK/2026" class="mt-1 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                </div>

                <div>
                    <label class="text-sm font-semibold text-[#1E293B]">Nomor Agenda</label>
                    <input v-model="form.nomor_agenda" type="text" placeholder="Contoh: AGD-2026-001" class="mt-1 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                </div>

                <div>
                    <label class="text-sm font-semibold text-[#1E293B]">Perihal</label>
                    <input v-model="form.perihal" type="text" placeholder="Contoh: Pengajuan kegiatan akademik" class="mt-1 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                </div>

                <div>
                    <label class="text-sm font-semibold text-[#1E293B]">Kategori Arsip</label>
                    <select v-model="form.kategori_arsip" class="mt-1 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]">
                        <option value="">Pilih kategori</option>
                        <option value="Akademik">Akademik</option>
                        <option value="Kepegawaian">Kepegawaian</option>
                        <option value="Kemahasiswaan">Kemahasiswaan</option>
                        <option value="Penelitian">Penelitian</option>
                        <option value="Pengabdian">Pengabdian</option>
                        <option value="BMN">BMN</option>
                        <option value="Kerja Sama">Kerja Sama</option>
                    </select>
                </div>

                <div>
                    <label class="text-sm font-semibold text-[#1E293B]">Unit Pengolah</label>
                    <input v-model="form.unit_pengolah" type="text" placeholder="Contoh: Akademik FK" class="mt-1 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                </div>

                <div>
                    <label class="text-sm font-semibold text-[#1E293B]">Penyimpan Arsip</label>
                    <input v-model="form.penyimpan_arsip" type="text" placeholder="Contoh: Unit Arsip Digital Terpadu" class="mt-1 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                </div>

                <div>
                    <label class="text-sm font-semibold text-[#1E293B]">Media Arsip</label>
                    <select v-model="form.media_arsip" class="mt-1 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]">
                        <option value="FISIK">Fisik</option>
                        <option value="DIGITAL">Digital</option>
                        <option value="FISIK_DAN_DIGITAL">Fisik dan Digital</option>
                    </select>
                </div>

                <div>
                    <label class="text-sm font-semibold text-[#1E293B]">Jumlah Berkas</label>
                    <input v-model="form.jumlah_berkas" type="number" min="1" placeholder="Contoh: 1" class="mt-1 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                </div>

                <div>
                    <label class="text-sm font-semibold text-[#1E293B]">Tipe Arsip</label>
                    <select v-model="form.tipe_arsip" class="mt-1 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]">
                        <option v-for="type in options.types" :key="type.value" :value="type.value">{{ type.label }}</option>
                    </select>
                </div>

                <div>
                    <label class="text-sm font-semibold text-[#1E293B]">Status Arsip</label>
                    <select v-model="form.status_arsip" class="mt-1 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]">
                        <option v-for="status in options.statuses" :key="status.value" :value="status.value">{{ status.label }}</option>
                    </select>
                </div>

                <div>
                    <label class="text-sm font-semibold text-[#1E293B]">Tingkat Akses</label>
                    <select v-model="form.tingkat_akses" class="mt-1 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]">
                        <option v-for="level in options.accessLevels" :key="level.value" :value="level.value">{{ level.label }}</option>
                    </select>
                </div>

                <div>
                    <label class="text-sm font-semibold text-[#1E293B]">Tanggal Surat</label>
                    <input v-model="form.tanggal_surat" type="date" class="mt-1 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                </div>

                <div>
                    <label class="text-sm font-semibold text-[#1E293B]">Tanggal Terima</label>
                    <input v-model="form.tanggal_terima" type="date" class="mt-1 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                </div>

                <div>
                    <label class="text-sm font-semibold text-[#1E293B]">Pengirim</label>
                    <input v-model="form.pengirim" type="text" placeholder="Contoh: Dekan Fakultas Kedokteran" class="mt-1 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                </div>

                <div>
                    <label class="text-sm font-semibold text-[#1E293B]">Penerima</label>
                    <input v-model="form.penerima" type="text" placeholder="Contoh: Wakil Dekan I" class="mt-1 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                </div>

                <div class="lg:col-span-2">
                    <h2 class="text-sm font-semibold text-[#1E293B]">Lokasi Fisik</h2>
                    <div class="mt-3 grid gap-4 md:grid-cols-3">
                        <input v-model="form.gedung" type="text" placeholder="Gedung FK" class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                        <input v-model="form.ruangan" type="text" placeholder="Ruang Arsip" class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                        <input v-model="form.lemari" type="text" placeholder="Lemari B" class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                        <input v-model="form.rak" type="text" placeholder="Rak 2" class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                        <input v-model="form.box" type="text" placeholder="Box 4" class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                        <input v-model="form.folder" type="text" placeholder="Folder BMN" class="rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                    </div>
                    <input v-model="form.lokasi_fisik" type="text" placeholder="Lokasi fisik lengkap, otomatis dapat diisi dari komponen di atas" class="mt-3 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]" />
                </div>

                <div class="lg:col-span-2">
                    <label class="text-sm font-semibold text-[#1E293B]">Deskripsi</label>
                    <textarea v-model="form.deskripsi" rows="4" placeholder="Ringkasan isi arsip, konteks dokumen, atau catatan pengelolaan." class="mt-1 w-full rounded-xl border-slate-200 shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"></textarea>
                </div>

                <div v-if="!props.item?.id" class="lg:col-span-2 rounded-2xl border border-emerald-100 bg-emerald-50/50 p-4">
                    <div class="flex flex-col gap-1">
                        <label class="text-sm font-semibold text-[#1E293B]">Berkas Arsip</label>
                        <p class="text-xs leading-5 text-[#64748B]">Upload berkas digital utama saat membuat arsip. File akan tersimpan sebagai versi awal dan bisa dilihat di tab File pada detail arsip.</p>
                    </div>
                    <div class="mt-3 grid gap-3 lg:grid-cols-[1fr_260px_auto] lg:items-center">
                        <input
                            type="file"
                            title="Pilih berkas arsip digital"
                            aria-label="Pilih berkas arsip digital"
                            class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm"
                            @input="form.file = $event.target.files[0]"
                        />
                        <input
                            v-model="form.change_note"
                            type="text"
                            placeholder="Catatan versi awal"
                            class="rounded-xl border-slate-200 text-sm shadow-sm focus:border-[#0B6E4F] focus:ring-[#0B6E4F]"
                        />
                        <label class="inline-flex items-center gap-2 text-sm font-semibold text-[#1E293B]">
                            <input v-model="form.is_primary" type="checkbox" class="rounded border-slate-300 text-[#0B6E4F] focus:ring-[#0B6E4F]" />
                            File utama
                        </label>
                    </div>
                    <p v-if="form.errors.file" class="mt-2 text-sm text-red-600">{{ form.errors.file }}</p>
                    <p v-if="form.errors.change_note" class="mt-2 text-sm text-red-600">{{ form.errors.change_note }}</p>
                </div>
            </div>
        </section>

        <div class="flex justify-end gap-3">
            <Link :href="props.cancelHref ?? route(`${props.routeBase}.index`)" title="Batalkan perubahan dan kembali ke daftar arsip" aria-label="Batalkan perubahan dan kembali ke daftar arsip" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50">Batal</Link>
            <button type="submit" title="Simpan metadata arsip" aria-label="Simpan metadata arsip" class="rounded-xl bg-[#0B6E4F] px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-[#095A41]" :disabled="form.processing">
                {{ form.processing ? 'Menyimpan...' : submitLabel }}
            </button>
        </div>
    </form>
</template>
