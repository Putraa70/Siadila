<?php

namespace App\Modules\Retensi\Services;

use App\Models\Arsip;
use App\Models\Retensi;
use App\Modules\Retensi\Repositories\ArsipTransferRepository;
use App\Modules\Retensi\Repositories\RetensiRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class RetensiService
{
    public function __construct(
        private readonly RetensiRepository $repo,
        private readonly ArsipTransferRepository $transfers,
    ) {}

    public function createForArsip(Arsip $arsip): Retensi
    {
        $kl = \App\Models\KlasifikasiArsip::query()->with('jadwalRetensi')->find($arsip->klasifikasi_arsip_id);

        $jadwal = $kl?->jadwalRetensi;

        $tanggal_mulai = $arsip->created_at?->toDateString() ?? now()->toDateString();

        $aktifYears = (int) ($jadwal->retensi_aktif_tahun ?? 0);
        $inaktifYears = (int) ($jadwal->retensi_inaktif_tahun ?? 0);

        $tanggal_aktif_berakhir = $aktifYears > 0 ? \Illuminate\Support\Carbon::parse($tanggal_mulai)->addYears($aktifYears)->toDateString() : null;
        $tanggal_inaktif_berakhir = $tanggal_aktif_berakhir && $inaktifYears > 0 ? \Illuminate\Support\Carbon::parse($tanggal_aktif_berakhir)->addYears($inaktifYears)->toDateString() : null;

        $rekom = $jadwal->nasib_akhir ?? null;

        return $this->repo->create([
            'arsip_id' => $arsip->id,
            'jadwal_retensi_id' => $jadwal->id,
            'tanggal_mulai' => $tanggal_mulai,
            'tanggal_aktif_berakhir' => $tanggal_aktif_berakhir,
            'tanggal_inaktif_berakhir' => $tanggal_inaktif_berakhir,
            'rekomendasi' => $rekom,
            'status' => 'AKTIF',
            'evaluated_at' => now(),
        ]);
    }

    public function findByArsip(Arsip $arsip): ?Retensi
    {
        return $this->repo->findByArsip($arsip);
    }

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->repo->paginate($filters, $perPage);
    }

    public function all()
    {
        return $this->repo->all();
    }

    public function transferToStatis(Arsip $arsip, int $actorId, ?string $catatan = null): Arsip
    {
        return DB::transaction(function () use ($arsip, $actorId, $catatan): Arsip {
            abort_if($arsip->isVital(), 403, 'Arsip vital tidak dapat dipindahkan.');

            $fromType = $arsip->tipe_arsip;
            $arsip->update(['tipe_arsip' => 'STATIS']);

            $this->transfers->create([
                'arsip_id' => $arsip->id,
                'from_type' => $fromType,
                'to_type' => 'STATIS',
                'actor_id' => $actorId,
                'catatan' => $catatan,
            ]);

            activity('retensi')
                ->performedOn($arsip)
                ->causedBy(\App\Models\User::query()->find($actorId))
                ->event('transfer')
                ->log('Arsip dipindahkan ke STATIS');

            return $arsip->refresh();
        });
    }
}
