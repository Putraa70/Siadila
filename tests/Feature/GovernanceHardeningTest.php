<?php

namespace Tests\Feature;

use App\Models\AccessRequest;
use App\Models\Arsip;
use App\Models\Disposisi;
use App\Models\JadwalRetensi;
use App\Models\KlasifikasiArsip;
use App\Models\Peminjaman;
use App\Models\Unit;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class GovernanceHardeningTest extends TestCase
{
    use RefreshDatabase;

    private Unit $unitA;

    private Unit $unitB;

    private KlasifikasiArsip $klasifikasi;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);

        $this->unitA = Unit::query()->create([
            'kode' => 'GOV-A',
            'nama' => 'Governance A',
            'tipe' => 'unit',
            'status' => 'active',
        ]);

        $this->unitB = Unit::query()->create([
            'kode' => 'GOV-B',
            'nama' => 'Governance B',
            'tipe' => 'unit',
            'status' => 'active',
        ]);

        $jra = JadwalRetensi::query()->create([
            'kode' => 'JRA-GOV',
            'nama' => 'Governance Retensi',
            'retensi_aktif_tahun' => 5,
            'retensi_inaktif_tahun' => 5,
            'nasib_akhir' => 'PERMANEN',
            'status' => 'active',
        ]);

        $this->klasifikasi = KlasifikasiArsip::query()->create([
            'jadwal_retensi_id' => $jra->id,
            'kode' => 'GOV-001',
            'nama' => 'Governance Test',
            'status' => 'active',
        ]);
    }

    public function test_direct_archive_url_uses_same_visibility_as_search(): void
    {
        $user = $this->userWithRole('User', $this->unitA);
        $secret = $this->createArsip('Direct Secret', $this->unitA, 'RAHASIA');
        $public = $this->createArsip('Direct Public', $this->unitB, 'PUBLIK');

        $this->actingAs($user)
            ->get(route('arsip-dinamis.show', $secret))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('arsip-dinamis.show', $public))
            ->assertOk();
    }

    public function test_vital_archive_metadata_is_hidden_until_access_is_active(): void
    {
        $user = $this->userWithRole('User', $this->unitA);
        $vital = $this->createArsip('Highly Sensitive Vital', $this->unitA, 'PUBLIK', 'VITAL');

        $this->actingAs($user)
            ->get(route('arsip-vital.show', $vital))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('ArsipVital/Show')
                ->where('metadataRestricted', true)
                ->where('item.id', $vital->id)
                ->missing('item.judul')
                ->missing('item.klasifikasi_arsip')
                ->missing('item.files'));

        AccessRequest::query()->create([
            'arsip_id' => $vital->id,
            'requested_by' => $user->id,
            'approved_by' => $this->userWithRole('Arsiparis', $this->unitA)->id,
            'alasan' => 'Audit test',
            'status' => AccessRequest::STATUS_DISETUJUI,
            'approved_at' => now(),
            'expired_at' => now()->addDay(),
        ]);

        $this->actingAs($user)
            ->get(route('arsip-vital.show', $vital))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('ArsipVital/Show')
                ->where('metadataRestricted', false)
                ->where('item.judul', 'Highly Sensitive Vital'));
    }

    public function test_peminjaman_is_scoped_to_owner_or_unit(): void
    {
        $userA = $this->userWithRole('User', $this->unitA);
        $userB = $this->userWithRole('User', $this->unitB);
        $adminA = $this->userWithRole('Admin Unit', $this->unitA);

        $arsipA = $this->createArsip('Loan A', $this->unitA, 'PUBLIK');
        $arsipB = $this->createArsip('Loan B', $this->unitB, 'PUBLIK');

        $loanA = $this->createPeminjaman($arsipA, $userA);
        $loanB = $this->createPeminjaman($arsipB, $userB);

        $this->actingAs($userA)
            ->get(route('peminjaman.index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Peminjaman/Index')
                ->where('items.total', 1)
                ->where('items.data.0.id', $loanA->id));

        $this->actingAs($userA)
            ->get(route('peminjaman.show', $loanB))
            ->assertForbidden();

        $this->actingAs($adminA)
            ->get(route('peminjaman.index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Peminjaman/Index')
                ->where('items.total', 1)
                ->where('items.data.0.id', $loanA->id));
    }

    public function test_disposisi_is_scoped_to_actor_recipient_or_unit(): void
    {
        $userA = $this->userWithRole('User', $this->unitA);
        $userB = $this->userWithRole('User', $this->unitB);
        $adminA = $this->userWithRole('Admin Unit', $this->unitA);

        $own = $this->createDisposisi($this->createArsip('Disposition A', $this->unitA, 'PUBLIK'), $userA, $userB);
        $other = $this->createDisposisi($this->createArsip('Disposition B', $this->unitB, 'PUBLIK'), $userB, $this->userWithRole('User', $this->unitB));

        $this->actingAs($userA)
            ->get(route('disposisi.index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Disposisi/Index')
                ->where('items.total', 1)
                ->where('items.data.0.id', $own->id));

        $this->actingAs($userA)
            ->get(route('disposisi.show', $other))
            ->assertForbidden();

        $this->actingAs($adminA)
            ->get(route('disposisi.index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('Disposisi/Index')
                ->where('items.total', 1)
                ->where('items.data.0.id', $own->id));
    }

    private function userWithRole(string $role, Unit $unit): User
    {
        $user = User::factory()->create([
            'unit_id' => $unit->id,
            'status' => 'active',
        ]);

        $user->assignRole($role);

        return $user;
    }

    private function createArsip(string $title, Unit $unit, string $access, string $type = 'DINAMIS'): Arsip
    {
        return Arsip::query()->create([
            'uuid' => (string) Str::uuid(),
            'unit_id' => $unit->id,
            'klasifikasi_arsip_id' => $this->klasifikasi->id,
            'created_by' => null,
            'nomor_arsip' => 'GOV/'.Str::upper(Str::random(8)),
            'nomor_surat' => 'GOV/001/2026',
            'judul' => $title,
            'perihal' => 'Governance',
            'deskripsi' => 'Governance hardening test.',
            'tipe_arsip' => $type,
            'kategori_arsip' => 'Governance',
            'status_arsip' => 'AKTIF',
            'tanggal_surat' => '2026-06-05',
            'tanggal_terima' => '2026-06-05',
            'pengirim' => 'Governance',
            'penerima' => 'Audit',
            'tingkat_akses' => $access,
            'ocr_status' => 'PENDING',
        ]);
    }

    private function createPeminjaman(Arsip $arsip, User $requester): Peminjaman
    {
        return Peminjaman::query()->create([
            'arsip_id' => $arsip->id,
            'requested_by' => $requester->id,
            'status' => Peminjaman::STATUS_REQUESTED,
            'tujuan' => 'Audit peminjaman',
            'tanggal_jatuh_tempo' => now()->addWeek(),
        ]);
    }

    private function createDisposisi(Arsip $arsip, User $from, User $to): Disposisi
    {
        return Disposisi::query()->create([
            'arsip_id' => $arsip->id,
            'from_user_id' => $from->id,
            'to_user_id' => $to->id,
            'from_unit_id' => $from->unit_id,
            'to_unit_id' => $to->unit_id,
            'status' => Disposisi::STATUS_PENDING,
            'prioritas' => Disposisi::PRIORITY_NORMAL,
            'instruksi' => 'Audit disposisi',
            'due_at' => now()->addDays(3),
        ]);
    }
}
