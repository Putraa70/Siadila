<?php

namespace App\Modules\Search\Services;

use App\Models\Arsip;
use App\Models\OCRResult;

class SearchIndexService
{
    public function __construct(private readonly OpenSearchService $openSearch) {}

    public function createIndex(): bool
    {
        return $this->openSearch->createIndex();
    }

    public function deleteIndex(): bool
    {
        return $this->openSearch->deleteIndex();
    }

    public function index(Arsip $arsip, bool $ensureIndex = true): bool
    {
        $arsip->loadMissing(['unit:id,kode,nama', 'klasifikasiArsip:id,kode,nama', 'files.ocrResult']);
        $wasIndexed = $arsip->indexed_at !== null;

        if ($ensureIndex) {
            $this->openSearch->createIndex();
        }

        $indexed = $this->openSearch->indexDocument($arsip->id, $this->documentFor($arsip));

        if ($indexed) {
            $arsip->forceFill(['indexed_at' => now()])->saveQuietly();
        }

        activity('search-index')
            ->performedOn($arsip)
            ->causedBy(auth()->user())
            ->event($wasIndexed ? 'updated' : 'created')
            ->withProperties(['indexed' => $indexed])
            ->log($wasIndexed ? 'Index Updated' : 'Index Created');

        return $indexed;
    }

    public function delete(Arsip $arsip): bool
    {
        $deleted = $this->openSearch->deleteDocument($arsip->id);

        activity('search-index')
            ->performedOn($arsip)
            ->causedBy(auth()->user())
            ->event('deleted')
            ->withProperties(['deleted' => $deleted])
            ->log('Index Deleted');

        return $deleted;
    }

    /**
     * @return array{total:int,indexed:int,failed:int}
     */
    public function reindexAll(bool $fresh = true): array
    {
        if ($fresh) {
            $this->openSearch->deleteIndex();
        }

        $ready = $this->openSearch->createIndex();
        if (! $ready) {
            $total = Arsip::query()->count();

            $summary = ['total' => $total, 'indexed' => 0, 'failed' => $total];

            activity('search-index')
                ->causedBy(auth()->user())
                ->event('reindexed')
                ->withProperties($summary + ['reason' => 'opensearch_unavailable'])
                ->log('Reindex Executed');

            return $summary;
        }

        $summary = ['total' => 0, 'indexed' => 0, 'failed' => 0];

        Arsip::query()
            ->with(['unit:id,kode,nama', 'klasifikasiArsip:id,kode,nama', 'files.ocrResult'])
            ->orderBy('id')
            ->chunkById(200, function ($arsips) use (&$summary): void {
                foreach ($arsips as $arsip) {
                    $summary['total']++;

                    if ($this->index($arsip, false)) {
                        $summary['indexed']++;
                    } else {
                        $summary['failed']++;
                    }
                }
            });

        activity('search-index')
            ->causedBy(auth()->user())
            ->event('reindexed')
            ->withProperties($summary)
            ->log('Reindex Executed');

        return $summary;
    }

    /**
     * @return array<string, mixed>
     */
    public function documentFor(Arsip $arsip): array
    {
        return [
            'id' => $arsip->id,
            'uuid' => $arsip->uuid,
            'nomor_arsip' => $arsip->nomor_arsip,
            'nomor_surat' => $arsip->nomor_surat,
            'nomor_agenda' => $arsip->nomor_agenda,
            'judul' => $arsip->judul,
            'perihal' => $arsip->perihal,
            'deskripsi' => $arsip->deskripsi,
            'pengirim' => $arsip->pengirim,
            'penerima' => $arsip->penerima,
            'unit_pengolah' => $arsip->unit_pengolah,
            'penyimpan_arsip' => $arsip->penyimpan_arsip,
            'media_arsip' => $arsip->media_arsip,
            'jumlah_berkas' => $arsip->jumlah_berkas,
            'lokasi_fisik' => $arsip->lokasi_fisik,
            'gedung' => $arsip->gedung,
            'ruangan' => $arsip->ruangan,
            'lemari' => $arsip->lemari,
            'rak' => $arsip->rak,
            'box' => $arsip->box,
            'folder' => $arsip->folder,
            'unit' => trim(($arsip->unit?->kode ? $arsip->unit->kode.' ' : '').($arsip->unit?->nama ?? '')),
            'klasifikasi' => trim(($arsip->klasifikasiArsip?->kode ? $arsip->klasifikasiArsip->kode.' ' : '').($arsip->klasifikasiArsip?->nama ?? '')),
            'tahun' => $arsip->tanggal_surat?->year,
            'tipe_arsip' => $arsip->tipe_arsip,
            'status_arsip' => $arsip->status_arsip,
            'tingkat_akses' => $arsip->tingkat_akses,
            'ocr_text' => $arsip->files
                ->pluck('ocrResult')
                ->filter(fn (?OCRResult $result): bool => $result?->status === OCRResult::STATUS_COMPLETED)
                ->pluck('text_content')
                ->filter()
                ->implode("\n"),
            'created_at' => $arsip->created_at?->toISOString(),
        ];
    }
}
