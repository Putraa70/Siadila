<?php

namespace Database\Seeders;

use App\Models\JadwalRetensi;
use App\Models\KlasifikasiArsip;
use Illuminate\Database\Seeder;

class KlasifikasiArsipSeeder extends Seeder
{
    public function run(): void
    {
        $jra = JadwalRetensi::query()->pluck('id', 'kode');

        $akademik = $this->create('AKD-001', 'Akademik', $jra['JRA-AKD'], null);
        $keuangan = $this->create('KEU-001', 'Keuangan', $jra['JRA-KEU'], null);
        $sdm = $this->create('SDM-001', 'Kepegawaian', $jra['JRA-SDM'], null);
        $this->create('SAR-001', 'Sarana Prasarana', $jra['JRA-SAR'], null);

        $tataUsaha = $this->create('100', 'Tata Usaha', $jra['JRA-AKD'], null);
        $kepegawaian = $this->create('200', 'Kepegawaian', $jra['JRA-SDM'], null);
        $keuanganFk = $this->create('300', 'Keuangan', $jra['JRA-KEU'], null);
        $akademikFk = $this->create('400', 'Akademik', $jra['JRA-AKD'], null);
        $kemahasiswaan = $this->create('500', 'Kemahasiswaan', $jra['JRA-KMHS'], null);
        $penelitian = $this->create('600', 'Penelitian', $jra['JRA-RISET'], null);
        $pengabdian = $this->create('700', 'Pengabdian', $jra['JRA-RISET'], null);
        $bmn = $this->create('800', 'BMN', $jra['JRA-BMN'], null);
        $kerjaSama = $this->create('900', 'Kerja Sama', $jra['JRA-KS'], null);

        foreach ([
            ['kode' => 'KEU-ANG', 'nama' => 'Anggaran'],
            ['kode' => 'KEU-PGD', 'nama' => 'Pengadaan'],
            ['kode' => 'KEU-PJK', 'nama' => 'Pajak'],
        ] as $item) {
            $this->create($item['kode'], $item['nama'], $jra['JRA-KEU'], $keuangan->id);
        }

        foreach ([
            ['kode' => 'AKD-KRS', 'nama' => 'Kartu Rencana Studi'],
            ['kode' => 'SDM-DOS', 'nama' => 'Dosen dan Tenaga Kependidikan'],
        ] as $item) {
            $this->create(
                $item['kode'],
                $item['nama'],
                str_starts_with($item['kode'], 'AKD') ? $jra['JRA-AKD'] : $jra['JRA-SDM'],
                str_starts_with($item['kode'], 'AKD') ? $akademik->id : $sdm->id,
            );
        }

        foreach ([
            ['kode' => '100.01', 'nama' => 'Surat Masuk dan Surat Keluar', 'parent' => $tataUsaha, 'jra' => 'JRA-AKD'],
            ['kode' => '200.01', 'nama' => 'SK Dosen dan Tenaga Kependidikan', 'parent' => $kepegawaian, 'jra' => 'JRA-SDM'],
            ['kode' => '300.01', 'nama' => 'SPJ Kegiatan', 'parent' => $keuanganFk, 'jra' => 'JRA-KEU'],
            ['kode' => '400.01', 'nama' => 'Kurikulum', 'parent' => $akademikFk, 'jra' => 'JRA-AKD'],
            ['kode' => '400.02', 'nama' => 'Akreditasi', 'parent' => $akademikFk, 'jra' => 'JRA-AKD'],
            ['kode' => '400.03', 'nama' => 'CBT', 'parent' => $akademikFk, 'jra' => 'JRA-AKD'],
            ['kode' => '400.04', 'nama' => 'OSCE', 'parent' => $akademikFk, 'jra' => 'JRA-AKD'],
            ['kode' => '400.05', 'nama' => 'Profesi Dokter', 'parent' => $akademikFk, 'jra' => 'JRA-AKD'],
            ['kode' => '500.01', 'nama' => 'Kegiatan Mahasiswa', 'parent' => $kemahasiswaan, 'jra' => 'JRA-KMHS'],
            ['kode' => '600.01', 'nama' => 'Proposal dan Laporan Penelitian', 'parent' => $penelitian, 'jra' => 'JRA-RISET'],
            ['kode' => '700.01', 'nama' => 'Program Pengabdian Masyarakat', 'parent' => $pengabdian, 'jra' => 'JRA-RISET'],
            ['kode' => '800.01', 'nama' => 'Inventaris', 'parent' => $bmn, 'jra' => 'JRA-BMN'],
            ['kode' => '800.02', 'nama' => 'Penghapusan BMN', 'parent' => $bmn, 'jra' => 'JRA-BMN'],
            ['kode' => '800.03', 'nama' => 'Pemeliharaan BMN', 'parent' => $bmn, 'jra' => 'JRA-BMN'],
            ['kode' => '900.01', 'nama' => 'MoU dan Perjanjian Kerja Sama', 'parent' => $kerjaSama, 'jra' => 'JRA-KS'],
        ] as $item) {
            $this->create($item['kode'], $item['nama'], $jra[$item['jra']], $item['parent']->id);
        }
    }

    private function create(string $kode, string $nama, int $jraId, ?int $parentId): KlasifikasiArsip
    {
        return KlasifikasiArsip::query()->firstOrCreate(
            ['kode' => $kode],
            [
                'parent_id' => $parentId,
                'jadwal_retensi_id' => $jraId,
                'nama' => $nama,
                'deskripsi' => "Klasifikasi arsip {$nama}",
                'status' => 'active',
            ],
        );
    }
}
