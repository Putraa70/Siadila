<?php

namespace Tests\Feature;

use App\Models\Arsip;
use App\Models\JadwalRetensi;
use App\Models\KlasifikasiArsip;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\UnitSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class RetensiTest extends TestCase
{
    use RefreshDatabase;

    private Unit $unit;
    private KlasifikasiArsip $klasifikasi;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            UnitSeeder::class,
            RolePermissionSeeder::class,
        ]);

        $this->unit = Unit::query()->where('kode', 'SIADILA-HQ')->firstOrFail();

        $jra = JadwalRetensi::query()->create([
            'kode' => 'JRA-RT',
            'nama' => 'Retensi Test',
            'retensi_aktif_tahun' => 0,
            'retensi_inaktif_tahun' => 0,
            'nasib_akhir' => 'PERMANEN',
            'status' => 'active',
        ]);

        $this->klasifikasi = KlasifikasiArsip::query()->create([
            'jadwal_retensi_id' => $jra->id,
            'kode' => 'RT-001',
            'nama' => 'RT Test',
            'status' => 'active',
        ]);
    }

    public function test_retensi_is_generated_on_arsip_create_and_evaluation_runs(): void
    {
        $admin = User::factory()->create(['status' => 'active']);
        $admin->assignRole('Super Admin');

        $this->actingAs($admin)->post(route('arsip-dinamis.store'), [
            'unit_id' => $this->unit->id,
            'klasifikasi_arsip_id' => $this->klasifikasi->id,
            'nomor_surat' => 'RT/001/2026',
            'judul' => 'Retensi Arsip Test',
            'perihal' => 'Test',
            'tipe_arsip' => 'DINAMIS',
            'kategori_arsip' => 'Umum',
            'status_arsip' => 'AKTIF',
            'tanggal_surat' => now()->toDateString(),
            'tanggal_terima' => now()->toDateString(),
            'pengirim' => 'Unit A',
            'penerima' => 'Unit B',
            'tingkat_akses' => 'INTERNAL',
        ])->assertRedirect();

        $arsip = Arsip::query()->latest()->firstOrFail();

        $this->assertDatabaseHas('retensis', ['arsip_id' => $arsip->id]);

        $this->artisan('retensi:evaluate')->assertExitCode(0);
    }
}
