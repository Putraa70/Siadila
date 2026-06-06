<?php

namespace Tests\Feature;

use App\Models\Arsip;
use App\Models\Disposisi;
use App\Models\JadwalRetensi;
use App\Models\KlasifikasiArsip;
use App\Models\Peminjaman;
use App\Models\Pemusnahan;
use App\Models\Retensi;
use App\Models\ScheduledReport;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\UnitSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase9MonitoringReportingTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            UnitSeeder::class,
            RolePermissionSeeder::class,
        ]);

        $this->admin = User::factory()->create(['status' => 'active']);
        $this->admin->assignRole('Super Admin');

        $this->createReportFixture();
    }

    public function test_super_admin_can_access_phase_9_centers(): void
    {
        $this->actingAs($this->admin)
            ->get(route('executive.dashboard'))
            ->assertOk();

        $this->actingAs($this->admin)
            ->get(route('analytics.index'))
            ->assertOk();

        $this->actingAs($this->admin)
            ->get(route('audit.index'))
            ->assertOk();

        $this->actingAs($this->admin)
            ->get(route('monitoring.index'))
            ->assertOk();

        $this->actingAs($this->admin)
            ->get(route('reports.index'))
            ->assertOk();
    }

    public function test_arsiparis_can_access_executive_dashboard(): void
    {
        $arsiparis = User::factory()->create(['status' => 'active']);
        $arsiparis->assignRole('Arsiparis');

        $this->actingAs($arsiparis)
            ->get(route('executive.dashboard'))
            ->assertOk();
    }

    public function test_report_export_and_schedule_create_audit_records(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('reports.export', [
                'jenis_laporan' => 'arsip',
                'format' => 'excel',
            ]));

        $response
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.ms-excel; charset=UTF-8');

        $this->assertStringContainsString('.xls', $response->headers->get('content-disposition'));

        $this->assertDatabaseHas('audit_logs', [
            'log_name' => 'laporan',
            'description' => 'Generate Report',
        ]);

        $this->actingAs($this->admin)
            ->post(route('reports.schedules.store'), [
                'nama' => 'Executive Monthly',
                'jenis_laporan' => 'arsip',
                'frekuensi' => 'BULANAN',
                'email_tujuan' => 'audit@example.test',
                'status' => 'ACTIVE',
            ])
            ->assertRedirect(route('reports.schedules'));

        $this->assertDatabaseHas('scheduled_reports', [
            'nama' => 'Executive Monthly',
            'jenis_laporan' => 'arsip',
            'frekuensi' => 'BULANAN',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'log_name' => 'laporan',
            'description' => 'Schedule Report',
        ]);
    }

    public function test_report_schedule_page_lists_scheduled_reports(): void
    {
        ScheduledReport::query()->create([
            'nama' => 'Weekly Retensi',
            'jenis_laporan' => 'retensi',
            'frekuensi' => 'MINGGUAN',
            'email_tujuan' => 'arsiparis@example.test',
            'status' => 'ACTIVE',
        ]);

        $this->actingAs($this->admin)
            ->get(route('reports.schedules'))
            ->assertOk();
    }

    private function createReportFixture(): void
    {
        $unit = Unit::query()->firstOrCreate(
            ['kode' => 'FK'],
            ['nama' => 'Fakultas Kedokteran', 'tipe' => 'fakultas', 'status' => 'active']
        );

        $jra = JadwalRetensi::query()->create([
            'kode' => 'JRA-P9',
            'nama' => 'JRA Phase 9',
            'retensi_aktif_tahun' => 5,
            'retensi_inaktif_tahun' => 5,
            'nasib_akhir' => 'PERMANEN',
            'status' => 'active',
        ]);

        $klasifikasi = KlasifikasiArsip::query()->create([
            'jadwal_retensi_id' => $jra->id,
            'kode' => 'P9-001',
            'nama' => 'Phase 9 Test',
            'status' => 'active',
        ]);

        $arsip = Arsip::query()->create([
            'uuid' => (string) str()->uuid(),
            'unit_id' => $unit->id,
            'klasifikasi_arsip_id' => $klasifikasi->id,
            'created_by' => $this->admin->id,
            'nomor_arsip' => 'P9/001',
            'nomor_surat' => 'P9/001/S',
            'judul' => 'Arsip Phase 9',
            'tipe_arsip' => 'DINAMIS',
            'kategori_arsip' => 'AKADEMIK',
            'status_arsip' => 'AKTIF',
            'tingkat_akses' => 'BIASA',
            'ocr_status' => 'PENDING',
        ]);

        Disposisi::query()->create([
            'arsip_id' => $arsip->id,
            'from_user_id' => $this->admin->id,
            'to_user_id' => $this->admin->id,
            'from_unit_id' => $unit->id,
            'to_unit_id' => $unit->id,
            'status' => Disposisi::STATUS_PENDING,
            'prioritas' => Disposisi::PRIORITY_NORMAL,
            'instruksi' => 'Telaah',
            'due_at' => now()->addDays(3),
        ]);

        Retensi::query()->create([
            'arsip_id' => $arsip->id,
            'jadwal_retensi_id' => $jra->id,
            'tanggal_mulai' => now(),
            'tanggal_aktif_berakhir' => now()->addYears(5),
            'tanggal_inaktif_berakhir' => now()->addDays(30),
            'rekomendasi' => 'PERMANEN',
            'status' => 'AKTIF',
        ]);

        Peminjaman::query()->create([
            'arsip_id' => $arsip->id,
            'requested_by' => $this->admin->id,
            'approved_by' => $this->admin->id,
            'status' => Peminjaman::STATUS_DIPINJAM,
            'tujuan' => 'Audit',
            'tanggal_pinjam' => now(),
            'tanggal_jatuh_tempo' => now()->addDays(7),
        ]);

        Pemusnahan::query()->create([
            'arsip_id' => $arsip->id,
            'requested_by' => $this->admin->id,
            'status' => Pemusnahan::STATUS_DIAJUKAN,
            'alasan' => 'Fixture',
        ]);
    }
}
