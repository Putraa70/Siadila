<?php

namespace App\Modules\Search\Services;

use App\Models\User;
use App\Support\Search\SearchPermissionService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class OpenSearchService
{
    public function __construct(private readonly SearchPermissionService $permissions) {}

    public function indexName(): string
    {
        return (string) config('opensearch.index', 'siadila_arsips');
    }

    public function createIndex(): bool
    {
        if (! $this->enabled()) {
            return false;
        }

        try {
            $response = $this->request()->put($this->url($this->indexName()), [
                'settings' => [
                    'number_of_shards' => 1,
                    'number_of_replicas' => 0,
                    'analysis' => [
                        'analyzer' => [
                            'siadila_text' => [
                                'type' => 'standard',
                            ],
                        ],
                    ],
                ],
                'mappings' => [
                    'properties' => [
                        'id' => ['type' => 'long'],
                        'uuid' => ['type' => 'keyword'],
                        'nomor_arsip' => ['type' => 'text', 'fields' => ['raw' => ['type' => 'keyword']]],
                        'nomor_surat' => ['type' => 'text', 'fields' => ['raw' => ['type' => 'keyword']]],
                        'nomor_agenda' => ['type' => 'text', 'fields' => ['raw' => ['type' => 'keyword']]],
                        'judul' => ['type' => 'text', 'analyzer' => 'siadila_text'],
                        'perihal' => ['type' => 'text', 'analyzer' => 'siadila_text'],
                        'deskripsi' => ['type' => 'text', 'analyzer' => 'siadila_text'],
                        'pengirim' => ['type' => 'text'],
                        'penerima' => ['type' => 'text'],
                        'unit_pengolah' => ['type' => 'text'],
                        'penyimpan_arsip' => ['type' => 'text'],
                        'media_arsip' => ['type' => 'keyword'],
                        'jumlah_berkas' => ['type' => 'integer'],
                        'lokasi_fisik' => ['type' => 'text', 'analyzer' => 'siadila_text'],
                        'gedung' => ['type' => 'text'],
                        'ruangan' => ['type' => 'text'],
                        'lemari' => ['type' => 'text'],
                        'rak' => ['type' => 'text'],
                        'box' => ['type' => 'text'],
                        'folder' => ['type' => 'text'],
                        'unit' => ['type' => 'keyword'],
                        'klasifikasi' => ['type' => 'keyword'],
                        'tahun' => ['type' => 'integer'],
                        'tipe_arsip' => ['type' => 'keyword'],
                        'status_arsip' => ['type' => 'keyword'],
                        'tingkat_akses' => ['type' => 'keyword'],
                        'ocr_text' => ['type' => 'text', 'analyzer' => 'siadila_text'],
                        'created_at' => ['type' => 'date'],
                    ],
                ],
            ]);
        } catch (Throwable $exception) {
            Log::warning('OpenSearch create index failed', ['error' => $exception->getMessage()]);

            return false;
        }

        return $response->successful() || $response->status() === 400;
    }

    public function deleteIndex(): bool
    {
        if (! $this->enabled()) {
            return false;
        }

        try {
            $response = $this->request()->delete($this->url($this->indexName()));
        } catch (Throwable $exception) {
            Log::warning('OpenSearch delete index failed', ['error' => $exception->getMessage()]);

            return false;
        }

        return $response->successful() || $response->status() === 404;
    }

    /**
     * @param  array<string, mixed>  $document
     */
    public function indexDocument(int $id, array $document): bool
    {
        if (! $this->enabled()) {
            return false;
        }

        try {
            $response = $this->request()->put($this->url($this->indexName().'/_doc/'.$id), $document);
        } catch (Throwable $exception) {
            Log::warning('OpenSearch document index failed', ['id' => $id, 'error' => $exception->getMessage()]);

            return false;
        }

        return $response->successful();
    }

    public function deleteDocument(int $id): bool
    {
        if (! $this->enabled()) {
            return false;
        }

        try {
            $response = $this->request()->delete($this->url($this->indexName().'/_doc/'.$id));
        } catch (Throwable $exception) {
            Log::warning('OpenSearch document delete failed', ['id' => $id, 'error' => $exception->getMessage()]);

            return false;
        }

        return $response->successful() || $response->status() === 404;
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<int, int>
     */
    public function searchIds(string $keyword, array $filters = [], int $limit = 500, ?User $user = null): array
    {
        if (! $this->enabled() || $keyword === '') {
            return [];
        }

        $must = [[
            'multi_match' => [
                'query' => $keyword,
                'fields' => [
                    'nomor_arsip^4',
                    'nomor_surat^4',
                    'nomor_agenda^4',
                    'judul^3',
                    'perihal^3',
                    'deskripsi',
                    'pengirim',
                    'penerima',
                    'unit_pengolah',
                    'penyimpan_arsip',
                    'lokasi_fisik',
                    'ocr_text^2',
                ],
                'operator' => 'and',
            ],
        ]];

        $filter = [];
        if ($user) {
            foreach ($this->visibilityFilters($user) as $visibilityFilter) {
                $filter[] = $visibilityFilter;
            }
        }

        foreach (['tipe_arsip', 'status_arsip'] as $field) {
            if (! empty($filters[$field])) {
                $filter[] = ['term' => [$field => $filters[$field]]];
            }
        }

        if (! empty($filters['tahun'])) {
            $filter[] = ['term' => ['tahun' => (int) $filters['tahun']]];
        }

        try {
            $response = $this->request()->post($this->url($this->indexName().'/_search'), [
                'size' => $limit,
                '_source' => false,
                'query' => [
                    'bool' => [
                        'must' => $must,
                        'filter' => $filter,
                    ],
                ],
            ]);
        } catch (Throwable $exception) {
            Log::warning('OpenSearch search failed', ['error' => $exception->getMessage()]);

            return [];
        }

        if (! $response->successful()) {
            Log::warning('OpenSearch search failed', ['status' => $response->status()]);

            return [];
        }

        return collect($response->json('hits.hits', []))
            ->map(fn (array $hit): int => (int) ($hit['_id'] ?? 0))
            ->filter()
            ->values()
            ->all();
    }

    public function indexedCount(): int
    {
        if (! $this->enabled()) {
            return 0;
        }

        try {
            $response = $this->request()->get($this->url($this->indexName().'/_count'));
        } catch (Throwable $exception) {
            Log::warning('OpenSearch count failed', ['error' => $exception->getMessage()]);

            return 0;
        }

        return $response->successful() ? (int) $response->json('count', 0) : 0;
    }

    public function healthy(): bool
    {
        if (! $this->enabled()) {
            return false;
        }

        try {
            return $this->request()->get($this->url('_cluster/health'))->successful();
        } catch (Throwable) {
            return false;
        }
    }

    private function enabled(): bool
    {
        return (bool) config('opensearch.enabled', true);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function visibilityFilters(User $user): array
    {
        $filters = [
            ['terms' => ['tingkat_akses' => $this->permissions->allowedAccessLevels($user)]],
        ];

        if (! $this->permissions->canViewVital($user)) {
            $filters[] = ['bool' => ['must_not' => [['term' => ['tipe_arsip' => 'VITAL']]]]];
        }

        return $filters;
    }

    private function request(): \Illuminate\Http\Client\PendingRequest
    {
        $request = Http::timeout((int) config('opensearch.timeout', 5))->acceptJson();

        if (config('opensearch.username')) {
            $request = $request->withBasicAuth(
                (string) config('opensearch.username'),
                (string) config('opensearch.password')
            );
        }

        return $request;
    }

    private function url(string $path): string
    {
        return rtrim((string) config('opensearch.host'), '/').'/'.ltrim($path, '/');
    }
}
