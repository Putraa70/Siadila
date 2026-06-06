<?php

namespace Tests\Feature;

use App\Models\Arsip;
use App\Models\Disposisi;
use App\Models\JadwalRetensi;
use App\Models\KlasifikasiArsip;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\UnitSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class DisposisiWorkflowTest extends TestCase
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
            'kode' => 'JRA-DISP',
            'nama' => 'Retensi Disposisi',
            'retensi_aktif_tahun' => 1,
            'retensi_inaktif_tahun' => 1,
            'nasib_akhir' => 'PERMANEN',
            'status' => 'active',
        ]);

        $this->klasifikasi = KlasifikasiArsip::query()->create([
            'jadwal_retensi_id' => $jra->id,
            'kode' => 'D-001',
            'nama' => 'Disposisi Test',
            'status' => 'active',
        ]);
    }

    public function test_admin_unit_can_create_disposisi_and_authorized_operator_can_approve(): void
    {
        $adminUnit = $this->createUserWithRole('Admin Unit', 'admin.unit@example.test');
        $operator = $this->createUserWithRole('Super Admin', 'operator@example.test');
        $recipient = $this->createUserWithRole('User', 'user@example.test');

        $arsip = Arsip::query()->create([
            'uuid' => Str::uuid(),
            'unit_id' => $this->unit->id,
            'klasifikasi_arsip_id' => $this->klasifikasi->id,
            'created_by' => $adminUnit->id,
            'nomor_arsip' => 'DISP/0001',
            'nomor_surat' => 'DISP-2026/01',
            'judul' => 'Disposisi Test',
            'perihal' => 'Pengujian workflow disposisi',
            'tipe_arsip' => 'DINAMIS',
            'kategori_arsip' => 'Umum',
            'status_arsip' => 'AKTIF',
            'tanggal_surat' => now()->toDateString(),
            'tanggal_terima' => now()->toDateString(),
            'pengirim' => 'Unit A',
            'penerima' => 'Unit B',
            'tingkat_akses' => 'INTERNAL',
            'retensi_due_at' => now()->addYear()->toDateString(),
        ]);

        $this->actingAs($adminUnit)
            ->post(route('disposisi.store'), [
                'arsip_id' => $arsip->id,
                'to_user_id' => $recipient->id,
                'prioritas' => Disposisi::PRIORITY_NORMAL,
                'instruksi' => 'Mohon ditindaklanjuti segera.',
                'catatan' => 'Tolong follow-up.',
                'due_at' => now()->addDays(7)->toDateString(),
            ])
            ->assertRedirect();

        $disposisi = Disposisi::query()->firstOrFail();

        $this->assertSame(Disposisi::STATUS_PENDING, $disposisi->status);
        $this->assertSame($recipient->id, $disposisi->to_user_id);
        $this->assertDatabaseHas('disposisi_logs', [
            'disposisi_id' => $disposisi->id,
            'to_status' => Disposisi::STATUS_PENDING,
        ]);

        $this->actingAs($operator)
            ->post(route('disposisi.approve', $disposisi), [
                'catatan' => 'Disetujui, proses ke tahap berikutnya.',
            ])
            ->assertRedirect(route('disposisi.show', $disposisi));

        $this->assertSame(Disposisi::STATUS_DIPROSES, $disposisi->refresh()->status);
        $this->assertDatabaseHas('disposisi_logs', [
            'disposisi_id' => $disposisi->id,
            'to_status' => Disposisi::STATUS_DIPROSES,
        ]);
    }

    public function test_authorized_operator_can_forward_and_recipient_can_complete_disposisi(): void
    {
        $adminUnit = $this->createUserWithRole('Admin Unit', 'admin.unit2@example.test');
        $operator = $this->createUserWithRole('Super Admin', 'operator2@example.test');
        $recipientA = $this->createUserWithRole('User', 'recipient.a@example.test');
        $recipientB = $this->createUserWithRole('User', 'recipient.b@example.test');

        $arsip = Arsip::query()->create([
            'uuid' => '\Illuminate\Support\Str::uuid()',
            'unit_id' => $this->unit->id,
            'klasifikasi_arsip_id' => $this->klasifikasi->id,
            'created_by' => $adminUnit->id,
            'nomor_arsip' => 'DISP/0002',
            'nomor_surat' => 'DISP-2026/02',
            'judul' => 'Disposisi Test 2',
            'perihal' => 'Pengujian alur forward',
            'tipe_arsip' => 'DINAMIS',
            'kategori_arsip' => 'Umum',
            'status_arsip' => 'AKTIF',
            'tanggal_surat' => now()->toDateString(),
            'tanggal_terima' => now()->toDateString(),
            'pengirim' => 'Unit A',
            'penerima' => 'Unit B',
            'tingkat_akses' => 'INTERNAL',
            'retensi_due_at' => now()->addYear()->toDateString(),
        ]);

        $disposisi = Disposisi::query()->create([
            'arsip_id' => $arsip->id,
            'from_user_id' => $adminUnit->id,
            'to_user_id' => $recipientA->id,
            'from_unit_id' => $adminUnit->unit_id,
            'to_unit_id' => $recipientA->unit_id,
            'status' => Disposisi::STATUS_PENDING,
            'prioritas' => Disposisi::PRIORITY_NORMAL,
            'instruksi' => 'Lakukan verifikasi awal.',
            'due_at' => now()->addDays(7)->toDateString(),
        ]);

        $this->actingAs($operator)
            ->post(route('disposisi.forward', $disposisi), [
                'to_user_id' => $recipientB->id,
                'to_unit_id' => $recipientB->unit_id,
                'catatan' => 'Lanjutkan ke unit lain.',
            ])
            ->assertRedirect(route('disposisi.show', $disposisi));

        $this->assertSame(Disposisi::STATUS_DIPROSES, $disposisi->refresh()->status);
        $this->assertSame($recipientB->id, $disposisi->to_user_id);
        $this->assertDatabaseHas('disposisi_logs', [
            'disposisi_id' => $disposisi->id,
            'to_status' => Disposisi::STATUS_DIPROSES,
        ]);

        $this->actingAs($recipientB)
            ->post(route('disposisi.complete', $disposisi), [
                'catatan' => 'Selesai ditindaklanjuti.',
            ])
            ->assertRedirect(route('disposisi.show', $disposisi));

        $this->assertSame(Disposisi::STATUS_SELESAI, $disposisi->refresh()->status);
        $this->assertDatabaseHas('disposisi_logs', [
            'disposisi_id' => $disposisi->id,
            'to_status' => Disposisi::STATUS_SELESAI,
        ]);
    }

    private function createUserWithRole(string $role, string $email): User
    {
        $user = User::factory()->create([
            'email' => $email,
            'status' => 'active',
            'unit_id' => $this->unit->id,
        ]);

        $user->assignRole($role);

        return $user;
    }
}
