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

class SearchPhase8ATest extends TestCase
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
            'kode' => 'JRA-P8A',
            'nama' => 'Retensi Phase 8A',
            'retensi_aktif_tahun' => 5,
            'retensi_inaktif_tahun' => 5,
            'nasib_akhir' => 'PERMANEN',
            'status' => 'active',
        ]);
        $this->klasifikasi = KlasifikasiArsip::query()->create([
            'jadwal_retensi_id' => $jra->id,
            'kode' => 'P8A-001',
            'nama' => 'Klasifikasi Phase 8A',
            'status' => 'active',
        ]);
    }

    public function test_user_with_search_permission_can_open_search_center(): void
    {
        $user = $this->searchUser();

        $this->actingAs($user)
            ->get(route('search.index'))
            ->assertOk();
    }

    public function test_search_results_are_logged_with_analytics_and_audit(): void
    {
        $user = $this->searchUser();
        $arsip = $this->createArsip($user, 'Dokumen Akademik Searchable');

        $this->actingAs($user)
            ->get(route('search.results', [
                'keyword' => 'Searchable',
                'unit_id' => $this->unit->id,
                'klasifikasi_arsip_id' => $this->klasifikasi->id,
                'tahun' => '2026',
                'status_arsip' => 'AKTIF',
                'tipe_arsip' => 'DINAMIS',
                'sort' => 'relevance',
            ]))
            ->assertOk();

        $this->assertDatabaseHas('search_logs', [
            'user_id' => $user->id,
            'keyword' => 'Searchable',
            'result_count' => 1,
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'log_name' => 'search',
            'event' => 'executed',
            'description' => 'Search Executed',
        ]);

        $this->actingAs($user)
            ->get(route('search.open', $arsip))
            ->assertRedirect(route('arsip-dinamis.show', $arsip));

        $this->assertDatabaseHas('audit_logs', [
            'log_name' => 'search',
            'event' => 'result_opened',
            'description' => 'Search Result Opened',
        ]);
    }

    public function test_user_without_search_permission_is_forbidden(): void
    {
        $user = User::factory()->create(['status' => 'active']);

        $this->actingAs($user)
            ->get(route('search.index'))
            ->assertForbidden();
    }

    private function createArsip(User $user, string $title): Arsip
    {
        return Arsip::query()->create([
            'uuid' => (string) Str::uuid(),
            'unit_id' => $this->unit->id,
            'klasifikasi_arsip_id' => $this->klasifikasi->id,
            'created_by' => $user->id,
            'nomor_arsip' => 'P8A/'.Str::upper(Str::random(8)),
            'nomor_surat' => 'P8A/001/2026',
            'judul' => $title,
            'perihal' => 'Metadata Searchable',
            'deskripsi' => 'Dokumen test Search Center Foundation.',
            'tipe_arsip' => 'DINAMIS',
            'kategori_arsip' => 'Akademik',
            'status_arsip' => 'AKTIF',
            'tanggal_surat' => '2026-02-01',
            'tanggal_terima' => '2026-02-02',
            'pengirim' => 'Akademik',
            'penerima' => 'Arsiparis',
            'tingkat_akses' => 'INTERNAL',
            'ocr_status' => 'PENDING',
        ]);
    }

    private function searchUser(): User
    {
        $user = User::factory()->create(['status' => 'active']);
        $user->assignRole('Arsiparis');

        return $user;
    }
}
