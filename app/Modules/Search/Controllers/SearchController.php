<?php

namespace App\Modules\Search\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Arsip;
use App\Models\OCRResult;
use App\Modules\Search\Requests\SearchRequest;
use App\Modules\Search\Requests\SuggestSearchRequest;
use App\Modules\Search\Services\SearchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SearchController extends Controller
{
    public function __construct(private readonly SearchService $search) {}

    public function index(Request $request): Response
    {
        abort_unless($request->user()->can('search.view'), 403);

        return Inertia::render('Search/Index', [
            'filters' => [],
            'units' => $this->search->unitOptions(),
            'klasifikasis' => $this->search->klasifikasiOptions(),
            'options' => $this->search->options(),
        ]);
    }

    public function results(SearchRequest $request): Response
    {
        $filters = array_filter($request->validated(), fn ($value) => $value !== null && $value !== '');
        $payload = $this->search->execute($filters, $request);

        return Inertia::render('Search/Results', [
            'results' => $payload['results'],
            'stats' => $payload['stats'],
            'filters' => $filters,
            'units' => $this->search->unitOptions(),
            'klasifikasis' => $this->search->klasifikasiOptions(),
            'options' => $this->search->options(),
        ]);
    }

    public function open(Arsip $arsip, Request $request): RedirectResponse
    {
        abort_unless($request->user()->can('search.view'), 403);

        $this->search->opened($arsip, $request);

        return redirect()->route(match ($arsip->tipe_arsip) {
            'STATIS' => 'arsip-statis.show',
            'VITAL' => 'arsip-vital.show',
            default => 'arsip-dinamis.show',
        }, $arsip);
    }

    public function suggest(SuggestSearchRequest $request): JsonResponse
    {
        return response()->json([
            'data' => $this->search->suggestions($request->validated('keyword'), $request->user()),
        ]);
    }

    public function analytics(Request $request): Response
    {
        abort_unless($request->user()->can('search.view'), 403);

        return Inertia::render('Search/Analytics', [
            'analytics' => $this->search->analytics(),
        ]);
    }

    public function ocrMonitoring(Request $request): Response
    {
        abort_unless($request->user()->can('ocr.view'), 403);

        return Inertia::render('Search/OcrMonitoring', [
            'monitoring' => $this->search->ocrMonitoring(),
        ]);
    }

    public function indexMonitoring(Request $request): Response
    {
        abort_unless($request->user()->can('search.view'), 403);

        return Inertia::render('Search/IndexMonitoring', [
            'monitoring' => $this->search->indexMonitoring(),
        ]);
    }

    public function reprocessOcr(OCRResult $ocrResult, Request $request): RedirectResponse
    {
        abort_unless($request->user()->can('ocr.reprocess'), 403);

        $this->search->reprocess($ocrResult);

        return back()->with('success', 'OCR dijadwalkan ulang.');
    }
}
