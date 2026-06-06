<?php

namespace App\Modules\Search\Services;

use App\Models\Arsip;
use App\Models\KlasifikasiArsip;
use App\Models\OCRResult;
use App\Models\SearchLog;
use App\Models\Unit;
use App\Modules\Search\Repositories\SearchRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class SearchService
{
    public function __construct(
        private readonly SearchRepository $search,
        private readonly OpenSearchService $openSearch,
        private readonly OCRService $ocr,
    ) {}

    public function execute(array $filters, Request $request): array
    {
        $started = microtime(true);
        $keyword = trim((string) ($filters['keyword'] ?? ''));
        $user = $request->user();
        $ids = $keyword !== '' && $user ? $this->openSearch->searchIds($keyword, $filters, 500, $user) : [];
        $results = $ids !== []
            ? $this->search->searchByIds($ids, $filters, (int) ($filters['per_page'] ?? 10), $user)
            : $this->search->search($filters, (int) ($filters['per_page'] ?? 10), $user);
        $duration = (int) round((microtime(true) - $started) * 1000);

        if ($keyword !== '') {
            $this->log($keyword, $results->total(), $duration, $request);

            activity('search')
                ->causedBy($request->user())
                ->event('executed')
                ->withProperties([
                    'keyword' => $keyword,
                    'result_count' => $results->total(),
                    'duration_ms' => $duration,
                    'engine' => $ids !== [] ? 'opensearch' : 'database',
                ])
                ->log('Search Executed');
        }

        return [
            'results' => $results,
            'stats' => [
                'keyword' => $filters['keyword'] ?? '',
                'result_count' => $results->total(),
                'duration_ms' => $duration,
                'engine' => $ids !== [] ? 'opensearch' : 'database',
            ],
        ];
    }

    public function suggestions(string $keyword, ?\App\Models\User $user = null): Collection
    {
        return $this->search->suggestions($keyword, 8, $user);
    }

    public function opened(Arsip $arsip, Request $request): void
    {
        activity('search')
            ->performedOn($arsip)
            ->causedBy($request->user())
            ->event('result_opened')
            ->withProperties([
                'nomor_arsip' => $arsip->nomor_arsip,
                'tipe_arsip' => $arsip->tipe_arsip,
            ])
            ->log('Search Result Opened');
    }

    public function analytics(): array
    {
        $topKeywords = SearchLog::query()
            ->selectRaw('keyword, count(*) as searches, avg(duration_ms) as average_duration')
            ->whereNotNull('keyword')
            ->groupBy('keyword')
            ->orderByDesc('searches')
            ->limit(10)
            ->get()
            ->map(fn (SearchLog $log): array => [
                'keyword' => $log->keyword,
                'searches' => (int) $log->searches,
                'average_duration' => (int) round((float) $log->average_duration),
            ])
            ->all();

        return [
            'topKeywords' => $topKeywords,
            'mostSearchedTerm' => $topKeywords[0]['keyword'] ?? '-',
            'averageSearchTime' => (int) round((float) SearchLog::query()->avg('duration_ms')),
            'searchToday' => SearchLog::query()->whereDate('created_at', today())->count(),
            'totalSearches' => SearchLog::query()->count(),
        ];
    }

    public function ocrMonitoring(): array
    {
        return [
            'counts' => $this->ocr->counts(),
            'recent' => $this->ocr->recent(),
        ];
    }

    public function indexMonitoring(): array
    {
        return [
            'health' => $this->openSearch->healthy(),
            'index' => $this->openSearch->indexName(),
            'totalIndexedDocuments' => $this->openSearch->indexedCount() ?: Arsip::query()->whereNotNull('indexed_at')->count(),
            'pendingIndexDocuments' => Arsip::query()->whereNull('indexed_at')->count(),
            'recentIndexed' => Arsip::query()
                ->whereNotNull('indexed_at')
                ->latest('indexed_at')
                ->limit(15)
                ->get(['id', 'nomor_arsip', 'judul', 'tipe_arsip', 'indexed_at'])
                ->map(fn (Arsip $arsip): array => [
                    'id' => $arsip->id,
                    'nomor_arsip' => $arsip->nomor_arsip,
                    'judul' => $arsip->judul,
                    'tipe_arsip' => $arsip->tipe_arsip,
                    'indexed_at' => $arsip->indexed_at?->toDateTimeString(),
                ])
                ->all(),
        ];
    }

    public function reprocess(OCRResult $ocrResult): void
    {
        $ocrResult->loadMissing('arsipFile');
        $this->ocr->createPending($ocrResult->arsipFile, $ocrResult->language);
        \App\Jobs\ProcessOcrJob::dispatch($ocrResult->arsip_file_id, $ocrResult->language)->onQueue('ocr');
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

    public function klasifikasiOptions(): array
    {
        return KlasifikasiArsip::query()
            ->where('status', 'active')
            ->orderBy('kode')
            ->get(['id', 'kode', 'nama'])
            ->map(fn (KlasifikasiArsip $klasifikasi): array => ['label' => "{$klasifikasi->kode} - {$klasifikasi->nama}", 'value' => $klasifikasi->id])
            ->all();
    }

    public function options(): array
    {
        return [
            'statuses' => [
                ['label' => 'Draft', 'value' => 'DRAFT'],
                ['label' => 'Aktif', 'value' => 'AKTIF'],
                ['label' => 'Inaktif', 'value' => 'INAKTIF'],
                ['label' => 'Terindeks', 'value' => 'TERINDEKS'],
            ],
            'types' => [
                ['label' => 'Dinamis', 'value' => 'DINAMIS'],
                ['label' => 'Statis', 'value' => 'STATIS'],
                ['label' => 'Vital', 'value' => 'VITAL'],
            ],
            'sorts' => [
                ['label' => 'Relevansi', 'value' => 'relevance'],
                ['label' => 'Terbaru', 'value' => 'newest'],
                ['label' => 'Terlama', 'value' => 'oldest'],
            ],
        ];
    }

    private function log(string $keyword, int $resultCount, int $durationMs, Request $request): void
    {
        SearchLog::query()->create([
            'user_id' => $request->user()?->id,
            'keyword' => $keyword,
            'result_count' => $resultCount,
            'duration_ms' => $durationMs,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);
    }
}
