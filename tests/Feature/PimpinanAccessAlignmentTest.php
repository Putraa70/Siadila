<?php

namespace Tests\Feature;

use App\Models\Arsip;
use App\Models\JadwalRetensi;
use App\Models\KlasifikasiArsip;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class PimpinanAccessAlignmentTest extends TestCase
{
    use RefreshDatabase;

    private Unit $unit;

    private KlasifikasiArsip $klasifikasi;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);

        $this->unit = Unit::query()->create([
            'kode' => 'PIMP',
            'nama' => 'Unit Pimpinan',
            'tipe' => 'unit',
            'status' => 'active',
        ]);

        $jra = JadwalRetensi::query()->create([
            'kode' => 'JRA-PIMP',
            'nama' => 'JRA Pimpinan',
            'retensi_aktif_tahun' => 5,
            'retensi_inaktif_tahun' => 5,
            'nasib_akhir' => 'PERMANEN',
            'status' => 'active',
        ]);

        $this->klasifikasi = KlasifikasiArsip::query()->create([
            'jadwal_retensi_id' => $jra->id,
            'kode' => 'PIMP-001',
            'nama' => 'Klasifikasi Pimpinan',
            'status' => 'active',
        ]);
    }

    public function test_pimpinan_has_global_read_permissions_but_no_operator_permissions(): void
    {
        $pimpinan = $this->pimpinan();

        foreach ([
            'arsip.view',
            'arsip.download',
            'arsipstatis.view',
            'arsipstatis.download',
            'arsipvital.view',
            'arsipvital.download',
            'search.view',
            'report.view',
            'dashboard.view',
        ] as $permission) {
            $this->assertTrue($pimpinan->can($permission), "Pimpinan must have {$permission}");
        }

        foreach ([
            'arsip.create',
            'arsip.update',
            'arsip.delete',
            'arsip.restore',
            'users.view',
            'roles.manage',
            'unit.create',
            'unit.update',
            'klasifikasi.create',
            'klasifikasi.update',
            'jra.create',
            'jra.update',
            'pemusnahan.view',
            'pemusnahan.approve',
            'peminjaman.approve',
            'disposisi.approve',
            'retensi.evaluate',
        ] as $permission) {
            $this->assertFalse($pimpinan->can($permission), "Pimpinan must not have {$permission}");
        }
    }

    public function test_pimpinan_search_sees_all_units_access_levels_and_vital_archives(): void
    {
        $pimpinan = $this->pimpinan();

        $this->createArsip('Pimpinan Global Read Dinamis Sangat Rahasia', 'DINAMIS', 'SANGAT_RAHASIA');
        $this->createArsip('Pimpinan Global Read Statis Rahasia', 'STATIS', 'RAHASIA');
        $this->createArsip('Pimpinan Global Read Vital Sangat Rahasia', 'VITAL', 'SANGAT_RAHASIA');

        $this->actingAs($pimpinan)
            ->get(route('search.results', ['keyword' => 'Pimpinan Global Read']))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Search/Results')
                ->where('results.total', 3)
                ->has('results.data', 3)
                ->etc());
    }

    public function test_pimpinan_can_download_dynamic_static_and_vital_archives_by_policy(): void
    {
        $pimpinan = $this->pimpinan();
        $dinamis = $this->createArsip('Download Dinamis', 'DINAMIS', 'SANGAT_RAHASIA');
        $statis = $this->createArsip('Download Statis', 'STATIS', 'SANGAT_RAHASIA');
        $vital = $this->createArsip('Download Vital', 'VITAL', 'SANGAT_RAHASIA');

        $this->assertTrue(Gate::forUser($pimpinan)->allows('download', $dinamis));
        $this->assertTrue(Gate::forUser($pimpinan)->allows('arsip-statis.download', $statis));
        $this->assertTrue(Gate::forUser($pimpinan)->allows('arsip-vital.download', $vital));
    }

    public function test_pimpinan_cannot_modify_archive_data(): void
    {
        $pimpinan = $this->pimpinan();
        $arsip = $this->createArsip('Read Only Archive', 'DINAMIS', 'PUBLIK');

        $this->assertFalse(Gate::forUser($pimpinan)->allows('create', Arsip::class));
        $this->assertFalse(Gate::forUser($pimpinan)->allows('update', $arsip));
        $this->assertFalse(Gate::forUser($pimpinan)->allows('delete', $arsip));
        $this->assertFalse(Gate::forUser($pimpinan)->allows('restore', $arsip));
    }

    private function pimpinan(): User
    {
        $user = User::factory()->create([
            'unit_id' => $this->unit->id,
            'status' => 'active',
        ]);

        $user->assignRole('Pimpinan');

        return $user;
    }

    private function createArsip(string $title, string $type, string $access): Arsip
    {
        return Arsip::query()->create([
            'uuid' => (string) Str::uuid(),
            'unit_id' => $this->unit->id,
            'klasifikasi_arsip_id' => $this->klasifikasi->id,
            'created_by' => null,
            'nomor_arsip' => 'PIMP/'.Str::upper(Str::random(8)),
            'nomor_surat' => 'PIMP/001/2026',
            'judul' => $title,
            'perihal' => 'Pimpinan Global Read Access',
            'deskripsi' => 'Fixture akses baca global Pimpinan.',
            'tipe_arsip' => $type,
            'kategori_arsip' => 'Monitoring',
            'status_arsip' => 'AKTIF',
            'tanggal_surat' => now()->toDateString(),
            'tanggal_terima' => now()->toDateString(),
            'pengirim' => 'Unit Pimpinan',
            'penerima' => 'SIADILA',
            'tingkat_akses' => $access,
            'ocr_status' => 'PENDING',
        ]);
    }
}
