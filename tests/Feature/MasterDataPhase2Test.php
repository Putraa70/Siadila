<?php

namespace Tests\Feature;

use App\Models\JadwalRetensi;
use App\Models\KlasifikasiArsip;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\UnitSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataPhase2Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            UnitSeeder::class,
            RolePermissionSeeder::class,
        ]);
    }

    public function test_super_admin_can_manage_unit_kerja(): void
    {
        $admin = $this->superAdmin();
        $parent = Unit::query()->where('kode', 'SIADILA-HQ')->firstOrFail();

        $this->actingAs($admin)->get(route('units.index'))->assertOk();

        $this->actingAs($admin)
            ->post(route('units.store'), [
                'parent_id' => $parent->id,
                'kode' => 'LAB',
                'nama' => 'Laboratorium',
                'tipe' => 'unit',
                'alamat' => 'Gedung A',
                'status' => 'active',
            ])
            ->assertRedirect(route('units.index'));

        $unit = Unit::query()->where('kode', 'LAB')->firstOrFail();
        $this->assertSame($parent->id, $unit->parent_id);

        $this->actingAs($admin)
            ->patch(route('units.update', $unit), [
                'parent_id' => $parent->id,
                'kode' => 'LAB-01',
                'nama' => 'Laboratorium Terpadu',
                'tipe' => 'unit',
                'alamat' => 'Gedung B',
                'status' => 'inactive',
            ])
            ->assertRedirect(route('units.index'));

        $this->assertSame('inactive', $unit->refresh()->status);

        $this->actingAs($admin)->delete(route('units.destroy', $unit))->assertRedirect(route('units.index'));
        $this->assertSoftDeleted($unit);

        $this->actingAs($admin)->post(route('units.restore', $unit->id))->assertRedirect(route('units.index'));
        $this->assertNull($unit->refresh()->deleted_at);
    }

    public function test_super_admin_can_manage_jadwal_retensi(): void
    {
        $admin = $this->superAdmin();

        $this->actingAs($admin)
            ->post(route('jadwal-retensis.store'), [
                'kode' => 'JRA-TST',
                'nama' => 'Arsip Test',
                'retensi_aktif_tahun' => 5,
                'retensi_inaktif_tahun' => 5,
                'nasib_akhir' => 'PERMANEN',
                'dasar_hukum' => 'SK Test',
                'keterangan' => 'Retensi test',
                'status' => 'active',
            ])
            ->assertRedirect(route('jadwal-retensis.index'));

        $jra = JadwalRetensi::query()->where('kode', 'JRA-TST')->firstOrFail();

        $this->actingAs($admin)->get(route('jadwal-retensis.show', $jra))->assertOk();

        $this->actingAs($admin)
            ->patch(route('jadwal-retensis.update', $jra), [
                'kode' => 'JRA-TST',
                'nama' => 'Arsip Test Updated',
                'retensi_aktif_tahun' => 6,
                'retensi_inaktif_tahun' => 4,
                'nasib_akhir' => 'DINILAI_KEMBALI',
                'dasar_hukum' => 'SK Test',
                'keterangan' => 'Updated',
                'status' => 'inactive',
            ])
            ->assertRedirect(route('jadwal-retensis.index'));

        $this->assertSame('DINILAI_KEMBALI', $jra->refresh()->nasib_akhir);

        $this->actingAs($admin)->delete(route('jadwal-retensis.destroy', $jra))->assertRedirect(route('jadwal-retensis.index'));
        $this->assertSoftDeleted($jra);

        $this->actingAs($admin)->post(route('jadwal-retensis.restore', $jra->id))->assertRedirect(route('jadwal-retensis.index'));
        $this->assertNull($jra->refresh()->deleted_at);
    }

    public function test_super_admin_can_manage_klasifikasi_with_jra_relation(): void
    {
        $admin = $this->superAdmin();
        $jra = JadwalRetensi::query()->create([
            'kode' => 'JRA-KLS',
            'nama' => 'Retensi Klasifikasi',
            'retensi_aktif_tahun' => 3,
            'retensi_inaktif_tahun' => 7,
            'nasib_akhir' => 'MUSNAH',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->post(route('klasifikasi-arsips.store'), [
                'parent_id' => null,
                'jadwal_retensi_id' => $jra->id,
                'kode' => 'KLS-001',
                'nama' => 'Klasifikasi Test',
                'deskripsi' => 'Klasifikasi test',
                'status' => 'active',
            ])
            ->assertRedirect(route('klasifikasi-arsips.index'));

        $klasifikasi = KlasifikasiArsip::query()->where('kode', 'KLS-001')->firstOrFail();
        $this->assertTrue($klasifikasi->jadwalRetensi->is($jra));

        $this->actingAs($admin)->get(route('klasifikasi-arsips.index', ['search' => 'KLS']))->assertOk();
        $this->actingAs($admin)->get(route('klasifikasi-arsips.show', $klasifikasi))->assertOk();

        $this->actingAs($admin)->delete(route('klasifikasi-arsips.destroy', $klasifikasi))->assertRedirect(route('klasifikasi-arsips.index'));
        $this->assertSoftDeleted($klasifikasi);

        $this->actingAs($admin)->post(route('klasifikasi-arsips.restore', $klasifikasi->id))->assertRedirect(route('klasifikasi-arsips.index'));
        $this->assertNull($klasifikasi->refresh()->deleted_at);
    }

    private function superAdmin(): User
    {
        $admin = User::factory()->create(['status' => 'active']);
        $admin->assignRole('Super Admin');

        return $admin;
    }
}
