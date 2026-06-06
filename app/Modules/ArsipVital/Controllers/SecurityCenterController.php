<?php

namespace App\Modules\ArsipVital\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AccessLog;
use App\Models\AccessRequest;
use App\Models\Arsip;
use App\Models\BackupLog;
use App\Models\RecoveryLog;
use App\Modules\ArsipVital\Repositories\ArsipVitalRepository;
use App\Modules\ArsipVital\Requests\StoreRecoveryRequest;
use App\Modules\ArsipVital\Services\RecoveryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SecurityCenterController extends Controller
{
    public function __construct(
        private readonly ArsipVitalRepository $repository,
        private readonly RecoveryService $recoveries,
    ) {}

    public function dashboard(): Response
    {
        abort_unless(request()->user()->can('arsipvital.view') || request()->user()->can('backup.view'), 403);

        return Inertia::render('Security/Dashboard', [
            'metrics' => [
                'totalVital' => Arsip::where('tipe_arsip', 'VITAL')->count(),
                'accessRequests' => AccessRequest::where('status', 'MENUNGGU')->count(),
                'downloadsToday' => AccessLog::where('aksi', 'DOWNLOAD')->whereDate('created_at', today())->count(),
                'deniedAccess' => AccessLog::where('aksi', 'REJECT_ACCESS')->count(),
                'recoveryRequests' => RecoveryLog::where('status', 'REQUESTED')->count(),
                'lastBackup' => BackupLog::latest('created_at')->first(),
            ],
        ]);
    }

    public function accessRequests(Request $request): Response
    {
        $this->authorize('arsip-vital.approve');

        $filters = $request->only(['status', 'per_page']);

        return Inertia::render('Security/AccessRequests', [
            'items' => $this->repository->accessRequests($filters, (int) ($filters['per_page'] ?? 10)),
            'filters' => $filters,
        ]);
    }

    public function accessLogs(Request $request): Response
    {
        $this->authorize('arsip-vital.approve');

        $filters = $request->only(['aksi', 'per_page']);

        return Inertia::render('Security/AccessLogs', [
            'items' => $this->repository->accessLogs($filters, (int) ($filters['per_page'] ?? 15)),
            'filters' => $filters,
        ]);
    }

    public function backups(): Response
    {
        abort_unless(request()->user()->can('backup.view'), 403);

        return Inertia::render('Security/Backups', [
            'items' => $this->repository->backups(),
        ]);
    }

    public function recoveries(Request $request): Response
    {
        $this->authorize('arsip-vital.recover', Arsip::query()->where('tipe_arsip', 'VITAL')->first() ?? new Arsip(['tipe_arsip' => 'VITAL']));

        $filters = $request->only(['status', 'per_page']);

        return Inertia::render('Security/Recoveries', [
            'items' => $this->repository->recoveries($filters, (int) ($filters['per_page'] ?? 15)),
            'filters' => $filters,
        ]);
    }

    public function requestRecovery(StoreRecoveryRequest $request, Arsip $arsip): RedirectResponse
    {
        $this->recoveries->request($arsip, $request->user()->id, $request->validated('alasan'));

        return redirect()->route('security.recoveries')->with('success', 'Permintaan recovery berhasil dibuat.');
    }

    public function approveRecovery(Request $request, RecoveryLog $recoveryLog): RedirectResponse
    {
        $this->authorize('arsip-vital.recover', $recoveryLog->arsip);

        $this->recoveries->approve($recoveryLog, $request->user()->id);

        return back()->with('success', 'Recovery disetujui.');
    }

    public function markRecovered(Request $request, RecoveryLog $recoveryLog): RedirectResponse
    {
        $this->authorize('arsip-vital.recover', $recoveryLog->arsip);

        $this->recoveries->recovered($recoveryLog, $request->user()->id);

        return back()->with('success', 'Recovery selesai.');
    }
}
