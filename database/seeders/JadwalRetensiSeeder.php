<?php

namespace Database\Seeders;

use App\Models\JadwalRetensi;
use Illuminate\Database\Seeder;

class JadwalRetensiSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            [
                'kode' => 'JRA-AKD',
                'nama' => 'Arsip Akademik',
                'retensi_aktif_tahun' => 5,
                'retensi_inaktif_tahun' => 5,
                'nasib_akhir' => 'PERMANEN',
                'dasar_hukum' => 'Kebijakan retensi arsip akademik institusi',
            ],
            [
                'kode' => 'JRA-KEU',
                'nama' => 'Arsip Keuangan',
                'retensi_aktif_tahun' => 5,
                'retensi_inaktif_tahun' => 5,
                'nasib_akhir' => 'MUSNAH',
                'dasar_hukum' => 'Ketentuan pengelolaan arsip keuangan',
            ],
            [
                'kode' => 'JRA-SDM',
                'nama' => 'Arsip Kepegawaian',
                'retensi_aktif_tahun' => 10,
                'retensi_inaktif_tahun' => 20,
                'nasib_akhir' => 'DINILAI_KEMBALI',
                'dasar_hukum' => 'Ketentuan arsip kepegawaian',
            ],
            [
                'kode' => 'JRA-SAR',
                'nama' => 'Arsip Sarana Prasarana',
                'retensi_aktif_tahun' => 3,
                'retensi_inaktif_tahun' => 7,
                'nasib_akhir' => 'DINILAI_KEMBALI',
                'dasar_hukum' => 'Ketentuan arsip aset dan fasilitas',
            ],
            [
                'kode' => 'JRA-KMHS',
                'nama' => 'Arsip Kemahasiswaan',
                'retensi_aktif_tahun' => 5,
                'retensi_inaktif_tahun' => 5,
                'nasib_akhir' => 'DINILAI_KEMBALI',
                'dasar_hukum' => 'Kebijakan retensi arsip kemahasiswaan fakultas',
            ],
            [
                'kode' => 'JRA-RISET',
                'nama' => 'Arsip Penelitian dan Pengabdian',
                'retensi_aktif_tahun' => 5,
                'retensi_inaktif_tahun' => 10,
                'nasib_akhir' => 'DINILAI_KEMBALI',
                'dasar_hukum' => 'Kebijakan retensi arsip tridharma perguruan tinggi',
            ],
            [
                'kode' => 'JRA-BMN',
                'nama' => 'Arsip Barang Milik Negara',
                'retensi_aktif_tahun' => 5,
                'retensi_inaktif_tahun' => 10,
                'nasib_akhir' => 'MUSNAH',
                'dasar_hukum' => 'Ketentuan pengelolaan arsip BMN',
            ],
            [
                'kode' => 'JRA-KS',
                'nama' => 'Arsip Kerja Sama',
                'retensi_aktif_tahun' => 5,
                'retensi_inaktif_tahun' => 5,
                'nasib_akhir' => 'DINILAI_KEMBALI',
                'dasar_hukum' => 'Kebijakan retensi arsip perjanjian kerja sama',
            ],
        ] as $data) {
            JadwalRetensi::query()->firstOrCreate(
                ['kode' => $data['kode']],
                [...$data, 'status' => 'active'],
            );
        }
    }
}
