<?php

namespace App\Modules\JadwalRetensi\Controllers;

use App\Http\Controllers\Controller;
use App\Models\JadwalRetensi;
use App\Modules\JadwalRetensi\DTOs\JadwalRetensiData;
use App\Modules\JadwalRetensi\Requests\StoreJadwalRetensiRequest;
use App\Modules\JadwalRetensi\Requests\UpdateJadwalRetensiRequest;
use App\Modules\JadwalRetensi\Services\JadwalRetensiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class JadwalRetensiController extends Controller
{
    public function __construct(private readonly JadwalRetensiService $jadwalRetensis) {}

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', JadwalRetensi::class);

        $filters = $request->only(['search', 'status', 'nasib_akhir', 'trashed', 'per_page']);

        return Inertia::render('JadwalRetensi/Index', [
            'items' => $this->jadwalRetensis->paginate($filters),
            'filters' => $filters,
            'nasibAkhirOptions' => $this->jadwalRetensis->nasibAkhirOptions(),
            'can' => $this->permissions($request),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', JadwalRetensi::class);

        return Inertia::render('JadwalRetensi/Create', [
            'statuses' => $this->statuses(),
            'nasibAkhirOptions' => $this->jadwalRetensis->nasibAkhirOptions(),
        ]);
    }

    public function store(StoreJadwalRetensiRequest $request): RedirectResponse
    {
        $this->jadwalRetensis->create(JadwalRetensiData::fromArray($request->validated()));

        return redirect()->route('jadwal-retensis.index')->with('success', 'JRA berhasil dibuat.');
    }

    public function show(JadwalRetensi $jadwalRetensi): Response
    {
        $this->authorize('view', $jadwalRetensi);

        return Inertia::render('JadwalRetensi/Show', [
            'item' => $jadwalRetensi->load('klasifikasiArsips:id,jadwal_retensi_id,kode,nama,status'),
        ]);
    }

    public function edit(JadwalRetensi $jadwalRetensi): Response
    {
        $this->authorize('update', $jadwalRetensi);

        return Inertia::render('JadwalRetensi/Edit', [
            'item' => $jadwalRetensi->only([
                'id',
                'kode',
                'nama',
                'retensi_aktif_tahun',
                'retensi_inaktif_tahun',
                'nasib_akhir',
                'dasar_hukum',
                'keterangan',
                'status',
            ]),
            'statuses' => $this->statuses(),
            'nasibAkhirOptions' => $this->jadwalRetensis->nasibAkhirOptions(),
        ]);
    }

    public function update(UpdateJadwalRetensiRequest $request, JadwalRetensi $jadwalRetensi): RedirectResponse
    {
        $this->jadwalRetensis->update($jadwalRetensi, JadwalRetensiData::fromArray($request->validated()));

        return redirect()->route('jadwal-retensis.index')->with('success', 'JRA berhasil diperbarui.');
    }

    public function destroy(JadwalRetensi $jadwalRetensi): RedirectResponse
    {
        $this->authorize('delete', $jadwalRetensi);

        $this->jadwalRetensis->delete($jadwalRetensi);

        return redirect()->route('jadwal-retensis.index')->with('success', 'JRA berhasil dihapus.');
    }

    public function restore(Request $request, int $jadwalRetensi): RedirectResponse
    {
        abort_unless($request->user()->can('jra.update'), 403);

        $this->jadwalRetensis->restore($jadwalRetensi);

        return redirect()->route('jadwal-retensis.index')->with('success', 'JRA berhasil direstore.');
    }

    private function permissions(Request $request): array
    {
        return [
            'create' => $request->user()->can('jra.create'),
            'update' => $request->user()->can('jra.update'),
            'delete' => $request->user()->can('jra.delete'),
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
