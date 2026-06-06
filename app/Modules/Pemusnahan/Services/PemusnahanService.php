<?php

namespace App\Modules\Pemusnahan\Services;

use App\Models\Pemusnahan;
use App\Modules\Pemusnahan\Repositories\PemusnahanRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class PemusnahanService
{
    public function __construct(private readonly PemusnahanRepository $pemusnahans) {}

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->pemusnahans->paginate($filters, $perPage);
    }

    public function request(array $data, int $actorId): Pemusnahan
    {
        return DB::transaction(function () use ($data, $actorId): Pemusnahan {
            $arsip = \App\Models\Arsip::query()->findOrFail($data['arsip_id']);
            abort_if($arsip->isVital(), 403, 'Arsip vital tidak dapat dimusnahkan.');

            $pemusnahan = $this->pemusnahans->create([
                'arsip_id' => $data['arsip_id'],
                'requested_by' => $actorId,
                'status' => Pemusnahan::STATUS_DIAJUKAN,
                'alasan' => $data['alasan'] ?? null,
            ]);

            $this->audit($pemusnahan, $actorId, 'requested', 'Request Pemusnahan');

            return $pemusnahan;
        });
    }

    public function verify(Pemusnahan $pemusnahan, int $actorId): Pemusnahan
    {
        $this->ensureStatus($pemusnahan, [Pemusnahan::STATUS_DIAJUKAN], 'Pemusnahan hanya dapat diverifikasi dari status DIAJUKAN.');
        abort_if((int) $pemusnahan->requested_by === $actorId, 403, 'Requester tidak boleh memverifikasi pemusnahan sendiri.');

        return DB::transaction(function () use ($pemusnahan, $actorId): Pemusnahan {
            $updated = $this->pemusnahans->update($pemusnahan, [
                'verified_by' => $actorId,
                'verified_at' => now(),
                'status' => Pemusnahan::STATUS_DIVERIFIKASI,
            ]);

            $this->audit($updated, $actorId, 'verified', 'Verify Pemusnahan');

            return $updated;
        });
    }

    public function approve(Pemusnahan $pemusnahan, int $actorId, ?string $nomorBeritaAcara = null): Pemusnahan
    {
        $this->ensureStatus($pemusnahan, [Pemusnahan::STATUS_DIVERIFIKASI], 'Pemusnahan hanya dapat disetujui dari status DIVERIFIKASI.');
        abort_if((int) $pemusnahan->requested_by === $actorId, 403, 'Requester tidak boleh menyetujui pemusnahan sendiri.');
        abort_if((int) $pemusnahan->verified_by === $actorId, 403, 'Verifier tidak boleh menyetujui pemusnahan sendiri.');

        return DB::transaction(function () use ($pemusnahan, $actorId, $nomorBeritaAcara): Pemusnahan {
            $updated = $this->pemusnahans->update($pemusnahan, [
                'approved_by' => $actorId,
                'approved_at' => now(),
                'nomor_berita_acara' => $nomorBeritaAcara,
                'status' => Pemusnahan::STATUS_DISETUJUI,
            ]);

            $this->audit($updated, $actorId, 'approved', 'Approve Pemusnahan');

            return $updated;
        });
    }

    public function markDestroyed(Pemusnahan $pemusnahan, int $actorId): Pemusnahan
    {
        $this->ensureStatus($pemusnahan, [Pemusnahan::STATUS_DISETUJUI], 'Pemusnahan hanya dapat dieksekusi dari status DISETUJUI.');
        abort_if(in_array($actorId, array_filter([
            $pemusnahan->requested_by,
            $pemusnahan->verified_by,
            $pemusnahan->approved_by,
        ]), true), 403, 'Eksekutor pemusnahan harus berbeda dari requester, verifier, dan approver.');

        return DB::transaction(function () use ($pemusnahan, $actorId): Pemusnahan {
            $updated = $this->pemusnahans->update($pemusnahan, [
                'destroyed_at' => now(),
                'status' => Pemusnahan::STATUS_DIMUSNAHKAN,
            ]);

            $this->audit($updated, $actorId, 'destroyed', 'Execute Pemusnahan');

            return $updated;
        });
    }

    private function audit(Pemusnahan $pemusnahan, int $actorId, string $event, string $message): void
    {
        activity('pemusnahan')
            ->performedOn($pemusnahan)
            ->causedBy(\App\Models\User::query()->find($actorId))
            ->event($event)
            ->log($message);
    }

    /**
     * @param  array<int, string>  $allowed
     */
    private function ensureStatus(Pemusnahan $pemusnahan, array $allowed, string $message): void
    {
        abort_unless(in_array($pemusnahan->status, $allowed, true), 422, $message);
    }
}
