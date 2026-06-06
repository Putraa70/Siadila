<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        $root = Unit::query()->firstOrCreate(
            ['kode' => 'SIADILA-HQ'],
            [
                'nama' => 'Unit Arsip Digital Terpadu',
                'tipe' => 'universitas',
                'alamat' => 'Kantor Pusat SIADILA',
                'status' => 'active',
            ],
        );

        $faculty = Unit::query()->firstOrCreate(
            ['kode' => 'FK'],
            [
                'parent_id' => $root->id,
                'nama' => 'Fakultas Kedokteran',
                'tipe' => 'fakultas',
                'status' => 'active',
            ],
        );

        foreach ([
            ['kode' => 'FK-AKD', 'nama' => 'Akademik'],
            ['kode' => 'FK-SDM', 'nama' => 'SDM'],
            ['kode' => 'FK-KEU', 'nama' => 'Keuangan'],
            ['kode' => 'FK-SAR', 'nama' => 'Sarana Prasarana'],
            ['kode' => 'FK-KMHS', 'nama' => 'Kemahasiswaan'],
            ['kode' => 'FK-RISET', 'nama' => 'Penelitian'],
            ['kode' => 'FK-PKM', 'nama' => 'Pengabdian'],
            ['kode' => 'FK-BMN', 'nama' => 'Barang Milik Negara'],
            ['kode' => 'FK-KS', 'nama' => 'Kerja Sama'],
            ['kode' => 'FK-LAB', 'nama' => 'Laboratorium'],
            ['kode' => 'FK-CBT', 'nama' => 'Computer Based Test'],
            ['kode' => 'FK-OSCE', 'nama' => 'Objective Structured Clinical Examination'],
            ['kode' => 'FK-PRODI', 'nama' => 'Program Studi'],
        ] as $unit) {
            Unit::query()->firstOrCreate(
                ['kode' => $unit['kode']],
                [
                    'parent_id' => $faculty->id,
                    'nama' => $unit['nama'],
                    'tipe' => 'bagian',
                    'status' => 'active',
                ],
            );
        }
    }
}
