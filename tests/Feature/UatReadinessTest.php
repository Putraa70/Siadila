<?php

namespace Tests\Feature;

use App\Models\Arsip;
use App\Models\JadwalRetensi;
use App\Models\KlasifikasiArsip;
use App\Models\Pemusnahan;
use App\Models\Unit;
use App\Models\User;
use App\Modules\Dashboard\Services\DashboardService;
use App\Modules\Laporan\Services\ReportService;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\UnitSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UatReadinessTest extends TestCase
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

        $this->unit = Unit::query()->firstOrFail();

        $jra = JadwalRetensi::query()->create([
            'kode' => 'JRA-UAT',
            'nama' => 'JRA UAT',
            'retensi_aktif_tahun' => 5,
            'retensi_inaktif_tahun' => 5,
            'nasib_akhir' => 'PERMANEN',
            'status' => 'active',
        ]);

        $this->klasifikasi = KlasifikasiArsip::query()->create([
            'jadwal_retensi_id' => $jra->id,
            'kode' => 'UAT-001',
            'nama' => 'Klasifikasi UAT',
            'status' => 'active',
        ]);
    }

    public function test_arsip_report_contains_physical_metadata_fields(): void
    {
        $admin = $this->userWithRole('Super Admin');
        $arsip = $this->createArsip($admin, [
            'nomor_arsip' => 'UAT/FISIK/001',
            'nomor_agenda' => 'AGD/UAT/001',
            'unit_pengolah' => 'Unit Pengolah UAT',
            'penyimpan_arsip' => 'Ruang Arsip UAT',
            'media_arsip' => 'FISIK_DAN_DIGITAL',
            'jumlah_berkas' => 7,
            'gedung' => 'Gedung UAT',
            'ruangan' => 'Ruang 101',
            'lemari' => 'Lemari A',
            'rak' => 'Rak 2',
            'box' => 'Box 3',
            'folder' => 'Folder UAT',
            'lokasi_fisik' => 'Gedung UAT / Ruang 101 / Lemari A / Rak 2 / Box 3 / Folder UAT',
        ]);

        $rows = app(ReportService::class)->rows('arsip');
        $row = $rows->firstWhere('nomor_arsip', $arsip->nomor_arsip);

        $this->assertNotNull($row);
        $this->assertSame('AGD/UAT/001', $row['nomor_agenda']);
        $this->assertSame('Unit Pengolah UAT', $row['unit_pengolah']);
        $this->assertSame('Ruang Arsip UAT', $row['penyimpan_arsip']);
        $this->assertSame('FISIK_DAN_DIGITAL', $row['media_arsip']);
        $this->assertSame(7, $row['jumlah_berkas']);
        $this->assertSame('Gedung UAT', $row['gedung']);
        $this->assertSame('Ruang 101', $row['ruangan']);
        $this->assertSame('Lemari A', $row['lemari']);
        $this->assertSame('Rak 2', $row['rak']);
        $this->assertSame('Box 3', $row['box']);
        $this->assertSame('Folder UAT', $row['folder']);
        $this->assertSame('Gedung UAT / Ruang 101 / Lemari A / Rak 2 / Box 3 / Folder UAT', $row['lokasi_fisik']);
    }

    public function test_pemusnahan_workflow_cannot_skip_state_or_self_approve(): void
    {
        $requester = $this->userWithRole('Arsiparis');
        $verifier = $this->userWithRole('Super Admin');
        $approver = $this->userWithRole('Super Admin');
        $executor = $this->userWithRole('Arsiparis');
        $arsip = $this->createArsip($requester, ['nomor_arsip' => 'UAT/MUSNAH/001']);

        $this->actingAs($requester)
            ->post(route('pemusnahan.store'), [
                'arsip_id' => $arsip->id,
                'alasan' => 'Retensi sudah habis',
            ])
            ->assertRedirect();

        $pemusnahan = Pemusnahan::query()->where('arsip_id', $arsip->id)->firstOrFail();

        $this->assertSame(Pemusnahan::STATUS_DIAJUKAN, $pemusnahan->status);

        $this->actingAs($requester)
            ->post(route('pemusnahan.verify', $pemusnahan))
            ->assertForbidden();

        $this->actingAs($executor)
            ->post(route('pemusnahan.destroy-record', $pemusnahan))
            ->assertForbidden();

        $this->actingAs($verifier)
            ->post(route('pemusnahan.verify', $pemusnahan))
            ->assertRedirect();

        $pemusnahan->refresh();
        $this->assertSame(Pemusnahan::STATUS_DIVERIFIKASI, $pemusnahan->status);
        $this->assertSame($verifier->id, $pemusnahan->verified_by);

        $this->actingAs($verifier)
            ->post(route('pemusnahan.approve', $pemusnahan), ['nomor_berita_acara' => 'BA-UAT-SELF'])
            ->assertForbidden();

        $this->actingAs($approver)
            ->post(route('pemusnahan.approve', $pemusnahan), ['nomor_berita_acara' => 'BA-UAT-001'])
            ->assertRedirect();

        $pemusnahan->refresh();
        $this->assertSame(Pemusnahan::STATUS_DISETUJUI, $pemusnahan->status);
        $this->assertSame($approver->id, $pemusnahan->approved_by);

        $this->actingAs($approver)
            ->post(route('pemusnahan.destroy-record', $pemusnahan))
            ->assertForbidden();

        $this->actingAs($executor)
            ->post(route('pemusnahan.destroy-record', $pemusnahan))
            ->assertRedirect();

        $this->assertSame(Pemusnahan::STATUS_DIMUSNAHKAN, $pemusnahan->refresh()->status);
    }

    public function test_dashboard_archive_metrics_are_scoped_by_user_visibility(): void
    {
        $creator = $this->userWithRole('Super Admin');
        $user = $this->userWithRole('User');

        $this->createArsip($creator, [
            'nomor_arsip' => 'UAT/PUBLIK/001',
            'tipe_arsip' => 'DINAMIS',
            'tingkat_akses' => 'PUBLIK',
        ]);
        $this->createArsip($creator, [
            'nomor_arsip' => 'UAT/RAHASIA/001',
            'tipe_arsip' => 'DINAMIS',
            'tingkat_akses' => 'RAHASIA',
        ]);
        $this->createArsip($creator, [
            'nomor_arsip' => 'UAT/VITAL/001',
            'tipe_arsip' => 'VITAL',
            'tingkat_akses' => 'PUBLIK',
        ]);

        $metrics = app(DashboardService::class)->phaseOneMetrics($user);

        $this->assertFalse($metrics['canViewSystemMetrics']);
        $this->assertNull($metrics['totalUsers']);
        $this->assertSame(1, $metrics['totalArsips']);
        $this->assertSame(1, $metrics['dynamicArsips']);
        $this->assertSame(0, $metrics['vitalArsips']);
        $this->assertSame(0, $metrics['restrictedArsips']);
    }

    public function test_user_management_is_single_role_and_super_admin_only(): void
    {
        $admin = $this->userWithRole('Super Admin');
        $arsiparis = $this->userWithRole('Arsiparis');

        $this->actingAs($arsiparis)
            ->get(route('users.index'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->post(route('users.store'), [
                'unit_id' => $this->unit->id,
                'name' => 'Multi Role Attempt',
                'email' => 'multi-role@example.test',
                'password' => 'Password123',
                'password_confirmation' => 'Password123',
                'status' => 'active',
                'roles' => ['Arsiparis', 'Admin Unit'],
            ])
            ->assertSessionHasErrors(['role', 'roles']);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createArsip(User $creator, array $overrides = []): Arsip
    {
        return Arsip::query()->create(array_merge([
            'uuid' => (string) str()->uuid(),
            'unit_id' => $creator->unit_id ?? $this->unit->id,
            'klasifikasi_arsip_id' => $this->klasifikasi->id,
            'created_by' => $creator->id,
            'nomor_arsip' => 'UAT/'.str()->upper(str()->random(8)),
            'nomor_surat' => 'SURAT/UAT/001',
            'judul' => 'Arsip UAT',
            'perihal' => 'UAT',
            'deskripsi' => 'Fixture UAT',
            'tipe_arsip' => 'DINAMIS',
            'kategori_arsip' => 'Akademik',
            'status_arsip' => 'AKTIF',
            'tanggal_surat' => now()->toDateString(),
            'tanggal_terima' => now()->toDateString(),
            'pengirim' => 'Unit UAT',
            'penerima' => 'SIADILA',
            'tingkat_akses' => 'PUBLIK',
            'ocr_status' => 'PENDING',
        ], $overrides));
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create([
            'unit_id' => $this->unit->id,
            'status' => 'active',
        ]);

        $user->assignRole($role);

        return $user;
    }
}
