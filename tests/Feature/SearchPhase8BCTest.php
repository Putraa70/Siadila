<?php

namespace Tests\Feature;

use App\Models\Arsip;
use App\Models\ArsipFile;
use App\Models\JadwalRetensi;
use App\Models\KlasifikasiArsip;
use App\Models\OCRResult;
use App\Models\Unit;
use App\Models\User;
use App\Modules\Search\Services\SearchIndexService;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\UnitSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class SearchPhase8BCTest extends TestCase
{
    use RefreshDatabase;

    private Unit $unit;

    private KlasifikasiArsip $klasifikasi;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([UnitSeeder::class, RolePermissionSeeder::class]);

        $this->unit = Unit::query()->where('kode', 'SIADILA-HQ')->firstOrFail();
        $jra = JadwalRetensi::query()->create([
            'kode' => 'JRA-P8BC',
            'nama' => 'Retensi Phase 8BC',
            'retensi_aktif_tahun' => 5,
            'retensi_inaktif_tahun' => 5,
            'nasib_akhir' => 'PERMANEN',
            'status' => 'active',
        ]);
        $this->klasifikasi = KlasifikasiArsip::query()->create([
            'jadwal_retensi_id' => $jra->id,
            'kode' => 'P8BC-001',
            'nama' => 'Klasifikasi Phase 8BC',
            'status' => 'active',
        ]);
    }

    public function test_search_can_match_ocr_text_and_log_analytics(): void
    {
        $user = $this->searchUser();
        $arsip = $this->createArsip($user);
        $file = $this->createFile($arsip, $user);
        OCRResult::query()->create([
            'arsip_file_id' => $file->id,
            'status' => OCRResult::STATUS_COMPLETED,
            'language' => 'ind',
            'text_content' => 'dokumen akreditasi fakultas kedokteran tahun 2026',
            'processing_time' => 120,
        ]);

        $this->actingAs($user)
            ->get(route('search.results', ['keyword' => 'akreditasi 2026']))
            ->assertOk()
            ->assertSee('Dokumen OCR Phase 8BC');

        $this->assertDatabaseHas('search_logs', [
            'user_id' => $user->id,
            'keyword' => 'akreditasi 2026',
            'result_count' => 1,
        ]);
    }

    public function test_search_suggest_route_returns_metadata_suggestions(): void
    {
        $user = $this->searchUser();
        $this->createArsip($user);

        $this->actingAs($user)
            ->getJson(route('search.suggest', ['keyword' => 'OCR']))
            ->assertOk()
            ->assertJsonPath('data.0.judul', 'Dokumen OCR Phase 8BC');
    }

    public function test_ocr_monitoring_and_reprocess_are_permission_protected(): void
    {
        Bus::fake();

        $user = $this->searchUser();
        $arsip = $this->createArsip($user);
        $result = OCRResult::query()->create([
            'arsip_file_id' => $this->createFile($arsip, $user)->id,
            'status' => OCRResult::STATUS_FAILED,
            'language' => 'ind',
            'error_message' => 'Tesseract OCR failed.',
        ]);

        $this->actingAs($user)
            ->get(route('search.ocr-monitoring'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Search/OcrMonitoring')
                ->has('monitoring.counts')
                ->has('monitoring.recent', 1));

        $this->actingAs($user)
            ->post(route('search.ocr.reprocess', $result))
            ->assertRedirect();

        $this->assertDatabaseHas('ocr_results', [
            'id' => $result->id,
            'status' => OCRResult::STATUS_PENDING,
        ]);
    }

    public function test_reindex_command_uses_search_index_service(): void
    {
        $service = $this->mock(SearchIndexService::class);
        $service->shouldReceive('reindexAll')
            ->once()
            ->with(true)
            ->andReturn(['total' => 1, 'indexed' => 1, 'failed' => 0]);

        $this->artisan('search:reindex')
            ->expectsOutputToContain('Reindexing SIADILA arsip documents')
            ->assertSuccessful();
    }

    private function searchUser(): User
    {
        $user = User::factory()->create(['status' => 'active']);
        $user->assignRole('Arsiparis');

        return $user;
    }

    private function createArsip(User $user): Arsip
    {
        return Arsip::query()->create([
            'uuid' => (string) Str::uuid(),
            'unit_id' => $this->unit->id,
            'klasifikasi_arsip_id' => $this->klasifikasi->id,
            'created_by' => $user->id,
            'nomor_arsip' => 'P8BC/'.Str::upper(Str::random(6)),
            'nomor_surat' => 'P8BC/001/2026',
            'judul' => 'Dokumen OCR Phase 8BC',
            'perihal' => 'Dokumen hasil OCR',
            'deskripsi' => 'Metadata pendukung.',
            'tipe_arsip' => 'DINAMIS',
            'kategori_arsip' => 'Akademik',
            'status_arsip' => 'AKTIF',
            'tanggal_surat' => '2026-03-01',
            'tanggal_terima' => '2026-03-02',
            'pengirim' => 'Fakultas',
            'penerima' => 'Arsiparis',
            'tingkat_akses' => 'INTERNAL',
            'ocr_status' => 'PENDING',
        ]);
    }

    private function createFile(Arsip $arsip, User $user): ArsipFile
    {
        return ArsipFile::query()->create([
            'arsip_id' => $arsip->id,
            'uploaded_by' => $user->id,
            'disk' => 'local',
            'path' => 'arsip/test.pdf',
            'original_name' => 'test.pdf',
            'mime_type' => 'application/pdf',
            'extension' => 'pdf',
            'size' => 1000,
            'checksum_sha256' => hash('sha256', 'test'),
            'is_primary' => true,
            'encrypted' => false,
        ]);
    }
}
