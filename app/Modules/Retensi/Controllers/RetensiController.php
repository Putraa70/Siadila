<?php

namespace App\Modules\Retensi\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Arsip;
use App\Models\Retensi;
use App\Modules\Retensi\Services\RetensiService;
use App\Modules\Retensi\Services\RetensiEvaluationService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RetensiController extends Controller
{
    public function __construct(private readonly RetensiService $service, private readonly RetensiEvaluationService $evaluation) {}

    public function index(Request $request)
    {
        $this->authorize('viewAny', Retensi::class);

        $filters = $request->only(['unit_id', 'tahun', 'status', 'klasifikasi_id', 'per_page']);

        return Inertia::render('Retensi/Index', [
            'items' => $this->service->paginate($filters, (int) ($filters['per_page'] ?? 15)),
            'filters' => $filters,
        ]);
    }

    public function show(Retensi $retensi)
    {
        $this->authorize('view', $retensi);

        return Inertia::render('Retensi/Show', [
            'item' => $retensi->load(['arsip', 'jadwalRetensi']),
        ]);
    }

    public function evaluate(Retensi $retensi)
    {
        $this->authorize('evaluate', Retensi::class);

        $this->evaluation->evaluate($retensi);

        return redirect()->route('retensi.show', $retensi)->with('success', 'Evaluasi retensi selesai.');
    }

    public function transfer(Arsip $arsip, \App\Modules\Retensi\Requests\TransferArsipRequest $request)
    {
        $this->authorize('transfer', Retensi::class);

        $this->service->transferToStatis($arsip, $request->user()->id, $request->input('catatan'));

        return redirect()->route('arsip-dinamis.show', $arsip)->with('success', 'Arsip dipindahkan ke Arsip Statis.');
    }
}
