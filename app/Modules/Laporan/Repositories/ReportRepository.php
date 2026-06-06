<?php

namespace App\Modules\Laporan\Repositories;

use App\Models\Arsip;
use App\Models\Disposisi;
use App\Models\Peminjaman;
use App\Models\Pemusnahan;
use App\Models\Retensi;
use App\Models\ScheduledReport;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class ReportRepository
{
    public function reportRows(string $jenisLaporan, array $filters = []): Collection
    {
        return match ($jenisLaporan) {
            'arsip' => $this->arsipRows($filters),
            'disposisi' => $this->disposisiRows($filters),
            'retensi' => $this->retensiRows($filters),
            'peminjaman' => $this->peminjamanRows($filters),
            'pemusnahan' => $this->pemusnahanRows($filters),
            default => collect(),
        };
    }

    public function scheduledReports(int $perPage = 15): LengthAwarePaginator
    {
        return ScheduledReport::query()
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function createScheduledReport(array $data): ScheduledReport
    {
        return ScheduledReport::query()->create($data);
    }

    private function arsipRows(array $filters): Collection
    {
        return Arsip::query()
            ->with(['unit:id,nama', 'klasifikasiArsip:id,kode,nama'])
            ->tap(fn (Builder $query) => $this->applyArsipFilters($query, $filters))
            ->latest()
            ->limit(5000)
            ->get()
            ->map(fn (Arsip $arsip) => [
                'nomor_arsip' => $arsip->nomor_arsip,
                'nomor_agenda' => $arsip->nomor_agenda,
                'judul' => $arsip->judul,
                'unit' => $arsip->unit?->nama,
                'unit_pengolah' => $arsip->unit_pengolah,
                'penyimpan_arsip' => $arsip->penyimpan_arsip,
                'klasifikasi' => $arsip->klasifikasiArsip?->nama,
                'tipe_arsip' => $arsip->tipe_arsip,
                'status_arsip' => $arsip->status_arsip,
                'media_arsip' => $arsip->media_arsip,
                'jumlah_berkas' => $arsip->jumlah_berkas,
                'gedung' => $arsip->gedung,
                'ruangan' => $arsip->ruangan,
                'lemari' => $arsip->lemari,
                'rak' => $arsip->rak,
                'box' => $arsip->box,
                'folder' => $arsip->folder,
                'lokasi_fisik' => $arsip->lokasi_fisik,
                'tanggal_surat' => optional($arsip->tanggal_surat)->toDateString(),
            ]);
    }

    private function disposisiRows(array $filters): Collection
    {
        return Disposisi::query()
            ->with(['arsip:id,nomor_arsip,judul', 'fromUnit:id,nama', 'toUnit:id,nama'])
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->when($filters['from_date'] ?? null, fn (Builder $query, string $date) => $query->whereDate('created_at', '>=', $date))
            ->when($filters['to_date'] ?? null, fn (Builder $query, string $date) => $query->whereDate('created_at', '<=', $date))
            ->latest()
            ->limit(5000)
            ->get()
            ->map(fn (Disposisi $disposisi) => [
                'nomor_arsip' => $disposisi->arsip?->nomor_arsip,
                'judul_arsip' => $disposisi->arsip?->judul,
                'from_unit' => $disposisi->fromUnit?->nama,
                'to_unit' => $disposisi->toUnit?->nama,
                'status' => $disposisi->status,
                'prioritas' => $disposisi->prioritas,
                'due_at' => optional($disposisi->due_at)->toDateString(),
            ]);
    }

    private function retensiRows(array $filters): Collection
    {
        return Retensi::query()
            ->with(['arsip:id,nomor_arsip,judul', 'jadwalRetensi:id,kode,nama,nasib_akhir'])
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->when($filters['from_date'] ?? null, fn (Builder $query, string $date) => $query->whereDate('tanggal_inaktif_berakhir', '>=', $date))
            ->when($filters['to_date'] ?? null, fn (Builder $query, string $date) => $query->whereDate('tanggal_inaktif_berakhir', '<=', $date))
            ->latest()
            ->limit(5000)
            ->get()
            ->map(fn (Retensi $retensi) => [
                'nomor_arsip' => $retensi->arsip?->nomor_arsip,
                'judul_arsip' => $retensi->arsip?->judul,
                'jra' => $retensi->jadwalRetensi?->nama,
                'nasib_akhir' => $retensi->jadwalRetensi?->nasib_akhir,
                'tanggal_inaktif_berakhir' => optional($retensi->tanggal_inaktif_berakhir)->toDateString(),
                'rekomendasi' => $retensi->rekomendasi,
                'status' => $retensi->status,
            ]);
    }

    private function peminjamanRows(array $filters): Collection
    {
        return Peminjaman::query()
            ->with(['arsip:id,nomor_arsip,judul', 'requestedBy:id,name'])
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->when($filters['from_date'] ?? null, fn (Builder $query, string $date) => $query->whereDate('created_at', '>=', $date))
            ->when($filters['to_date'] ?? null, fn (Builder $query, string $date) => $query->whereDate('created_at', '<=', $date))
            ->latest()
            ->limit(5000)
            ->get()
            ->map(fn (Peminjaman $peminjaman) => [
                'nomor_arsip' => $peminjaman->arsip?->nomor_arsip,
                'judul_arsip' => $peminjaman->arsip?->judul,
                'peminjam' => $peminjaman->requestedBy?->name,
                'status' => $peminjaman->status,
                'tanggal_pinjam' => optional($peminjaman->tanggal_pinjam)->toDateString(),
                'tanggal_jatuh_tempo' => optional($peminjaman->tanggal_jatuh_tempo)->toDateString(),
            ]);
    }

    private function pemusnahanRows(array $filters): Collection
    {
        return Pemusnahan::query()
            ->with(['arsip:id,nomor_arsip,judul', 'requester:id,name'])
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status', $status))
            ->when($filters['from_date'] ?? null, fn (Builder $query, string $date) => $query->whereDate('created_at', '>=', $date))
            ->when($filters['to_date'] ?? null, fn (Builder $query, string $date) => $query->whereDate('created_at', '<=', $date))
            ->latest()
            ->limit(5000)
            ->get()
            ->map(fn (Pemusnahan $pemusnahan) => [
                'nomor_arsip' => $pemusnahan->arsip?->nomor_arsip,
                'judul_arsip' => $pemusnahan->arsip?->judul,
                'requester' => $pemusnahan->requester?->name,
                'status' => $pemusnahan->status,
                'nomor_berita_acara' => $pemusnahan->nomor_berita_acara,
                'destroyed_at' => optional($pemusnahan->destroyed_at)->toDateTimeString(),
            ]);
    }

    private function applyArsipFilters(Builder $query, array $filters): void
    {
        $query
            ->when($filters['tahun'] ?? null, fn (Builder $query, string $tahun) => $query->whereYear('created_at', $tahun))
            ->when($filters['unit_id'] ?? null, fn (Builder $query, string $unitId) => $query->where('unit_id', $unitId))
            ->when($filters['klasifikasi_arsip_id'] ?? null, fn (Builder $query, string $id) => $query->where('klasifikasi_arsip_id', $id))
            ->when($filters['tipe_arsip'] ?? null, fn (Builder $query, string $tipe) => $query->where('tipe_arsip', $tipe))
            ->when($filters['status'] ?? null, fn (Builder $query, string $status) => $query->where('status_arsip', $status))
            ->when($filters['from_date'] ?? null, fn (Builder $query, string $date) => $query->whereDate('created_at', '>=', $date))
            ->when($filters['to_date'] ?? null, fn (Builder $query, string $date) => $query->whereDate('created_at', '<=', $date));
    }
}
