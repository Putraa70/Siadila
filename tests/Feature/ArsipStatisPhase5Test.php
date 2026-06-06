<?php

namespace Tests\Feature;

use App\Models\Arsip;
use App\Models\ArsipFile;
use App\Models\ArsipVersion;
use App\Models\JadwalRetensi;
use App\Models\KlasifikasiArsip;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\UnitSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ArsipStatisPhase5Test extends TestCase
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
            'kode' => 'JRA-P5',
            'nama' => 'Retensi Phase 5',
            'retensi_aktif_tahun' => 5,
            'retensi_inaktif_tahun' => 5,
            'nasib_akhir' => 'PERMANEN',
            'status' => 'active',
        ]);
        $this->klasifikasi = KlasifikasiArsip::query()->create([
            'jadwal_retensi_id' => $jra->id,
            'kode' => 'P5-001',
            'nama' => 'Klasifikasi Phase 5',
            'status' => 'active',
        ]);
    }

    public function test_arsiparis_can_view_static_archive_index_and_detail(): void
    {
        $user = $this->arsiparis();
        $arsip = $this->createArsip($user, 'STATIS');

        $this->actingAs($user)
            ->get(route('arsip-statis.index'))
            ->assertOk();

        $this->actingAs($user)
            ->get(route('arsip-statis.show', $arsip))
            ->assertOk();
    }

    public function test_static_archive_file_can_be_downloaded_and_audited(): void
    {
        Storage::fake('local');

        $user = $this->arsiparis();
        $arsip = $this->createArsip($user, 'STATIS');
        Storage::disk('local')->put("arsip/{$arsip->uuid}/static.pdf", 'static content');
        $file = ArsipFile::query()->create([
            'arsip_id' => $arsip->id,
            'uploaded_by' => $user->id,
            'disk' => 'local',
            'path' => "arsip/{$arsip->uuid}/static.pdf",
            'original_name' => 'static.pdf',
            'mime_type' => 'application/pdf',
            'extension' => 'pdf',
            'size' => 14,
            'checksum_sha256' => hash('sha256', 'static content'),
            'is_primary' => true,
            'encrypted' => false,
        ]);
        ArsipVersion::query()->create([
            'arsip_id' => $arsip->id,
            'arsip_file_id' => $file->id,
            'version_number' => 1,
            'change_note' => 'Versi statis',
            'metadata_snapshot_json' => $arsip->toArray(),
            'created_by' => $user->id,
            'created_at' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('arsip-statis.files.download', $file))
            ->assertOk();

        $this->assertDatabaseHas('audit_logs', [
            'log_name' => 'arsip-statis',
            'event' => 'file_downloaded',
            'description' => 'Download File Arsip Statis',
        ]);
    }

    public function test_arsiparis_can_operate_static_archive_lifecycle(): void
    {
        Storage::fake('local');

        $user = $this->arsiparis();

        $this->actingAs($user)
            ->post(route('arsip-statis.store'), [
                'unit_id' => $this->unit->id,
                'klasifikasi_arsip_id' => $this->klasifikasi->id,
                'nomor_surat' => 'STATIS/CREATE/2026',
                'judul' => 'Arsip Statis Operasional',
                'tipe_arsip' => 'STATIS',
                'status_arsip' => 'AKTIF',
                'tanggal_surat' => '2026-01-15',
                'tingkat_akses' => 'INTERNAL',
                'file' => UploadedFile::fake()->create('statis-awal.pdf', 16, 'application/pdf'),
                'change_note' => 'Berkas awal statis',
                'is_primary' => true,
            ])
            ->assertRedirect();

        $arsip = Arsip::query()
            ->where('judul', 'Arsip Statis Operasional')
            ->firstOrFail();

        $this->assertSame('STATIS', $arsip->tipe_arsip);
        $this->assertStringStartsWith('STATIS/', $arsip->nomor_arsip);
        $this->assertDatabaseHas('arsip_files', [
            'arsip_id' => $arsip->id,
            'original_name' => 'statis-awal.pdf',
            'is_primary' => true,
        ]);

        $this->actingAs($user)
            ->get(route('arsip-statis.show', $arsip))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('ArsipStatis/Show')
                ->where('item.files.0.original_name', 'statis-awal.pdf')
            );

        $this->actingAs($user)
            ->put(route('arsip-statis.update', $arsip), [
                'unit_id' => $this->unit->id,
                'klasifikasi_arsip_id' => $this->klasifikasi->id,
                'nomor_surat' => 'STATIS/UPDATE/2026',
                'judul' => 'Arsip Statis Diperbarui',
                'tipe_arsip' => 'STATIS',
                'status_arsip' => 'TERINDEKS',
                'tanggal_surat' => '2026-01-16',
                'tingkat_akses' => 'RAHASIA',
            ])
            ->assertRedirect(route('arsip-statis.show', $arsip));

        $this->assertDatabaseHas('arsips', [
            'id' => $arsip->id,
            'judul' => 'Arsip Statis Diperbarui',
            'tipe_arsip' => 'STATIS',
            'status_arsip' => 'TERINDEKS',
        ]);

        $this->actingAs($user)
            ->post(route('arsip-statis.files.store', $arsip), [
                'file' => UploadedFile::fake()->create('statis.pdf', 16, 'application/pdf'),
                'change_note' => 'Versi awal statis',
                'is_primary' => true,
            ])
            ->assertRedirect(route('arsip-statis.show', $arsip));

        $this->assertDatabaseHas('arsip_files', [
            'arsip_id' => $arsip->id,
            'original_name' => 'statis.pdf',
            'is_primary' => true,
        ]);
        $this->assertDatabaseHas('arsip_versions', [
            'arsip_id' => $arsip->id,
            'version_number' => 2,
            'change_note' => 'Versi awal statis',
        ]);

        $this->actingAs($user)
            ->delete(route('arsip-statis.destroy', $arsip))
            ->assertRedirect(route('arsip-statis.index'));

        $this->assertSoftDeleted('arsips', ['id' => $arsip->id]);

        $this->actingAs($user)
            ->post(route('arsip-statis.restore', $arsip->id))
            ->assertRedirect(route('arsip-statis.show', $arsip->id));

        $this->assertNotSoftDeleted('arsips', ['id' => $arsip->id]);
    }

    public function test_dynamic_archive_is_not_available_in_static_archive_routes(): void
    {
        $user = $this->arsiparis();
        $arsip = $this->createArsip($user, 'DINAMIS');

        $this->actingAs($user)
            ->get(route('arsip-statis.show', $arsip))
            ->assertForbidden();
    }

    public function test_user_without_static_archive_permission_is_forbidden(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $user->assignRole('User');

        $this->actingAs($user)
            ->get(route('arsip-statis.index'))
            ->assertForbidden();
    }

    private function createArsip(User $user, string $type): Arsip
    {
        return Arsip::query()->create([
            'uuid' => (string) Str::uuid(),
            'unit_id' => $this->unit->id,
            'klasifikasi_arsip_id' => $this->klasifikasi->id,
            'created_by' => $user->id,
            'nomor_arsip' => "P5/{$type}/".Str::random(8),
            'nomor_surat' => "P5/{$type}/2026",
            'judul' => "Arsip {$type} Phase 5",
            'perihal' => 'Pengujian arsip statis',
            'deskripsi' => 'Dokumen test untuk Phase 5.',
            'tipe_arsip' => $type,
            'kategori_arsip' => 'Akademik',
            'status_arsip' => 'AKTIF',
            'tanggal_surat' => '2026-01-15',
            'tanggal_terima' => '2026-01-16',
            'pengirim' => 'Akademik',
            'penerima' => 'Arsiparis',
            'tingkat_akses' => 'INTERNAL',
            'ocr_status' => 'PENDING',
        ]);
    }

    private function arsiparis(): User
    {
        $user = User::factory()->create(['status' => 'active']);
        $user->assignRole('Arsiparis');

        return $user;
    }
}
