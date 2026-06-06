<?php

namespace Tests\Feature;

use App\Models\Arsip;
use App\Models\Disposisi;
use App\Models\JadwalRetensi;
use App\Models\KlasifikasiArsip;
use App\Models\Peminjaman;
use App\Models\Pemusnahan;
use App\Models\Retensi;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ArsiparisGovernanceRefinementTest extends TestCase
{
    use RefreshDatabase;

    private User $arsiparis;
    private User $requester;
    private Unit $unit;
    private KlasifikasiArsip $klasifikasi;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);

        $this->unit = Unit::query()->create([
            'kode' => 'FK',
            'nama' => 'Fakultas Kedokteran',
            'tipe' => 'fakultas',
            'status' => 'active',
        ]);

        $jra = JadwalRetensi::query()->create([
            'kode' => 'JRA-ARS',
            'nama' => 'JRA Arsiparis',
            'retensi_aktif_tahun' => 5,
            'retensi_inaktif_tahun' => 5,
            'nasib_akhir' => 'PERMANEN',
            'status' => 'active',
        ]);

        $this->klasifikasi = KlasifikasiArsip::query()->create([
            'jadwal_retensi_id' => $jra->id,
            'kode' => 'ARS-001',
            'nama' => 'Governance Arsiparis',
            'status' => 'active',
        ]);

        $this->arsiparis = User::factory()->create([
            'unit_id' => $this->unit->id,
            'status' => 'active',
        ]);
        $this->arsiparis->assignRole('Arsiparis');

        $this->requester = User::factory()->create([
            'unit_id' => $this->unit->id,
            'status' => 'active',
        ]);
        $this->requester->assignRole('User');
    }

    public function test_arsiparis_has_operational_archive_permissions(): void
    {
        $expectedPermissions = [
            'arsip.view',
            'arsip.create',
            'arsip.update',
            'arsip.delete',
            'arsip.restore',
            'arsip.download',
            'arsipstatis.view',
            'arsipstatis.download',
            'search.view',
            'search.reindex',
            'report.view',
            'report.export',
            'arsipvital.view',
            'arsipvital.download',
            'arsipvital.approve',
            'arsipvital.recover',
            'backup.view',
            'backup.restore',
        ];

        foreach ($expectedPermissions as $permission) {
            $this->assertTrue(
                $this->arsiparis->can($permission),
                "Arsiparis should have {$permission}."
            );
        }
    }

    public function test_arsiparis_can_access_executive_dashboard_but_not_analytics_center(): void
    {
        $this->actingAs($this->arsiparis)
            ->get(route('executive.dashboard'))
            ->assertOk();

        $this->actingAs($this->arsiparis)
            ->get(route('analytics.index'))
            ->assertForbidden();
    }

    public function test_arsiparis_cannot_delete_vital_archive(): void
    {
        $vital = $this->archive('VITAL');

        $this->assertTrue(Gate::forUser($this->arsiparis)->allows('view', $vital));
        $this->assertTrue(Gate::forUser($this->arsiparis)->allows('update', $vital));
        $this->assertTrue(Gate::forUser($this->arsiparis)->allows('download', $vital));
        $this->assertFalse(Gate::forUser($this->arsiparis)->allows('delete', $vital));
        $this->assertFalse($this->arsiparis->can('arsipvital.delete'));

        $this->actingAs($this->arsiparis)
            ->delete(route('arsip-dinamis.destroy', $vital))
            ->assertForbidden();

        $this->assertDatabaseHas('arsips', [
            'id' => $vital->id,
            'tipe_arsip' => 'VITAL',
            'deleted_at' => null,
        ]);
    }

    public function test_arsiparis_has_peminjaman_retensi_and_pemusnahan_authority(): void
    {
        $arsip = $this->archive('DINAMIS');
        $peminjaman = Peminjaman::query()->create([
            'arsip_id' => $arsip->id,
            'requested_by' => $this->requester->id,
            'status' => Peminjaman::STATUS_REQUESTED,
            'tujuan' => 'Audit peminjaman',
            'tanggal_pinjam' => now(),
            'tanggal_jatuh_tempo' => now()->addDays(7),
        ]);

        $retensi = Retensi::query()->create([
            'arsip_id' => $arsip->id,
            'jadwal_retensi_id' => $this->klasifikasi->jadwal_retensi_id,
            'tanggal_mulai' => now(),
            'tanggal_aktif_berakhir' => now()->addYear(),
            'tanggal_inaktif_berakhir' => now()->addYears(2),
            'rekomendasi' => 'PERMANEN',
            'status' => 'AKTIF',
        ]);

        $verifier = User::factory()->create(['unit_id' => $this->unit->id, 'status' => 'active']);
        $approver = User::factory()->create(['unit_id' => $this->unit->id, 'status' => 'active']);
        $pemusnahanRequested = Pemusnahan::query()->create([
            'arsip_id' => $arsip->id,
            'requested_by' => $this->requester->id,
            'status' => Pemusnahan::STATUS_DIAJUKAN,
            'alasan' => 'Uji authority',
        ]);
        $pemusnahanVerified = Pemusnahan::query()->create([
            'arsip_id' => $arsip->id,
            'requested_by' => $this->requester->id,
            'verified_by' => $verifier->id,
            'status' => Pemusnahan::STATUS_DIVERIFIKASI,
            'alasan' => 'Uji approval',
        ]);
        $pemusnahanApproved = Pemusnahan::query()->create([
            'arsip_id' => $arsip->id,
            'requested_by' => $this->requester->id,
            'verified_by' => $verifier->id,
            'approved_by' => $approver->id,
            'status' => Pemusnahan::STATUS_DISETUJUI,
            'alasan' => 'Uji eksekusi',
        ]);

        $this->assertTrue(Gate::forUser($this->arsiparis)->allows('view', $peminjaman));
        $this->assertTrue(Gate::forUser($this->arsiparis)->allows('approve', Peminjaman::class));
        $this->assertTrue(Gate::forUser($this->arsiparis)->allows('reject', Peminjaman::class));
        $this->assertTrue(Gate::forUser($this->arsiparis)->allows('return', Peminjaman::class));

        $this->assertTrue(Gate::forUser($this->arsiparis)->allows('view', $retensi));
        $this->assertTrue(Gate::forUser($this->arsiparis)->allows('evaluate', Retensi::class));
        $this->assertTrue(Gate::forUser($this->arsiparis)->allows('transfer', Retensi::class));

        $this->assertTrue(Gate::forUser($this->arsiparis)->allows('create', Pemusnahan::class));
        $this->assertTrue(Gate::forUser($this->arsiparis)->allows('verify', $pemusnahanRequested));
        $this->assertTrue(Gate::forUser($this->arsiparis)->allows('approve', $pemusnahanVerified));
        $this->assertTrue(Gate::forUser($this->arsiparis)->allows('destroyRecord', $pemusnahanApproved));
    }

    public function test_super_admin_and_arsiparis_can_access_pemusnahan_index(): void
    {
        $superAdmin = User::factory()->create(['status' => 'active']);
        $superAdmin->assignRole('Super Admin');

        $this->actingAs($superAdmin)
            ->get(route('pemusnahan.index'))
            ->assertOk();

        $this->actingAs($this->arsiparis)
            ->get(route('pemusnahan.index'))
            ->assertOk();
    }

    public function test_super_admin_and_arsiparis_receive_pemusnahan_workflow_actions(): void
    {
        $arsip = $this->archive('DINAMIS');
        $superAdmin = User::factory()->create(['status' => 'active']);
        $superAdmin->assignRole('Super Admin');

        Pemusnahan::query()->create([
            'arsip_id' => $arsip->id,
            'requested_by' => $this->requester->id,
            'status' => Pemusnahan::STATUS_DIAJUKAN,
            'alasan' => 'Perlu diverifikasi',
        ]);

        $this->actingAs($superAdmin)
            ->get(route('pemusnahan.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Pemusnahan/Index')
                ->where('items.data.0.can.verify', true)
            );

        $this->actingAs($this->arsiparis)
            ->get(route('pemusnahan.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Pemusnahan/Index')
                ->where('items.data.0.can.verify', true)
            );
    }

    public function test_arsiparis_has_disposisi_monitoring_and_follow_up_authority(): void
    {
        $arsip = $this->archive('DINAMIS');
        $disposisi = Disposisi::query()->create([
            'arsip_id' => $arsip->id,
            'from_user_id' => $this->requester->id,
            'to_user_id' => $this->requester->id,
            'from_unit_id' => $this->unit->id,
            'to_unit_id' => $this->unit->id,
            'status' => Disposisi::STATUS_PENDING,
            'prioritas' => Disposisi::PRIORITY_NORMAL,
            'instruksi' => 'Tindak lanjuti',
            'due_at' => now()->addDays(3),
        ]);

        $this->assertTrue(Gate::forUser($this->arsiparis)->allows('view', $disposisi));
        $this->assertTrue(Gate::forUser($this->arsiparis)->allows('create', Disposisi::class));
        $this->assertTrue(Gate::forUser($this->arsiparis)->allows('update', $disposisi));
        $this->assertTrue(Gate::forUser($this->arsiparis)->allows('approve', $disposisi));
        $this->assertTrue(Gate::forUser($this->arsiparis)->allows('reject', $disposisi));
    }

    private function archive(string $type): Arsip
    {
        return Arsip::query()->create([
            'uuid' => (string) str()->uuid(),
            'unit_id' => $this->unit->id,
            'klasifikasi_arsip_id' => $this->klasifikasi->id,
            'created_by' => $this->arsiparis->id,
            'nomor_arsip' => "ARS/{$type}/001",
            'nomor_surat' => "SURAT/{$type}/001",
            'judul' => "Arsip {$type}",
            'tipe_arsip' => $type,
            'kategori_arsip' => 'AKADEMIK',
            'status_arsip' => 'AKTIF',
            'tingkat_akses' => 'RAHASIA',
            'ocr_status' => 'PENDING',
        ]);
    }
}
