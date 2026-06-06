<?php

namespace Tests\Unit;

use App\Modules\Search\Services\OpenSearchService;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class OpenSearchServiceTest extends TestCase
{
    public function test_it_indexes_document_to_configured_index(): void
    {
        Config::set('opensearch.enabled', true);
        Config::set('opensearch.host', 'http://opensearch.test');
        Config::set('opensearch.index', 'siadila_arsips');

        Http::fake([
            'opensearch.test/siadila_arsips/_doc/10' => Http::response(['result' => 'created'], 201),
        ]);

        $indexed = app(OpenSearchService::class)->indexDocument(10, [
            'id' => 10,
            'judul' => 'Dokumen Test',
        ]);

        $this->assertTrue($indexed);
        Http::assertSent(fn ($request): bool => $request->method() === 'PUT'
            && $request->url() === 'http://opensearch.test/siadila_arsips/_doc/10');
    }

    public function test_it_returns_empty_search_ids_when_disabled(): void
    {
        Config::set('opensearch.enabled', false);

        $this->assertSame([], app(OpenSearchService::class)->searchIds('akreditasi'));
    }
}
