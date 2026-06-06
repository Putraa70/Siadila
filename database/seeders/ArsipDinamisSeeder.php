<?php

namespace Database\Seeders;

use App\Models\Arsip;
use App\Models\KlasifikasiArsip;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArsipDinamisSeeder extends Seeder
{
    public function run(): void
    {
        $unit = Unit::query()->where('kode', 'FK-KED')->first() ?? Unit::query()->first();
        $klasifikasi = KlasifikasiArsip::query()->with('jadwalRetensi')->where('kode', 'AKD-001')->first()
            ?? KlasifikasiArsip::query()->with('jadwalRetensi')->first();
        $user = User::query()->where('email', 'admin@siadila.test')->first() ?? User::query()->first();

        if (! $unit || ! $klasifikasi) {
            return;
        }

        $tanggalSurat = now()->subMonth()->toDateString();
        $retensiDueAt = $klasifikasi->jadwalRetensi
            ? now()->subMonth()->addYears($klasifikasi->jadwalRetensi->totalRetensiTahun())->toDateString()
            : null;

        Arsip::query()->firstOrCreate(
            ['nomor_arsip' => 'ARSIP/'.$unit->kode.'/'.now()->format('Y').'/'.now()->format('m').'/000001'],
            [
                'uuid' => (string) Str::uuid(),
                'unit_id' => $unit->id,
                'klasifikasi_arsip_id' => $klasifikasi->id,
                'created_by' => $user?->id,
                'nomor_surat' => '001/SIADILA/'.now()->format('Y'),
                'judul' => 'Contoh Arsip Dinamis Akademik',
                'perihal' => 'Dokumen fondasi arsip dinamis',
                'deskripsi' => 'Data contoh untuk validasi modul Arsip Dinamis Phase 3.',
                'tipe_arsip' => 'DINAMIS',
                'kategori_arsip' => 'Akademik',
                'status_arsip' => 'AKTIF',
                'tanggal_surat' => $tanggalSurat,
                'tanggal_terima' => now()->toDateString(),
                'pengirim' => 'Bagian Akademik',
                'penerima' => 'Arsiparis',
                'tingkat_akses' => 'INTERNAL',
                'retensi_due_at' => $retensiDueAt,
                'ocr_status' => 'PENDING',
            ],
        );
    }
}
