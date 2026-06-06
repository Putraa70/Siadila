<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Arsip;
use App\Models\Unit;
use Database\Seeders\RolePermissionSeeder;

class PeminjamanTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_peminjaman_and_evaluate_command_marks_overdue()
    {
        $this->seed(RolePermissionSeeder::class);

        $user = User::factory()->create();
        $user->assignRole('User');
        $unit = Unit::create(['kode' => 'U-1', 'nama' => 'Unit 1', 'tipe' => 'UNIT', 'status' => 'ACTIVE']);
        $jadwal = \App\Models\JadwalRetensi::create([
            'kode' => 'JR-1',
            'nama' => 'JR 1',
            'retensi_aktif_tahun' => 1,
            'retensi_inaktif_tahun' => 1,
            'nasib_akhir' => 'MUSNAH',
            'status' => 'ACTIVE',
        ]);

        $kl = \App\Models\KlasifikasiArsip::create(['kode' => 'K-1', 'nama' => 'Klasifikasi 1', 'status' => 'ACTIVE', 'jadwal_retensi_id' => $jadwal->id]);
        $arsip = Arsip::create([
            'uuid' => \Str::uuid(),
            'unit_id' => $unit->id,
            'klasifikasi_arsip_id' => $kl->id,
            'created_by' => $user->id,
            'nomor_arsip' => 'NA-1',
            'judul' => 'Test Arsip',
        ]);

        $this->actingAs($user)->post(route('peminjaman.store'), [
            'arsip_id' => $arsip->id,
            'tujuan' => 'Keperluan pengujian peminjaman',
            'tanggal_jatuh_tempo' => now()->subDays(2)->toDateTimeString(),
        ])->assertRedirect();

        // Simulate approval to set status to DIPINJAM so evaluate will mark it late
        $p = \App\Models\Peminjaman::first();
        $p->status = \App\Models\Peminjaman::STATUS_DIPINJAM;
        $p->tanggal_pinjam = now()->subDays(5);
        $p->save();

        $this->artisan('peminjaman:evaluate')->assertExitCode(0);

        $this->assertDatabaseHas('peminjamans', ['status' => 'TERLAMBAT']);
    }
}
