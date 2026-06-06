<?php

namespace Tests\Unit;

use App\Models\Arsip;
use App\Models\ArsipFile;
use App\Models\JadwalRetensi;
use App\Models\KlasifikasiArsip;
use App\Models\OCRResult;
use App\Models\Unit;
use App\Models\User;
use App\Modules\Search\Services\OCRService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class OCRServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_pending_ocr_result_for_supported_file(): void
    {
        $file = $this->createFile('pdf');
        $service = app(OCRService::class);

        $this->assertTrue($service->shouldProcess($file));

        $result = $service->createPending($file);

        $this->assertSame(OCRResult::STATUS_PENDING, $result->status);
        $this->assertDatabaseHas('ocr_results', [
            'arsip_file_id' => $file->id,
            'status' => OCRResult::STATUS_PENDING,
        ]);
    }

    public function test_it_rejects_unsupported_file_extension(): void
    {
        $file = $this->createFile('docx');

        $this->assertFalse(app(OCRService::class)->shouldProcess($file));
    }

    private function createFile(string $extension): ArsipFile
    {
        $unit = Unit::query()->create([
            'kode' => 'UNIT',
            'nama' => 'Unit Test',
            'tipe' => 'unit',
            'status' => 'active',
        ]);
        $jra = JadwalRetensi::query()->create([
            'kode' => 'JRA-U',
            'nama' => 'JRA Unit',
            'retensi_aktif_tahun' => 1,
            'retensi_inaktif_tahun' => 1,
            'nasib_akhir' => 'PERMANEN',
            'status' => 'active',
        ]);
        $klasifikasi = KlasifikasiArsip::query()->create([
            'jadwal_retensi_id' => $jra->id,
            'kode' => 'KLS-U',
            'nama' => 'Klasifikasi Unit',
            'status' => 'active',
        ]);
        $user = User::factory()->create(['status' => 'active']);
        $arsip = Arsip::query()->create([
            'uuid' => (string) Str::uuid(),
            'unit_id' => $unit->id,
            'klasifikasi_arsip_id' => $klasifikasi->id,
            'created_by' => $user->id,
            'nomor_arsip' => 'OCR/'.Str::upper(Str::random(6)),
            'judul' => 'OCR Unit Test',
            'tipe_arsip' => 'DINAMIS',
            'status_arsip' => 'AKTIF',
            'tingkat_akses' => 'INTERNAL',
            'ocr_status' => 'PENDING',
        ]);

        return ArsipFile::query()->create([
            'arsip_id' => $arsip->id,
            'uploaded_by' => $user->id,
            'disk' => 'local',
            'path' => 'ocr/test.'.$extension,
            'original_name' => 'test.'.$extension,
            'mime_type' => 'application/octet-stream',
            'extension' => $extension,
            'size' => 10,
            'checksum_sha256' => hash('sha256', $extension),
            'is_primary' => true,
            'encrypted' => false,
        ]);
    }
}
