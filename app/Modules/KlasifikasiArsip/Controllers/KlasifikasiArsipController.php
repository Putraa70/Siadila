<?php

namespace App\Modules\KlasifikasiArsip\Controllers;

use App\Http\Controllers\Controller;
use App\Models\KlasifikasiArsip;
use App\Modules\KlasifikasiArsip\DTOs\KlasifikasiArsipData;
use App\Modules\KlasifikasiArsip\Requests\StoreKlasifikasiArsipRequest;
use App\Modules\KlasifikasiArsip\Requests\UpdateKlasifikasiArsipRequest;
use App\Modules\KlasifikasiArsip\Services\KlasifikasiArsipService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class KlasifikasiArsipController extends Controller
{
    public function __construct(private readonly KlasifikasiArsipService $klasifikasis) {}

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', KlasifikasiArsip::class);

        $filters = $request->only(['search', 'status', 'jadwal_retensi_id', 'trashed', 'per_page']);

        return Inertia::render('KlasifikasiArsip/Index', [
            'items' => $this->klasifikasis->paginate($filters),
            'filters' => $filters,
            'jadwalRetensis' => $this->klasifikasis->jadwalRetensiOptions(),
            'can' => $this->permissions($request),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', KlasifikasiArsip::class);

        return Inertia::render('KlasifikasiArsip/Create', [
            'parents' => $this->klasifikasis->parentOptions(),
            'jadwalRetensis' => $this->klasifikasis->jadwalRetensiOptions(),
            'statuses' => $this->statuses(),
        ]);
    }

    public function store(StoreKlasifikasiArsipRequest $request): RedirectResponse
    {
        $this->klasifikasis->create(KlasifikasiArsipData::fromArray($request->validated()));

        return redirect()->route('klasifikasi-arsips.index')->with('success', 'Klasifikasi arsip berhasil dibuat.');
    }

    public function show(KlasifikasiArsip $klasifikasiArsip): Response
    {
        $this->authorize('view', $klasifikasiArsip);

        return Inertia::render('KlasifikasiArsip/Show', [
            'item' => $klasifikasiArsip->load([
                'parent:id,kode,nama',
                'children:id,parent_id,kode,nama,status',
                'jadwalRetensi:id,kode,nama,retensi_aktif_tahun,retensi_inaktif_tahun,nasib_akhir',
            ]),
        ]);
    }

    public function edit(KlasifikasiArsip $klasifikasiArsip): Response
    {
        $this->authorize('update', $klasifikasiArsip);

        return Inertia::render('KlasifikasiArsip/Edit', [
            'item' => $klasifikasiArsip->only([
                'id',
                'parent_id',
                'jadwal_retensi_id',
                'kode',
                'nama',
                'deskripsi',
                'status',
            ]),
            'parents' => $this->klasifikasis->parentOptions($klasifikasiArsip->id),
            'jadwalRetensis' => $this->klasifikasis->jadwalRetensiOptions(),
            'statuses' => $this->statuses(),
        ]);
    }

    public function update(UpdateKlasifikasiArsipRequest $request, KlasifikasiArsip $klasifikasiArsip): RedirectResponse
    {
        $this->klasifikasis->update($klasifikasiArsip, KlasifikasiArsipData::fromArray($request->validated()));

        return redirect()->route('klasifikasi-arsips.index')->with('success', 'Klasifikasi arsip berhasil diperbarui.');
    }

    public function destroy(KlasifikasiArsip $klasifikasiArsip): RedirectResponse
    {
        $this->authorize('delete', $klasifikasiArsip);

        $this->klasifikasis->delete($klasifikasiArsip);

        return redirect()->route('klasifikasi-arsips.index')->with('success', 'Klasifikasi arsip berhasil dihapus.');
    }

    public function restore(Request $request, int $klasifikasiArsip): RedirectResponse
    {
        abort_unless($request->user()->can('klasifikasi.update'), 403);

        $this->klasifikasis->restore($klasifikasiArsip);

        return redirect()->route('klasifikasi-arsips.index')->with('success', 'Klasifikasi arsip berhasil direstore.');
    }

    private function permissions(Request $request): array
    {
        return [
            'create' => $request->user()->can('klasifikasi.create'),
            'update' => $request->user()->can('klasifikasi.update'),
            'delete' => $request->user()->can('klasifikasi.delete'),
        ];
    }

    private function statuses(): array
    {
        return [
            ['label' => 'Aktif', 'value' => 'active'],
            ['label' => 'Nonaktif', 'value' => 'inactive'],
        ];
    }
}
