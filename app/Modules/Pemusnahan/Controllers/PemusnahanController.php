<?php

namespace App\Modules\Pemusnahan\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Pemusnahan;
use App\Modules\Pemusnahan\Requests\ApprovePemusnahanRequest;
use App\Modules\Pemusnahan\Requests\StorePemusnahanRequest;
use App\Modules\Pemusnahan\Services\PemusnahanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class PemusnahanController extends Controller
{
    public function __construct(private readonly PemusnahanService $pemusnahans) {}

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Pemusnahan::class);

        $filters = $request->only(['status', 'per_page']);
        $items = $this->pemusnahans->paginate($filters, (int) ($filters['per_page'] ?? 15));
        $items->getCollection()->transform(fn (Pemusnahan $pemusnahan) => $this->serializePemusnahan($pemusnahan));

        return Inertia::render('Pemusnahan/Index', [
            'items' => $items,
            'filters' => $filters,
            'can' => [
                'create' => $request->user()->can('create', Pemusnahan::class),
            ],
        ]);
    }

    public function store(StorePemusnahanRequest $request): RedirectResponse
    {
        $pemusnahan = $this->pemusnahans->request($request->validated(), $request->user()->id);

        return redirect()->route('pemusnahan.show', $pemusnahan)->with('success', 'Pemusnahan berhasil diajukan.');
    }

    public function show(Pemusnahan $pemusnahan): Response
    {
        $this->authorize('view', $pemusnahan);

        return Inertia::render('Pemusnahan/Show', [
            'item' => $this->serializePemusnahan(
                $pemusnahan->load(['arsip:id,nomor_arsip,judul', 'requester:id,name', 'verifier:id,name', 'approver:id,name'])
            ),
        ]);
    }

    public function verify(Request $request, Pemusnahan $pemusnahan): RedirectResponse
    {
        $this->authorize('verify', $pemusnahan);

        $this->pemusnahans->verify($pemusnahan, $request->user()->id);

        return redirect()->route('pemusnahan.show', $pemusnahan)->with('success', 'Pemusnahan berhasil diverifikasi.');
    }

    public function approve(ApprovePemusnahanRequest $request, Pemusnahan $pemusnahan): RedirectResponse
    {
        $this->authorize('approve', $pemusnahan);

        $this->pemusnahans->approve($pemusnahan, $request->user()->id, $request->validated('nomor_berita_acara'));

        return redirect()->route('pemusnahan.show', $pemusnahan)->with('success', 'Pemusnahan berhasil disetujui.');
    }

    public function destroyRecord(Request $request, Pemusnahan $pemusnahan): RedirectResponse
    {
        $this->authorize('destroyRecord', $pemusnahan);

        $this->pemusnahans->markDestroyed($pemusnahan, $request->user()->id);

        return redirect()->route('pemusnahan.show', $pemusnahan)->with('success', 'Pemusnahan berhasil dieksekusi.');
    }

    private function serializePemusnahan(Pemusnahan $pemusnahan): array
    {
        return [
            ...$pemusnahan->toArray(),
            'can' => [
                'view' => Gate::allows('view', $pemusnahan),
                'verify' => Gate::allows('verify', $pemusnahan),
                'approve' => Gate::allows('approve', $pemusnahan),
                'destroyRecord' => Gate::allows('destroyRecord', $pemusnahan),
            ],
        ];
    }
}
