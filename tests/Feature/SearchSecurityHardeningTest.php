<?php

namespace Tests\Feature;

use App\Models\Arsip;
use App\Models\JadwalRetensi;
use App\Models\KlasifikasiArsip;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class SearchSecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    private Unit $unitA;

    private Unit $unitB;

    private KlasifikasiArsip $klasifikasi;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);

        $this->unitA = Unit::query()->create([
            'kode' => 'UNIT-A',
            'nama' => 'Unit A',
            'tipe' => 'unit',
            'status' => 'active',
        ]);
        $this->unitB = Unit::query()->create([
            'kode' => 'UNIT-B',
            'nama' => 'Unit B',
            'tipe' => 'unit',
            'status' => 'active',
        ]);
        $jra = JadwalRetensi::query()->create([
            'kode' => 'JRA-SEC',
            'nama' => 'JRA Security',
            'retensi_aktif_tahun' => 5,
            'retensi_inaktif_tahun' => 5,
            'nasib_akhir' => 'PERMANEN',
            'status' => 'active',
        ]);
        $this->klasifikasi = KlasifikasiArsip::query()->create([
            'jadwal_retensi_id' => $jra->id,
            'kode' => 'SEC-001',
            'nama' => 'Security Search',
            'status' => 'active',
        ]);
    }

    public function test_regular_user_does_not_see_secret_archive(): void
    {
        $user = $this->userWithRole('User', $this->unitA);
        $this->createArsip('Dokumen Rahasia Search', $this->unitA, 'RAHASIA');

        $this->actingAs($user)
            ->get(route('search.results', ['keyword' => 'Search']))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Search/Results')
                ->where('results.total', 0));
    }

    public function test_regular_user_does_not_see_vital_archive(): void
    {
        $user = $this->userWithRole('User', $this->unitA);
        $this->createArsip('Dokumen Vital Search', $this->unitA, 'PUBLIK', 'VITAL');

        $this->actingAs($user)
            ->get(route('search.results', ['keyword' => 'Search']))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Search/Results')
                ->where('results.total', 0));
    }

    public function test_admin_unit_does_not_see_internal_archive_from_other_unit(): void
    {
        $adminUnit = $this->userWithRole('Admin Unit', $this->unitA);
        $this->createArsip('Dokumen Unit Sendiri Search', $this->unitA, 'INTERNAL');
        $this->createArsip('Dokumen Unit Lain Search', $this->unitB, 'INTERNAL');

        $this->actingAs($adminUnit)
            ->get(route('search.results', ['keyword' => 'Search']))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Search/Results')
                ->where('results.total', 1)
                ->where('results.data.0.judul', 'Dokumen Unit Sendiri Search'));
    }

    public function test_super_admin_sees_all_archive_visibility_levels(): void
    {
        $superAdmin = $this->userWithRole('Super Admin', $this->unitA);
        $this->createArsip('Dokumen Publik Search', $this->unitA, 'PUBLIK');
        $this->createArsip('Dokumen Internal Search', $this->unitA, 'INTERNAL');
        $this->createArsip('Dokumen Rahasia Search', $this->unitB, 'RAHASIA');
        $this->createArsip('Dokumen Vital Search', $this->unitB, 'SANGAT_RAHASIA', 'VITAL');

        $this->actingAs($superAdmin)
            ->get(route('search.results', ['keyword' => 'Search']))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Search/Results')
                ->where('results.total', 4));
    }

    private function userWithRole(string $role, Unit $unit): User
    {
        $user = User::factory()->create([
            'unit_id' => $unit->id,
            'status' => 'active',
        ]);
        $user->assignRole($role);

        return $user;
    }

    private function createArsip(string $title, Unit $unit, string $access, string $type = 'DINAMIS'): Arsip
    {
        return Arsip::query()->create([
            'uuid' => (string) Str::uuid(),
            'unit_id' => $unit->id,
            'klasifikasi_arsip_id' => $this->klasifikasi->id,
            'created_by' => null,
            'nomor_arsip' => 'SEC/'.Str::upper(Str::random(8)),
            'nomor_surat' => 'SEC/001/2026',
            'judul' => $title,
            'perihal' => 'Search Security',
            'deskripsi' => 'Search visibility hardening test.',
            'tipe_arsip' => $type,
            'kategori_arsip' => 'Security',
            'status_arsip' => 'AKTIF',
            'tanggal_surat' => '2026-06-05',
            'tanggal_terima' => '2026-06-05',
            'pengirim' => 'Security',
            'penerima' => 'Search',
            'tingkat_akses' => $access,
            'ocr_status' => 'PENDING',
        ]);
    }
}
