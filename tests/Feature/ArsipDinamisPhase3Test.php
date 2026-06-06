<?php

namespace Tests\Feature;

use App\Models\Arsip;
use App\Models\ArsipFile;
use App\Models\JadwalRetensi;
use App\Models\KlasifikasiArsip;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\UnitSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ArsipDinamisPhase3Test extends TestCase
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
            'kode' => 'JRA-P3',
            'nama' => 'Retensi Phase 3',
            'retensi_aktif_tahun' => 2,
            'retensi_inaktif_tahun' => 3,
            'nasib_akhir' => 'PERMANEN',
            'status' => 'active',
        ]);
        $this->klasifikasi = KlasifikasiArsip::query()->create([
            'jadwal_retensi_id' => $jra->id,
            'kode' => 'P3-001',
            'nama' => 'Klasifikasi Phase 3',
            'status' => 'active',
        ]);
    }

    public function test_super_admin_can_create_arsip_with_auto_number_and_retention(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)->get(route('arsip-dinamis.index'))->assertOk();

        $this->actingAs($admin)
            ->post(route('arsip-dinamis.store'), $this->payload())
            ->assertRedirect();

        $arsip = Arsip::query()->where('judul', 'Arsip Dinamis Phase 3')->firstOrFail();

        $this->assertStringStartsWith('ARSIP/SIADILA-HQ/', $arsip->nomor_arsip);
        $this->assertSame('2029-01-15', $arsip->retensi_due_at->toDateString());
        $this->assertSame($admin->id, $arsip->created_by);
    }

    public function test_super_admin_can_upload_files_and_create_versions(): void
    {
        Storage::fake('local');
        $admin = $this->superAdmin();
        $arsip = $this->createArsip($admin);

        $this->actingAs($admin)
            ->post(route('arsip-dinamis.files.store', $arsip), [
                'file' => UploadedFile::fake()->create('dokumen.pdf', 128, 'application/pdf'),
                'change_note' => 'Versi awal',
                'is_primary' => true,
            ])
            ->assertRedirect(route('arsip-dinamis.show', $arsip));

        $this->assertDatabaseHas('arsip_files', [
            'arsip_id' => $arsip->id,
            'original_name' => 'dokumen.pdf',
            'is_primary' => true,
        ]);
        $this->assertDatabaseHas('arsip_versions', [
            'arsip_id' => $arsip->id,
            'version_number' => 1,
            'change_note' => 'Versi awal',
        ]);

        $this->actingAs($admin)
            ->post(route('arsip-dinamis.files.store', $arsip), [
                'file' => UploadedFile::fake()->create('dokumen-revisi.pdf', 64, 'application/pdf'),
                'change_note' => 'Revisi metadata file',
            ])
            ->assertRedirect(route('arsip-dinamis.show', $arsip));

        $this->assertDatabaseHas('arsip_versions', [
            'arsip_id' => $arsip->id,
            'version_number' => 2,
        ]);
    }

    public function test_super_admin_can_create_arsip_with_initial_file_visible_on_detail(): void
    {
        Storage::fake('local');
        $admin = $this->superAdmin();

        $this->actingAs($admin)
            ->post(route('arsip-dinamis.store'), [
                ...$this->payload(),
                'file' => UploadedFile::fake()->create('berkas-awal.pdf', 64, 'application/pdf'),
                'change_note' => 'Berkas awal dari form create',
                'is_primary' => true,
            ])
            ->assertRedirect();

        $arsip = Arsip::query()->where('judul', 'Arsip Dinamis Phase 3')->firstOrFail();

        $this->assertDatabaseHas('arsip_files', [
            'arsip_id' => $arsip->id,
            'original_name' => 'berkas-awal.pdf',
            'is_primary' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('arsip-dinamis.show', $arsip))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('ArsipDinamis/Show')
                ->where('item.files.0.original_name', 'berkas-awal.pdf')
            );
    }

    public function test_super_admin_can_download_delete_and_restore_arsip(): void
    {
        Storage::fake('local');
        $admin = $this->superAdmin();
        $arsip = $this->createArsip($admin);

        $this->actingAs($admin)
            ->post(route('arsip-dinamis.files.store', $arsip), [
                'file' => UploadedFile::fake()->create('download.pdf', 20, 'application/pdf'),
            ]);

        $file = ArsipFile::query()->firstOrFail();

        $this->actingAs($admin)
            ->get(route('arsip-dinamis.files.download', $file))
            ->assertOk();

        $this->actingAs($admin)
            ->delete(route('arsip-dinamis.destroy', $arsip))
            ->assertRedirect(route('arsip-dinamis.index'));
        $this->assertSoftDeleted($arsip);

        $this->actingAs($admin)
            ->post(route('arsip-dinamis.restore', $arsip->id))
            ->assertRedirect();
        $this->assertNull($arsip->refresh()->deleted_at);
    }

    public function test_user_without_permission_cannot_create_arsip(): void
    {
        $user = User::factory()->create(['status' => 'active']);
        $user->assignRole('User');

        $this->actingAs($user)
            ->post(route('arsip-dinamis.store'), $this->payload())
            ->assertForbidden();
    }

    private function createArsip(User $admin): Arsip
    {
        $this->actingAs($admin)->post(route('arsip-dinamis.store'), $this->payload());

        return Arsip::query()->latest()->firstOrFail();
    }

    private function payload(): array
    {
        return [
            'unit_id' => $this->unit->id,
            'klasifikasi_arsip_id' => $this->klasifikasi->id,
            'nomor_surat' => 'P3/001/2024',
            'judul' => 'Arsip Dinamis Phase 3',
            'perihal' => 'Pengujian arsip dinamis',
            'deskripsi' => 'Dokumen test untuk Phase 3.',
            'tipe_arsip' => 'DINAMIS',
            'kategori_arsip' => 'Akademik',
            'status_arsip' => 'AKTIF',
            'tanggal_surat' => '2024-01-15',
            'tanggal_terima' => '2024-01-16',
            'pengirim' => 'Akademik',
            'penerima' => 'Arsiparis',
            'tingkat_akses' => 'INTERNAL',
        ];
    }

    private function superAdmin(): User
    {
        $admin = User::factory()->create(['status' => 'active']);
        $admin->assignRole('Super Admin');

        return $admin;
    }
}
