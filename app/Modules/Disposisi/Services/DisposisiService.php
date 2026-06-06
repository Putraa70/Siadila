<?php

namespace App\Modules\Disposisi\Services;

use App\Models\Arsip;
use App\Models\Disposisi;
use App\Models\DisposisiLog;
use App\Models\Unit;
use App\Models\User;
use App\Modules\Disposisi\Repositories\DisposisiLogRepository;
use App\Modules\Disposisi\Repositories\DisposisiRepository;
use App\Notifications\DisposisiStatusChanged;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class DisposisiService
{
    public function __construct(
        private readonly DisposisiRepository $disposisis,
        private readonly DisposisiLogRepository $logs,
    ) {}

    public function paginate(array $filters = [], int $perPage = 10, ?User $user = null): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return $this->disposisis->paginate($filters, $perPage, $user);
    }

    public function tasksForUser(User $user, array $filters = [], int $perPage = 10): \Illuminate\Contracts\Pagination\LengthAwarePaginator
    {
        return $this->disposisis->tasksForUser($user, $filters, $perPage);
    }

    public function create(array $data): Disposisi
    {
        return DB::transaction(function () use ($data): Disposisi {
            $toUserId = $data['to_user_id'];
            $toUnitId = $data['to_unit_id'] ?? User::query()->findOrFail($toUserId)->unit_id;

            $attributes = [
                'arsip_id' => $data['arsip_id'],
                'from_user_id' => auth()->id(),
                'from_unit_id' => auth()->user()->unit_id,
                'to_user_id' => $toUserId,
                'to_unit_id' => $toUnitId,
                'status' => Disposisi::STATUS_PENDING,
                'prioritas' => $data['prioritas'],
                'instruksi' => $data['instruksi'] ?? null,
                'catatan' => $data['catatan'] ?? null,
                'due_at' => $data['due_at'] ?? null,
            ];

            $disposisi = $this->disposisis->create($attributes);
            $this->logStatus($disposisi, null, Disposisi::STATUS_PENDING, $data['catatan'] ?? 'Disposisi dibuat.');
            $this->notify($disposisi, 'new');

            return $disposisi;
        });
    }

    public function update(Disposisi $disposisi, array $data): Disposisi
    {
        return DB::transaction(function () use ($disposisi, $data): Disposisi {
            $attributes = [
                'instruksi' => $data['instruksi'] ?? null,
                'catatan' => $data['catatan'] ?? null,
                'due_at' => $data['due_at'] ?? null,
                'prioritas' => $data['prioritas'],
            ];

            if (isset($data['to_user_id'])) {
                $attributes['to_user_id'] = $data['to_user_id'];
            }

            if (isset($data['to_unit_id'])) {
                $attributes['to_unit_id'] = $data['to_unit_id'];
            }

            $updated = $this->disposisis->update($disposisi, $attributes);
            activity('disposisi')
                ->performedOn($updated)
                ->causedBy(auth()->user())
                ->event('updated')
                ->log('Update Disposisi');

            return $updated;
        });
    }

    public function approve(Disposisi $disposisi, string $note): Disposisi
    {
        abort_if((int) $disposisi->from_user_id === (int) auth()->id(), 403, 'Pembuat disposisi tidak boleh menyetujui disposisi sendiri.');

        return DB::transaction(function () use ($disposisi, $note): Disposisi {
            $fromStatus = $disposisi->status;
            $updated = $this->disposisis->update($disposisi, [
                'status' => Disposisi::STATUS_DIPROSES,
                'catatan' => $note,
            ]);

            $this->logStatus($updated, $fromStatus, Disposisi::STATUS_DIPROSES, $note);
            $this->notify($updated, 'approved');

            return $updated;
        });
    }

    public function reject(Disposisi $disposisi, string $note): Disposisi
    {
        abort_if((int) $disposisi->from_user_id === (int) auth()->id(), 403, 'Pembuat disposisi tidak boleh menolak disposisi sendiri.');

        return DB::transaction(function () use ($disposisi, $note): Disposisi {
            $fromStatus = $disposisi->status;
            $updated = $this->disposisis->update($disposisi, [
                'status' => Disposisi::STATUS_DITOLAK,
                'catatan' => $note,
                'completed_at' => now(),
            ]);

            $this->logStatus($updated, $fromStatus, Disposisi::STATUS_DITOLAK, $note);
            $this->notify($updated, 'rejected');

            return $updated;
        });
    }

    public function forward(Disposisi $disposisi, array $destination, string $note): Disposisi
    {
        return DB::transaction(function () use ($disposisi, $destination, $note): Disposisi {
            $fromStatus = $disposisi->status;

            $payload = [
                'from_user_id' => auth()->id(),
                'from_unit_id' => auth()->user()->unit_id,
                'to_user_id' => $destination['to_user_id'],
                'to_unit_id' => $destination['to_unit_id'],
                'status' => Disposisi::STATUS_DIPROSES,
                'catatan' => $note,
            ];

            $updated = $this->disposisis->update($disposisi, $payload);
            $this->logStatus($updated, $fromStatus, Disposisi::STATUS_DIPROSES, $note, ['forwarded_to_user' => $destination['to_user_id'], 'forwarded_to_unit' => $destination['to_unit_id']]);
            $this->notify($updated, 'forwarded');

            return $updated;
        });
    }

    public function complete(Disposisi $disposisi, string $note): Disposisi
    {
        return DB::transaction(function () use ($disposisi, $note): Disposisi {
            $fromStatus = $disposisi->status;
            $updated = $this->disposisis->update($disposisi, [
                'status' => Disposisi::STATUS_SELESAI,
                'catatan' => $note,
                'completed_at' => now(),
            ]);

            $this->logStatus($updated, $fromStatus, Disposisi::STATUS_SELESAI, $note);
            $this->notify($updated, 'completed');

            return $updated;
        });
    }

    public function timelineForDisposisi(Disposisi $disposisi): array
    {
        return $this->logs->forDisposisi($disposisi->id)
            ->map(fn (DisposisiLog $log): array => [
                'id' => $log->id,
                'actor' => $log->actor?->name,
                'from_status' => $log->from_status,
                'to_status' => $log->to_status,
                'catatan' => $log->catatan,
                'created_at' => $log->created_at?->toDateTimeString(),
                'metadata' => $log->metadata_json,
            ])
            ->all();
    }

    public function timelineForArsip(Arsip $arsip): array
    {
        return Disposisi::query()
            ->where('arsip_id', $arsip->id)
            ->with(['logs.actor:id,name'])
            ->get()
            ->flatMap(fn (Disposisi $disposisi) => $disposisi->logs->map(fn (DisposisiLog $log) => [
                'id' => $log->id,
                'disposisi_id' => $disposisi->id,
                'actor' => $log->actor?->name,
                'from_status' => $log->from_status,
                'to_status' => $log->to_status,
                'catatan' => $log->catatan,
                'status_label' => $log->to_status,
                'message' => $log->catatan,
                'user' => ['name' => $log->actor?->name],
                'created_at' => $log->created_at?->toDateTimeString(),
                'metadata' => $log->metadata_json,
            ]))
            ->sortBy('created_at')
            ->values()
            ->all();
    }

    public function ensureOverdue(): void
    {
        $records = Disposisi::query()
            ->whereIn('status', [Disposisi::STATUS_PENDING, Disposisi::STATUS_DIPROSES])
            ->whereDate('due_at', '<', now()->toDateString())
            ->get();

        foreach ($records as $disposisi) {
            $fromStatus = $disposisi->status;
            $updated = $this->disposisis->update($disposisi, ['status' => Disposisi::STATUS_OVERDUE]);
            $this->logStatus($updated, $fromStatus, Disposisi::STATUS_OVERDUE, 'SLA terlewati.');
        }
    }

    public function arsipOptions(): array
    {
        return Arsip::query()
            ->orderBy('nomor_arsip')
            ->get(['id', 'nomor_arsip', 'judul'])
            ->map(fn (Arsip $arsip): array => ['label' => "{$arsip->nomor_arsip} - {$arsip->judul}", 'value' => $arsip->id])
            ->all();
    }

    public function userOptions(): array
    {
        return User::query()
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name', 'unit_id'])
            ->map(fn (User $user): array => [
                'label' => $user->name,
                'value' => $user->id,
                'unit_id' => $user->unit_id,
            ])
            ->all();
    }

    public function unitOptions(): array
    {
        return Unit::query()
            ->where('status', 'active')
            ->orderBy('kode')
            ->get(['id', 'kode', 'nama'])
            ->map(fn (Unit $unit): array => ['label' => "{$unit->kode} - {$unit->nama}", 'value' => $unit->id])
            ->all();
    }

    private function logStatus(Disposisi $disposisi, ?string $fromStatus, string $toStatus, string $catatan, array $metadata = []): void
    {
        $this->logs->save([
            'disposisi_id' => $disposisi->id,
            'actor_id' => auth()->id(),
            'from_status' => $fromStatus,
            'to_status' => $toStatus,
            'catatan' => $catatan,
            'metadata_json' => $metadata ?: null,
            'created_at' => now(),
        ]);

        activity('disposisi')
            ->performedOn($disposisi)
            ->causedBy(auth()->user())
            ->event('status-change')
            ->log($catatan);
    }

    private function notify(Disposisi $disposisi, string $event): void
    {
        $recipients = collect();

        if ($event === 'new') {
            optional($disposisi->toUser, fn (User $user) => $recipients->push($user));
        } elseif ($event === 'approved') {
            optional($disposisi->fromUser, fn (User $user) => $recipients->push($user));
            optional($disposisi->toUser, fn (User $user) => $recipients->push($user));
        } elseif ($event === 'rejected') {
            optional($disposisi->fromUser, fn (User $user) => $recipients->push($user));
        } elseif ($event === 'forwarded') {
            optional($disposisi->toUser, fn (User $user) => $recipients->push($user));
        } elseif ($event === 'completed') {
            optional($disposisi->fromUser, fn (User $user) => $recipients->push($user));
            optional($disposisi->toUser, fn (User $user) => $recipients->push($user));
        }

        $recipients = $recipients->unique('id')->filter();

        if ($recipients->isNotEmpty()) {
            Notification::send($recipients, new DisposisiStatusChanged($disposisi, $event));
        }
    }
}
