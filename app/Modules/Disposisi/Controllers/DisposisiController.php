<?php

namespace App\Modules\Disposisi\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Disposisi;
use App\Modules\Disposisi\Requests\ApproveDisposisiRequest;
use App\Modules\Disposisi\Requests\CompleteDisposisiRequest;
use App\Modules\Disposisi\Requests\ForwardDisposisiRequest;
use App\Modules\Disposisi\Requests\RejectDisposisiRequest;
use App\Modules\Disposisi\Requests\StoreDisposisiRequest;
use App\Modules\Disposisi\Requests\UpdateDisposisiRequest;
use App\Modules\Disposisi\Services\DisposisiService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DisposisiController extends Controller
{
    public function __construct(private readonly DisposisiService $disposisi) {}

    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Disposisi::class);

        $this->disposisi->ensureOverdue();

        $filters = $request->only(['search', 'status', 'prioritas', 'unit_id', 'from_date', 'to_date', 'per_page']);

        return Inertia::render('Disposisi/Index', [
            'items' => $this->disposisi->paginate($filters, (int) ($filters['per_page'] ?? 10), $request->user()),
            'filters' => $filters,
            'units' => $this->disposisi->unitOptions(),
            'priorities' => $this->priorityOptions(),
            'can' => [
                'create' => $request->user()->can('disposisi.create'),
            ],
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Disposisi::class);

        return Inertia::render('Disposisi/Create', [
            'arsips' => $this->disposisi->arsipOptions(),
            'users' => $this->disposisi->userOptions(),
            'units' => $this->disposisi->unitOptions(),
            'priorities' => $this->priorityOptions(),
        ]);
    }

    public function store(StoreDisposisiRequest $request)
    {
        $disposisi = $this->disposisi->create($request->validated());

        return redirect()->route('disposisi.show', $disposisi)->with('success', 'Disposisi berhasil dibuat.');
    }

    public function show(Disposisi $disposisi): Response
    {
        $this->authorize('view', $disposisi);

        return Inertia::render('Disposisi/Show', [
            'item' => $disposisi->load([
                'arsip:id,nomor_arsip,judul',
                'fromUser:id,name',
                'toUser:id,name',
                'fromUnit:id,kode,nama',
                'toUnit:id,kode,nama',
            ]),
            'timeline' => $this->disposisi->timelineForDisposisi($disposisi),
            'users' => $this->disposisi->userOptions(),
            'units' => $this->disposisi->unitOptions(),
            'can' => [
                'update' => request()->user()->can('disposisi.update'),
                'approve' => request()->user()->can('disposisi.approve'),
                'reject' => request()->user()->can('disposisi.reject'),
                'complete' => request()->user()->can('disposisi.complete'),
            ],
        ]);
    }

    public function edit(Disposisi $disposisi): Response
    {
        $this->authorize('update', $disposisi);

        return Inertia::render('Disposisi/Edit', [
            'item' => $disposisi->only([
                'id',
                'arsip_id',
                'to_user_id',
                'to_unit_id',
                'prioritas',
                'instruksi',
                'catatan',
                'due_at',
            ]),
            'arsips' => $this->disposisi->arsipOptions(),
            'users' => $this->disposisi->userOptions(),
            'units' => $this->disposisi->unitOptions(),
            'priorities' => $this->priorityOptions(),
        ]);
    }

    public function update(UpdateDisposisiRequest $request, Disposisi $disposisi)
    {
        $this->disposisi->update($disposisi, $request->validated());

        return redirect()->route('disposisi.show', $disposisi)->with('success', 'Disposisi berhasil diperbarui.');
    }

    public function approve(ApproveDisposisiRequest $request, Disposisi $disposisi)
    {
        $this->authorize('approve', $disposisi);

        $this->disposisi->approve($disposisi, $request->validated('catatan'));

        return redirect()->route('disposisi.show', $disposisi)->with('success', 'Disposisi berhasil disetujui.');
    }

    public function reject(RejectDisposisiRequest $request, Disposisi $disposisi)
    {
        $this->authorize('reject', $disposisi);

        $this->disposisi->reject($disposisi, $request->validated('catatan'));

        return redirect()->route('disposisi.show', $disposisi)->with('success', 'Disposisi ditolak.');
    }

    public function forward(ForwardDisposisiRequest $request, Disposisi $disposisi)
    {
        $this->authorize('approve', $disposisi);

        $this->disposisi->forward($disposisi, $request->validated(), $request->validated('catatan'));

        return redirect()->route('disposisi.show', $disposisi)->with('success', 'Disposisi berhasil diteruskan.');
    }

    public function complete(CompleteDisposisiRequest $request, Disposisi $disposisi)
    {
        $this->authorize('complete', $disposisi);

        $this->disposisi->complete($disposisi, $request->validated('catatan'));

        return redirect()->route('disposisi.show', $disposisi)->with('success', 'Disposisi selesai.');
    }

    public function myTask(Request $request): Response
    {
        $this->authorize('viewAny', Disposisi::class);

        $filters = $request->only(['search', 'status', 'prioritas', 'unit_id', 'from_date', 'to_date', 'per_page']);

        return Inertia::render('Disposisi/MyTask', [
            'items' => $this->disposisi->tasksForUser($request->user(), $filters, (int) ($filters['per_page'] ?? 10)),
            'filters' => $filters,
            'units' => $this->disposisi->unitOptions(),
            'priorities' => $this->priorityOptions(),
        ]);
    }

    public function timeline(Disposisi $disposisi): Response
    {
        $this->authorize('view', $disposisi);

        return Inertia::render('Disposisi/Timeline', [
            'item' => $disposisi->load([
                'arsip:id,nomor_arsip,judul',
                'fromUser:id,name',
                'toUser:id,name',
                'fromUnit:id,kode,nama',
                'toUnit:id,kode,nama',
            ]),
            'timeline' => $this->disposisi->timelineForDisposisi($disposisi),
        ]);
    }

    private function priorityOptions(): array
    {
        return [
            ['label' => 'Rendah', 'value' => Disposisi::PRIORITY_RENDAH],
            ['label' => 'Normal', 'value' => Disposisi::PRIORITY_NORMAL],
            ['label' => 'Tinggi', 'value' => Disposisi::PRIORITY_TINGGI],
            ['label' => 'Urgent', 'value' => Disposisi::PRIORITY_URGENT],
        ];
    }
}
