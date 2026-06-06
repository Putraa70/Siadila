<?php

namespace Database\Seeders;

use App\Models\Arsip;
use App\Models\Disposisi;
use App\Models\KlasifikasiArsip;
use App\Models\Peminjaman;
use App\Models\Pemusnahan;
use App\Models\Retensi;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SiadilaDummySeeder extends Seeder
{
    public function run(): void
    {
        $units = Unit::query()->where('status', 'active')->get();
        $klasifikasis = KlasifikasiArsip::query()->with('jadwalRetensi')->where('status', 'active')->get();
        $users = $this->seedUsers($units);

        if ($units->isEmpty() || $klasifikasis->isEmpty() || $users->isEmpty()) {
            return;
        }

        $tipeArsips = ['DINAMIS', 'DINAMIS', 'DINAMIS', 'STATIS', 'VITAL'];
        $statusArsips = ['AKTIF', 'INAKTIF', 'DRAFT', 'TERINDEKS'];
        $akses = ['PUBLIK', 'INTERNAL', 'RAHASIA', 'SANGAT_RAHASIA'];
        $kategori = ['Akademik', 'Kepegawaian', 'Kemahasiswaan', 'Penelitian', 'Pengabdian', 'BMN', 'Kerja Sama'];

        $this->seedPresentationArchives($units, $klasifikasis, $users);

        for ($i = 1; $i <= 50; $i++) {
            $unit = $units[($i - 1) % $units->count()];
            $klasifikasi = $klasifikasis[($i - 1) % $klasifikasis->count()];
            $user = $users[($i - 1) % $users->count()];
            $tanggalSurat = now()->subDays($i * 3);
            $jra = $klasifikasi->jadwalRetensi;
            $retensiDueAt = $jra
                ? $tanggalSurat->copy()->addYears($jra->retensi_aktif_tahun + $jra->retensi_inaktif_tahun)
                : null;

            $arsip = Arsip::query()->firstOrCreate(
                ['nomor_arsip' => sprintf('DUMMY/%s/%s/%04d', $unit->kode, now()->format('Y'), $i)],
                [
                    'uuid' => (string) Str::uuid(),
                    'unit_id' => $unit->id,
                    'klasifikasi_arsip_id' => $klasifikasi->id,
                    'created_by' => $user->id,
                    'nomor_surat' => sprintf('%03d/SIADILA-DUMMY/%s', $i, now()->format('Y')),
                    'nomor_agenda' => sprintf('AGD/FK/%s/%04d', now()->format('Y'), $i),
                    'judul' => 'Dokumen Administrasi FK '.$i,
                    'perihal' => $this->perihal($i),
                    'deskripsi' => 'Data dummy untuk pengujian dashboard, laporan, workflow, dan pencarian SIADILA.',
                    'tipe_arsip' => $tipeArsips[($i - 1) % count($tipeArsips)],
                    'kategori_arsip' => $kategori[($i - 1) % count($kategori)],
                    'unit_pengolah' => $unit->nama,
                    'penyimpan_arsip' => 'Ruang Arsip Fakultas Kedokteran',
                    'media_arsip' => $i % 3 === 0 ? 'FISIK_DAN_DIGITAL' : 'DIGITAL',
                    'jumlah_berkas' => ($i % 7) + 1,
                    'gedung' => 'Gedung FK',
                    'ruangan' => 'Ruang Arsip',
                    'lemari' => chr(65 + ($i % 4)),
                    'rak' => 'Rak '.(($i % 5) + 1),
                    'box' => 'Box '.(($i % 8) + 1),
                    'folder' => 'Folder '.$kategori[($i - 1) % count($kategori)],
                    'lokasi_fisik' => sprintf('Gedung FK / Ruang Arsip / Lemari %s / Rak %d / Box %d / Folder %s', chr(65 + ($i % 4)), ($i % 5) + 1, ($i % 8) + 1, $kategori[($i - 1) % count($kategori)]),
                    'status_arsip' => $statusArsips[($i - 1) % count($statusArsips)],
                    'tanggal_surat' => $tanggalSurat->toDateString(),
                    'tanggal_terima' => $tanggalSurat->copy()->addDay()->toDateString(),
                    'pengirim' => $unit->nama,
                    'penerima' => 'Unit Arsip Digital Terpadu',
                    'tingkat_akses' => $akses[($i - 1) % count($akses)],
                    'retensi_due_at' => $retensiDueAt?->toDateString(),
                    'indexed_at' => $i % 3 === 0 ? now()->subDays($i) : null,
                    'ocr_status' => $i % 4 === 0 ? 'DONE' : 'PENDING',
                ],
            );

            $this->seedRetensi($arsip, $klasifikasi, $tanggalSurat);
            $this->seedWorkflow($arsip, $users, $units, $i);
        }
    }

    private function seedPresentationArchives($units, $klasifikasis, $users): void
    {
        $unitByCode = $units->keyBy('kode');
        $klasifikasiByCode = $klasifikasis->keyBy('kode');
        $creator = $users->first();

        foreach ([
            [
                'nomor_arsip' => 'FK/AKD/400.02/2025/0001',
                'nomor_surat' => '012/UN-FK/AKR/2025',
                'nomor_agenda' => 'AGD/FK/AKR/2025/001',
                'judul' => 'Dokumen Akreditasi Program Studi Kedokteran',
                'perihal' => 'Borang dan lampiran akreditasi program studi',
                'kategori_arsip' => 'Akademik',
                'unit' => 'FK-AKD',
                'klasifikasi' => '400.02',
                'tingkat_akses' => 'INTERNAL',
                'tipe_arsip' => 'DINAMIS',
                'folder' => 'Folder Akreditasi',
            ],
            [
                'nomor_arsip' => 'FK/CBT/400.03/2025/0002',
                'nomor_surat' => 'BAST/CBT/2025/018',
                'nomor_agenda' => 'AGD/FK/CBT/2025/018',
                'judul' => 'BAST Penyerahan Komputer CBT',
                'perihal' => 'Berita acara serah terima perangkat komputer CBT',
                'kategori_arsip' => 'BMN',
                'unit' => 'FK-CBT',
                'klasifikasi' => '800.01',
                'tingkat_akses' => 'INTERNAL',
                'tipe_arsip' => 'VITAL',
                'folder' => 'Folder BMN',
            ],
            [
                'nomor_arsip' => 'FK/OSCE/400.04/2025/0003',
                'nomor_surat' => 'BA/OSCE/2025/009',
                'nomor_agenda' => 'AGD/FK/OSCE/2025/009',
                'judul' => 'Berita Acara Ujian OSCE',
                'perihal' => 'Berita acara pelaksanaan ujian OSCE mahasiswa profesi dokter',
                'kategori_arsip' => 'Akademik',
                'unit' => 'FK-OSCE',
                'klasifikasi' => '400.04',
                'tingkat_akses' => 'RAHASIA',
                'tipe_arsip' => 'DINAMIS',
                'folder' => 'Folder OSCE',
            ],
            [
                'nomor_arsip' => 'FK/SDM/200.01/2025/0004',
                'nomor_surat' => 'SK/DEKAN/FK/2025/044',
                'nomor_agenda' => 'AGD/FK/SDM/2025/044',
                'judul' => 'SK Dekan Penugasan Dosen',
                'perihal' => 'Surat keputusan penugasan dosen blok sistem organ',
                'kategori_arsip' => 'Kepegawaian',
                'unit' => 'FK-SDM',
                'klasifikasi' => '200.01',
                'tingkat_akses' => 'RAHASIA',
                'tipe_arsip' => 'DINAMIS',
                'folder' => 'Folder Kepegawaian',
            ],
            [
                'nomor_arsip' => 'FK/KEU/300.01/2025/0005',
                'nomor_surat' => 'SPJ/FK/2025/031',
                'nomor_agenda' => 'AGD/FK/KEU/2025/031',
                'judul' => 'SPJ Kegiatan Kuliah Pakar',
                'perihal' => 'Pertanggungjawaban kegiatan kuliah pakar fakultas',
                'kategori_arsip' => 'Akademik',
                'unit' => 'FK-KEU',
                'klasifikasi' => '300.01',
                'tingkat_akses' => 'INTERNAL',
                'tipe_arsip' => 'DINAMIS',
                'folder' => 'Folder SPJ',
            ],
            [
                'nomor_arsip' => 'FK/KS/900.01/2025/0006',
                'nomor_surat' => 'PKS/FK/RSUD/2025/007',
                'nomor_agenda' => 'AGD/FK/KS/2025/007',
                'judul' => 'Perjanjian Kerja Sama Rumah Sakit Pendidikan',
                'perihal' => 'Dokumen kerja sama wahana pendidikan klinik',
                'kategori_arsip' => 'Kerja Sama',
                'unit' => 'FK-KS',
                'klasifikasi' => '900.01',
                'tingkat_akses' => 'INTERNAL',
                'tipe_arsip' => 'STATIS',
                'folder' => 'Folder Kerja Sama',
            ],
        ] as $index => $data) {
            $unit = $unitByCode->get($data['unit']) ?? $units->first();
            $klasifikasi = $klasifikasiByCode->get($data['klasifikasi']) ?? $klasifikasis->first();
            $tanggalSurat = now()->subMonths($index + 1);
            $jra = $klasifikasi?->jadwalRetensi;

            $arsip = Arsip::query()->firstOrCreate(
                ['nomor_arsip' => $data['nomor_arsip']],
                [
                    'uuid' => (string) Str::uuid(),
                    'unit_id' => $unit->id,
                    'klasifikasi_arsip_id' => $klasifikasi->id,
                    'created_by' => $creator->id,
                    'nomor_surat' => $data['nomor_surat'],
                    'nomor_agenda' => $data['nomor_agenda'],
                    'judul' => $data['judul'],
                    'perihal' => $data['perihal'],
                    'deskripsi' => 'Contoh arsip presentasi SIADILA untuk domain Fakultas Kedokteran.',
                    'tipe_arsip' => $data['tipe_arsip'],
                    'kategori_arsip' => $data['kategori_arsip'],
                    'unit_pengolah' => $unit->nama,
                    'penyimpan_arsip' => 'Ruang Arsip Fakultas Kedokteran',
                    'media_arsip' => 'FISIK_DAN_DIGITAL',
                    'jumlah_berkas' => $index + 2,
                    'gedung' => 'Gedung FK',
                    'ruangan' => 'Ruang Arsip',
                    'lemari' => 'B',
                    'rak' => 'Rak 2',
                    'box' => 'Box '.($index + 1),
                    'folder' => $data['folder'],
                    'lokasi_fisik' => 'Gedung FK / Ruang Arsip / Lemari B / Rak 2 / Box '.($index + 1).' / '.$data['folder'],
                    'status_arsip' => 'AKTIF',
                    'tanggal_surat' => $tanggalSurat->toDateString(),
                    'tanggal_terima' => $tanggalSurat->copy()->addDay()->toDateString(),
                    'pengirim' => $unit->nama,
                    'penerima' => 'Dekan Fakultas Kedokteran',
                    'tingkat_akses' => $data['tingkat_akses'],
                    'retensi_due_at' => $jra
                        ? $tanggalSurat->copy()->addYears($jra->retensi_aktif_tahun + $jra->retensi_inaktif_tahun)->toDateString()
                        : null,
                    'ocr_status' => 'PENDING',
                ],
            );

            $this->seedRetensi($arsip, $klasifikasi, $tanggalSurat);
        }
    }

    private function seedUsers($units)
    {
        $roles = ['Arsiparis', 'Admin Unit', 'Pimpinan', 'User'];
        $users = collect();

        for ($i = 1; $i <= 12; $i++) {
            $unit = $units[($i - 1) % $units->count()];
            $role = $roles[($i - 1) % count($roles)];

            $user = User::query()->firstOrCreate(
                ['email' => sprintf('dummy%02d@siadila.test', $i)],
                [
                    'unit_id' => $unit->id,
                    'name' => sprintf('User Dummy %02d', $i),
                    'password' => Hash::make('password'),
                    'status' => 'active',
                    'email_verified_at' => now(),
                ],
            );

            $user->syncRoles([$role]);
            $users->push($user);
        }

        $admin = User::query()->where('email', 'admin@siadila.test')->first();

        if ($admin) {
            $users->prepend($admin);
        }

        return $users->values();
    }

    private function seedRetensi(Arsip $arsip, KlasifikasiArsip $klasifikasi, $tanggalSurat): void
    {
        $jra = $klasifikasi->jadwalRetensi;

        if (! $jra) {
            return;
        }

        Retensi::query()->firstOrCreate(
            ['arsip_id' => $arsip->id],
            [
                'jadwal_retensi_id' => $jra->id,
                'tanggal_mulai' => $tanggalSurat->toDateString(),
                'tanggal_aktif_berakhir' => $tanggalSurat->copy()->addYears($jra->retensi_aktif_tahun)->toDateString(),
                'tanggal_inaktif_berakhir' => $tanggalSurat->copy()->addYears($jra->retensi_aktif_tahun + $jra->retensi_inaktif_tahun)->toDateString(),
                'rekomendasi' => $jra->nasib_akhir,
                'status' => $arsip->status_arsip === 'INAKTIF' ? 'INAKTIF' : 'AKTIF',
                'evaluated_at' => now()->subDays(2),
            ],
        );
    }

    private function seedWorkflow(Arsip $arsip, $users, $units, int $index): void
    {
        if ($index % 2 === 0) {
            Disposisi::query()->firstOrCreate(
                ['arsip_id' => $arsip->id, 'instruksi' => 'Tindak lanjut dummy '.$index],
                [
                    'from_user_id' => $users[0]->id,
                    'to_user_id' => $users[$index % $users->count()]->id,
                    'from_unit_id' => $units[0]->id,
                    'to_unit_id' => $units[$index % $units->count()]->id,
                    'status' => $index % 6 === 0 ? Disposisi::STATUS_OVERDUE : Disposisi::STATUS_PENDING,
                    'prioritas' => $index % 5 === 0 ? Disposisi::PRIORITY_TINGGI : Disposisi::PRIORITY_NORMAL,
                    'catatan' => 'Catatan disposisi dummy.',
                    'due_at' => now()->addDays(($index % 10) - 3),
                ],
            );
        }

        if ($index % 3 === 0) {
            Peminjaman::query()->firstOrCreate(
                ['arsip_id' => $arsip->id, 'tujuan' => 'Peminjaman dummy '.$index],
                [
                    'requested_by' => $users[$index % $users->count()]->id,
                    'approved_by' => $users[0]->id,
                    'status' => $index % 9 === 0 ? Peminjaman::STATUS_TERLAMBAT : Peminjaman::STATUS_DIPINJAM,
                    'tanggal_pinjam' => now()->subDays($index % 14),
                    'tanggal_jatuh_tempo' => now()->addDays(($index % 8) - 2),
                    'catatan' => 'Data peminjaman dummy.',
                ],
            );
        }

        if ($index % 10 === 0) {
            Pemusnahan::query()->firstOrCreate(
                ['arsip_id' => $arsip->id],
                [
                    'requested_by' => $users[0]->id,
                    'status' => $index % 20 === 0 ? Pemusnahan::STATUS_DIVERIFIKASI : Pemusnahan::STATUS_DIAJUKAN,
                    'alasan' => 'Kandidat pemusnahan dummy untuk simulasi retensi.',
                ],
            );
        }
    }

    private function perihal(int $index): string
    {
        return match ($index % 5) {
            0 => 'Evaluasi layanan akademik',
            1 => 'Dokumen administrasi keuangan',
            2 => 'Surat keputusan internal',
            3 => 'Pengadaan sarana prasarana',
            default => 'Dokumen kepegawaian',
        };
    }
}
