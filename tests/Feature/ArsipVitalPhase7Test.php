<?php

namespace Tests\Feature;

use App\Models\AccessRequest;
use App\Models\Arsip;
use App\Models\ArsipFile;
use App\Models\JadwalRetensi;
use App\Models\KlasifikasiArsip;
use App\Models\Unit;
use App\Models\User;
use App\Modules\ArsipVital\Services\BackupService;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\UnitSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ArsipVitalPhase7Test extends TestCase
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
            'kode' => 'JRA-VTL',
            'nama' => 'Retensi Vital',
            'retensi_aktif_tahun' => 5,
            'retensi_inaktif_tahun' => 5,
            'nasib_akhir' => 'PERMANEN',
            'status' => 'active',
        ]);
        $this->klasifikasi = KlasifikasiArsip::query()->create([
            'jadwal_retensi_id' => $jra->id,
            'kode' => 'VTL-001',
            'nama' => 'Vital Test',
            'status' => 'active',
        ]);
    }

    public function test_user_can_request_temporary_access_and_download_vital_archive_after_approval(): void
    {
        Storage::fake('local');

        $user = User::factory()->create(['unit_id' => $this->unit->id, 'status' => 'active']);
        $user->assignRole('User');
        $arsiparis = User::factory()->create(['unit_id' => $this->unit->id, 'status' => 'active']);
        $arsiparis->assignRole('Arsiparis');
        $arsip = $this->vitalArchive($arsiparis);

        Storage::disk('local')->put("arsip/{$arsip->uuid}/vital.pdf", '%PDF-1.4 vital');
        $file = ArsipFile::query()->create([
            'arsip_id' => $arsip->id,
            'uploaded_by' => $arsiparis->id,
            'disk' => 'local',
            'path' => "arsip/{$arsip->uuid}/vital.pdf",
            'original_name' => 'vital.pdf',
            'mime_type' => 'application/pdf',
            'extension' => 'pdf',
            'size' => 14,
            'checksum_sha256' => hash('sha256', 'vital'),
            'is_primary' => true,
            'encrypted' => false,
        ]);

        $this->actingAs($user)
            ->post(route('arsip-vital.request-access', $arsip), ['alasan' => 'Audit internal'])
            ->assertRedirect(route('arsip-vital.show', $arsip));

        $accessRequest = AccessRequest::query()->firstOrFail();

        $this->actingAs($arsiparis)
            ->post(route('arsip-vital.access.approve', $accessRequest))
            ->assertRedirect();

        $this->assertDatabaseHas('access_requests', [
            'arsip_id' => $arsip->id,
            'requested_by' => $user->id,
            'status' => 'DISETUJUI',
        ]);

        $this->actingAs($user)
            ->get(route('arsip-vital.files.download', $file))
            ->assertOk();

        $this->assertDatabaseHas('access_logs', ['arsip_id' => $arsip->id, 'aksi' => 'DOWNLOAD']);
    }

    public function test_vital_archive_cannot_be_transferred_or_destroyed(): void
    {
        $arsiparis = User::factory()->create(['unit_id' => $this->unit->id, 'status' => 'active']);
        $arsiparis->assignRole('Arsiparis');
        $arsip = $this->vitalArchive($arsiparis);

        $this->actingAs($arsiparis)
            ->post(route('arsip.transfer', $arsip), ['catatan' => 'Tidak boleh'])
            ->assertForbidden();

        $this->actingAs($arsiparis)
            ->post(route('pemusnahan.store'), ['arsip_id' => $arsip->id, 'alasan' => 'Tidak boleh'])
            ->assertForbidden();
    }

    public function test_backup_and_recovery_logs_are_recorded(): void
    {
        $arsiparis = User::factory()->create(['unit_id' => $this->unit->id, 'status' => 'active']);
        $arsiparis->assignRole('Arsiparis');
        $arsip = $this->vitalArchive($arsiparis);

        app(BackupService::class)->record('DATABASE', 'backups/db.sql', 1024, 'SUCCESS');

        $this->actingAs($arsiparis)
            ->post(route('security.recovery.request', $arsip), ['alasan' => 'Recovery test'])
            ->assertRedirect(route('security.recoveries'));

        $this->assertDatabaseHas('backup_logs', ['jenis_backup' => 'DATABASE', 'status' => 'SUCCESS']);
        $this->assertDatabaseHas('recovery_logs', ['arsip_id' => $arsip->id, 'status' => 'REQUESTED']);
    }

    public function test_arsiparis_can_manage_vital_archive_without_hard_delete(): void
    {
        Queue::fake();
        Storage::fake('local');

        $arsiparis = User::factory()->create(['unit_id' => $this->unit->id, 'status' => 'active']);
        $arsiparis->assignRole('Arsiparis');

        $payload = [
            'unit_id' => $this->unit->id,
            'klasifikasi_arsip_id' => $this->klasifikasi->id,
            'nomor_surat' => 'VTL/CREATE/001',
            'judul' => 'Dokumen Vital Operasional',
            'perihal' => 'Kontrol vital',
            'tipe_arsip' => 'VITAL',
            'kategori_arsip' => 'Akta',
            'media_arsip' => 'DIGITAL',
            'status_arsip' => 'AKTIF',
            'tanggal_surat' => now()->toDateString(),
            'tanggal_terima' => now()->toDateString(),
            'pengirim' => 'Dekan',
            'penerima' => 'Arsiparis',
            'tingkat_akses' => 'SANGAT_RAHASIA',
            'file' => UploadedFile::fake()->create('vital-awal.pdf', 24, 'application/pdf'),
            'change_note' => 'Berkas awal vital',
            'is_primary' => true,
        ];

        $this->actingAs($arsiparis)
            ->get(route('arsip-vital.create'))
            ->assertOk();

        $this->actingAs($arsiparis)
            ->post(route('arsip-vital.store'), $payload)
            ->assertRedirect();

        $arsip = Arsip::query()
            ->where('judul', 'Dokumen Vital Operasional')
            ->firstOrFail();

        $this->assertSame('VITAL', $arsip->tipe_arsip);
        $this->assertDatabaseHas('arsip_files', [
            'arsip_id' => $arsip->id,
            'original_name' => 'vital-awal.pdf',
            'is_primary' => true,
        ]);

        $this->actingAs($arsiparis)
            ->get(route('arsip-vital.show', $arsip))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('ArsipVital/Show')
                ->where('item.files.0.original_name', 'vital-awal.pdf')
            );

        $this->actingAs($arsiparis)
            ->get(route('arsip-vital.edit', $arsip))
            ->assertOk();

        $updatePayload = collect($payload)
            ->except(['file', 'change_note', 'is_primary'])
            ->merge([
                'judul' => 'Dokumen Vital Operasional Updated',
                'status_arsip' => 'INAKTIF',
                'tingkat_akses' => 'RAHASIA',
            ])
            ->all();

        $this->actingAs($arsiparis)
            ->put(route('arsip-vital.update', $arsip), $updatePayload)
            ->assertRedirect(route('arsip-vital.show', $arsip));

        $this->assertDatabaseHas('arsips', [
            'id' => $arsip->id,
            'judul' => 'Dokumen Vital Operasional Updated',
            'tipe_arsip' => 'VITAL',
            'status_arsip' => 'INAKTIF',
        ]);

        $this->actingAs($arsiparis)
            ->delete(route('arsip-vital.archive', $arsip))
            ->assertRedirect(route('arsip-vital.index'));

        $this->assertSoftDeleted('arsips', ['id' => $arsip->id, 'tipe_arsip' => 'VITAL']);
        $this->assertNotNull(Arsip::withTrashed()->find($arsip->id));

        $this->actingAs($arsiparis)
            ->post(route('arsip-vital.restore', $arsip->id))
            ->assertRedirect(route('arsip-vital.show', $arsip->id));

        $this->assertFalse(Arsip::query()->findOrFail($arsip->id)->trashed());
    }

    public function test_arsiparis_has_full_access_control_on_vital_archive_detail(): void
    {
        $arsiparis = User::factory()->create(['unit_id' => $this->unit->id, 'status' => 'active']);
        $arsiparis->assignRole('Arsiparis');
        $arsip = $this->vitalArchive($arsiparis);

        $this->actingAs($arsiparis)
            ->get(route('arsip-vital.show', $arsip))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('ArsipVital/Show')
                ->where('hasFullAccess', true)
                ->where('canDownload', true)
                ->where('metadataRestricted', false)
            );
    }

    private function vitalArchive(User $creator): Arsip
    {
        return Arsip::query()->create([
            'uuid' => (string) Str::uuid(),
            'unit_id' => $this->unit->id,
            'klasifikasi_arsip_id' => $this->klasifikasi->id,
            'created_by' => $creator->id,
            'nomor_arsip' => 'VTL/'.Str::upper(Str::random(6)),
            'nomor_surat' => 'VTL/001',
            'judul' => 'Akta Vital Test',
            'tipe_arsip' => 'VITAL',
            'kategori_arsip' => 'Akta',
            'status_arsip' => 'AKTIF',
            'tanggal_surat' => now()->toDateString(),
            'tanggal_terima' => now()->toDateString(),
            'tingkat_akses' => 'SANGAT_RAHASIA',
            'ocr_status' => 'PENDING',
        ]);
    }
}
