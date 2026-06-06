<?php

namespace App\Modules\UnitKerja\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use App\Modules\UnitKerja\DTOs\UnitData;
use App\Modules\UnitKerja\Requests\StoreUnitRequest;
use App\Modules\UnitKerja\Requests\UpdateUnitRequest;
use App\Modules\UnitKerja\Services\UnitService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UnitKerjaController extends Controller
{
    public function __construct(private readonly UnitService $units) {}

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Unit::class);

        $filters = $request->only(['search', 'status', 'trashed', 'per_page']);

        return Inertia::render('UnitKerja/Index', [
            'items' => $this->units->paginate($filters),
            'filters' => $filters,
            'can' => $this->permissions($request),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Unit::class);

        return Inertia::render('UnitKerja/Create', [
            'parents' => $this->units->parentOptions(),
            'statuses' => $this->statuses(),
            'types' => $this->types(),
        ]);
    }

    public function store(StoreUnitRequest $request): RedirectResponse
    {
        $this->units->create(UnitData::fromArray($request->validated()));

        return redirect()->route('units.index')->with('success', 'Unit kerja berhasil dibuat.');
    }

    public function show(Unit $unit): Response
    {
        $this->authorize('view', $unit);

        return Inertia::render('UnitKerja/Show', [
            'item' => $unit->load(['parent:id,kode,nama', 'children:id,parent_id,kode,nama,status']),
        ]);
    }

    public function edit(Unit $unit): Response
    {
        $this->authorize('update', $unit);

        return Inertia::render('UnitKerja/Edit', [
            'item' => $unit->only(['id', 'parent_id', 'kode', 'nama', 'tipe', 'alamat', 'status']),
            'parents' => $this->units->parentOptions($unit->id),
            'statuses' => $this->statuses(),
            'types' => $this->types(),
        ]);
    }

    public function update(UpdateUnitRequest $request, Unit $unit): RedirectResponse
    {
        $this->units->update($unit, UnitData::fromArray($request->validated()));

        return redirect()->route('units.index')->with('success', 'Unit kerja berhasil diperbarui.');
    }

    public function destroy(Unit $unit): RedirectResponse
    {
        $this->authorize('delete', $unit);

        $this->units->delete($unit);

        return redirect()->route('units.index')->with('success', 'Unit kerja berhasil dihapus.');
    }

    public function restore(Request $request, int $unit): RedirectResponse
    {
        abort_unless($request->user()->can('unit.update'), 403);

        $this->units->restore($unit);

        return redirect()->route('units.index')->with('success', 'Unit kerja berhasil direstore.');
    }

    private function permissions(Request $request): array
    {
        return [
            'create' => $request->user()->can('unit.create'),
            'update' => $request->user()->can('unit.update'),
            'delete' => $request->user()->can('unit.delete'),
        ];
    }

    private function statuses(): array
    {
        return [
            ['label' => 'Aktif', 'value' => 'active'],
            ['label' => 'Nonaktif', 'value' => 'inactive'],
        ];
    }

    private function types(): array
    {
        return [
            ['label' => 'Universitas', 'value' => 'universitas'],
            ['label' => 'Fakultas', 'value' => 'fakultas'],
            ['label' => 'Bagian', 'value' => 'bagian'],
            ['label' => 'Unit', 'value' => 'unit'],
        ];
    }
}
