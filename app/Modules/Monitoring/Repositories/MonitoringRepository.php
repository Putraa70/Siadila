<?php

namespace App\Modules\Monitoring\Repositories;

use App\Models\AccessLog;
use App\Models\Arsip;
use App\Models\AuditLog;
use App\Models\Disposisi;
use App\Models\Peminjaman;
use App\Models\Pemusnahan;
use App\Models\Retensi;
use App\Models\SystemHealthLog;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class MonitoringRepository
{
    public function executiveMetrics(array $filters = []): array
    {
        $arsip = Arsip::query()
            ->when($filters['tahun'] ?? null, fn ($query, string $tahun) => $query->whereYear('created_at', $tahun))
            ->when($filters['unit_id'] ?? null, fn ($query, string $unitId) => $query->where('unit_id', $unitId))
            ->when($filters['klasifikasi_arsip_id'] ?? null, fn ($query, string $id) => $query->where('klasifikasi_arsip_id', $id))
            ->when($filters['tipe_arsip'] ?? null, fn ($query, string $tipe) => $query->where('tipe_arsip', $tipe));

        return [
            'totalArsip' => (clone $arsip)->count(),
            'arsipDinamis' => (clone $arsip)->where('tipe_arsip', 'DINAMIS')->count(),
            'arsipStatis' => (clone $arsip)->where('tipe_arsip', 'STATIS')->count(),
            'arsipVital' => (clone $arsip)->where('tipe_arsip', 'VITAL')->count(),
            'arsipTahunIni' => Arsip::query()->whereYear('created_at', now()->year)->count(),
            'arsipBulanIni' => Arsip::query()->whereYear('created_at', now()->year)->whereMonth('created_at', now()->month)->count(),
            'disposisiPending' => Disposisi::query()->where('status', 'PENDING')->count(),
            'disposisiTerlambat' => Disposisi::query()->where('status', 'OVERDUE')->count(),
            'peminjamanAktif' => Peminjaman::query()->where('status', Peminjaman::STATUS_DIPINJAM)->count(),
            'peminjamanTerlambat' => Peminjaman::query()->where('status', Peminjaman::STATUS_TERLAMBAT)->count(),
            'retensiAkanHabis' => Retensi::query()->whereDate('tanggal_inaktif_berakhir', '<=', now()->addDays(90))->count(),
            'usulanPemusnahan' => Pemusnahan::query()
                ->whereIn('status', [Pemusnahan::STATUS_DIAJUKAN, Pemusnahan::STATUS_DIVERIFIKASI])
                ->count(),
        ];
    }

    public function chartData(): array
    {
        return [
            'byYear' => $this->groupArsipByYear(),
            'trendFiveYears' => $this->groupArsipLastFiveYears(),
            'byUnit' => Arsip::query()
                ->join('units', 'units.id', '=', 'arsips.unit_id')
                ->select('units.nama as label', DB::raw('count(*) as value'))
                ->groupBy('units.id', 'units.nama')
                ->orderByDesc('value')
                ->limit(10)
                ->get(),
            'byType' => Arsip::query()->select('tipe_arsip as label', DB::raw('count(*) as value'))->groupBy('tipe_arsip')->get(),
            'byStatus' => Arsip::query()->select('status_arsip as label', DB::raw('count(*) as value'))->groupBy('status_arsip')->get(),
            'byCategory' => Arsip::query()
                ->select(DB::raw('coalesce(kategori_arsip, "Tanpa Kategori") as label'), DB::raw('count(*) as value'))
                ->groupBy('kategori_arsip')
                ->orderByDesc('value')
                ->limit(10)
                ->get(),
            'latestActivities' => AuditLog::query()
                ->latest('created_at')
                ->limit(5)
                ->get(['description', 'log_name', 'created_at'])
                ->map(fn (AuditLog $activity): array => [
                    'description' => $activity->description,
                    'log_name' => $activity->log_name,
                    'created_at' => $activity->created_at?->diffForHumans(),
                ]),
        ];
    }

    public function analytics(): array
    {
        return [
            'arsipPerUnit' => Arsip::query()->join('units', 'units.id', '=', 'arsips.unit_id')->select('units.nama as label', DB::raw('count(*) as value'))->groupBy('units.nama')->orderByDesc('value')->limit(10)->get(),
            'arsipPerTahun' => $this->groupArsipByYear(),
            'arsipPerKategori' => Arsip::query()->select(DB::raw('coalesce(kategori_arsip, "Tanpa Kategori") as label'), DB::raw('count(*) as value'))->groupBy('kategori_arsip')->orderByDesc('value')->limit(10)->get(),
            'arsipPerKlasifikasi' => Arsip::query()->join('klasifikasi_arsips', 'klasifikasi_arsips.id', '=', 'arsips.klasifikasi_arsip_id')->select('klasifikasi_arsips.nama as label', DB::raw('count(*) as value'))->groupBy('klasifikasi_arsips.nama')->orderByDesc('value')->limit(10)->get(),
            'arsipPerStatus' => Arsip::query()->select('status_arsip as label', DB::raw('count(*) as value'))->groupBy('status_arsip')->get(),
            'unitTeraktif' => Arsip::query()->join('units', 'units.id', '=', 'arsips.unit_id')->select('units.nama as label', DB::raw('count(*) as value'))->groupBy('units.nama')->orderByDesc('value')->limit(10)->get(),
            'userTeraktif' => AuditLog::query()->join('users', 'users.id', '=', 'audit_logs.causer_id')->select('users.name as label', DB::raw('count(*) as value'))->groupBy('users.name')->orderByDesc('value')->limit(10)->get(),
            'arsipPalingDiakses' => AccessLog::query()->join('arsips', 'arsips.id', '=', 'access_logs.arsip_id')->select('arsips.nomor_arsip as label', DB::raw('count(*) as value'))->groupBy('arsips.nomor_arsip')->orderByDesc('value')->limit(10)->get(),
            'keywordTerpopuler' => collect(),
        ];
    }

    public function auditLogs(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return AuditLog::query()
            ->with('user:id,name,unit_id')
            ->when($filters['search'] ?? null, fn ($query, string $search) => $query->where('description', 'like', "%{$search}%"))
            ->when($filters['user_id'] ?? null, fn ($query, string $userId) => $query->where('causer_id', $userId))
            ->when($filters['module'] ?? null, fn ($query, string $module) => $query->where('log_name', $module))
            ->when($filters['action'] ?? null, fn ($query, string $action) => $query->where('event', $action))
            ->when($filters['from_date'] ?? null, fn ($query, string $date) => $query->whereDate('created_at', '>=', $date))
            ->when($filters['to_date'] ?? null, fn ($query, string $date) => $query->whereDate('created_at', '<=', $date))
            ->latest('created_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function activityToday(): array
    {
        return [
            'loginHariIni' => AuditLog::query()->where('log_name', 'auth')->where('event', 'login')->whereDate('created_at', today())->count(),
            'downloadHariIni' => AccessLog::query()->where('aksi', 'DOWNLOAD')->whereDate('created_at', today())->count(),
            'uploadHariIni' => AuditLog::query()->where('event', 'file_uploaded')->whereDate('created_at', today())->count(),
            'disposisiHariIni' => AuditLog::query()->where('log_name', 'disposisi')->whereDate('created_at', today())->count(),
            'searchHariIni' => AuditLog::query()->where('event', 'SEARCH')->whereDate('created_at', today())->count(),
        ];
    }

    public function latestHealth(): ?SystemHealthLog
    {
        return SystemHealthLog::query()->latest('created_at')->first();
    }

    private function groupArsipByYear(): Collection
    {
        return Arsip::query()
            ->select(DB::raw('year(created_at) as label'), DB::raw('count(*) as value'))
            ->groupBy(DB::raw('year(created_at)'))
            ->orderBy('label')
            ->get();
    }

    private function groupArsipLastFiveYears(): Collection
    {
        $startYear = now()->subYears(4)->year;
        $rows = Arsip::query()
            ->select(DB::raw('year(created_at) as label'), DB::raw('count(*) as value'))
            ->whereYear('created_at', '>=', $startYear)
            ->groupBy(DB::raw('year(created_at)'))
            ->pluck('value', 'label');

        return collect(range($startYear, now()->year))
            ->map(fn (int $year): array => [
                'label' => (string) $year,
                'value' => (int) ($rows[$year] ?? 0),
            ]);
    }
}
