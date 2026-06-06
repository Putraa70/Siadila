<?php

namespace App\Modules\Retensi\Services;

use App\Models\Retensi;
use App\Modules\Retensi\Repositories\RetensiRepository;
use App\Notifications\RetensiStatusChanged;
use Illuminate\Support\Facades\Notification;

class RetensiEvaluationService
{
    public function __construct(private readonly RetensiRepository $repo) {}

    public function evaluateAll(): void
    {
        $items = $this->repo->all();

        foreach ($items as $retensi) {
            $this->evaluate($retensi);
        }
    }

    public function evaluate(Retensi $retensi): void
    {
        $today = now()->startOfDay();
        $aktifEnd = $retensi->tanggal_aktif_berakhir ? \Illuminate\Support\Carbon::parse($retensi->tanggal_aktif_berakhir)->startOfDay() : null;
        $inaktifEnd = $retensi->tanggal_inaktif_berakhir ? \Illuminate\Support\Carbon::parse($retensi->tanggal_inaktif_berakhir)->startOfDay() : null;

        $newStatus = $retensi->status;

        if ($inaktifEnd && $today->gt($inaktifEnd)) {
            // past all retention
            $nasib = optional($retensi->jadwalRetensi)->nasib_akhir;
            if ($nasib === 'MUSNAH') {
                $newStatus = 'DINILAI_KEMBALI';
            } elseif ($nasib === 'PERMANEN') {
                $newStatus = 'PERMANEN';
            }
        } elseif ($aktifEnd && $today->gt($aktifEnd)) {
            $newStatus = 'INAKTIF';
        } else {
            $newStatus = 'AKTIF';
        }

        if ($newStatus !== $retensi->status) {
            $this->repo->save($retensi, ['status' => $newStatus, 'evaluated_at' => now()]);
            activity('retensi')
                ->performedOn($retensi)
                ->causedBy(auth()->user())
                ->event('evaluated')
                ->log("Retensi berubah menjadi {$newStatus}");
            Notification::send([$retensi->arsip->creator,], new RetensiStatusChanged($retensi, $newStatus));
        }

        // send timeline notifications for upcoming expiries
        if ($retensi->tanggal_aktif_berakhir) {
            $days = $today->diffInDays(\Illuminate\Support\Carbon::parse($retensi->tanggal_aktif_berakhir), false);
            if ($days === 90 || $days === 30 || $days === 0) {
                Notification::send([$retensi->arsip->creator,], new RetensiStatusChanged($retensi, "pending_{$days}"));
            }
        }
    }
}
