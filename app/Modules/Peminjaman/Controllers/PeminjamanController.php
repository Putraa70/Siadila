<?php

namespace App\Modules\Peminjaman\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Modules\Peminjaman\Requests\StorePeminjamanRequest;
use App\Modules\Peminjaman\Requests\ApprovePeminjamanRequest;
use App\Modules\Peminjaman\Requests\ReturnPeminjamanRequest;
use App\Modules\Peminjaman\Services\PeminjamanService;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function __construct(protected PeminjamanService $service)
    {
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', Peminjaman::class);
        $filters = $request->only(['search', 'status', 'per_page']);
        $items = $this->service->paginate($filters, (int) ($filters['per_page'] ?? 15), $request->user());

        return inertia('Peminjaman/Index', compact('items', 'filters'));
    }

    public function store(StorePeminjamanRequest $request)
    {
        $data = $request->validated();
        $data['requested_by'] = $request->user()->id;
        $p = $this->service->create($data);
        return redirect()->route('peminjaman.show', $p->id)->with('success', 'Peminjaman diajukan');
    }

    public function show(Peminjaman $peminjaman)
    {
        $this->authorize('view', $peminjaman);
        $peminjaman->load(['arsip', 'requestedBy', 'approvedBy']);
        return inertia('Peminjaman/Show', compact('peminjaman'));
    }

    public function approve(ApprovePeminjamanRequest $request, Peminjaman $peminjaman)
    {
        $this->authorize('approve', Peminjaman::class);
        $this->service->approve($peminjaman, $request->user()->id);
        return back()->with('success', 'Peminjaman disetujui');
    }

    public function reject(ApprovePeminjamanRequest $request, Peminjaman $peminjaman)
    {
        $this->authorize('reject', Peminjaman::class);
        $this->service->reject($peminjaman, $request->user()->id, $request->input('catatan'));
        return back()->with('success', 'Peminjaman ditolak');
    }

    public function returned(ReturnPeminjamanRequest $request, Peminjaman $peminjaman)
    {
        $this->authorize('return', Peminjaman::class);
        $this->service->markReturned($peminjaman, $request->user()->id, $request->input('catatan'));
        return back()->with('success', 'Peminjaman ditandai dikembalikan');
    }
}
