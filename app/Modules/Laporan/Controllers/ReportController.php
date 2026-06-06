<?php

namespace App\Modules\Laporan\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Laporan\Requests\ExportReportRequest;
use App\Modules\Laporan\Requests\StoreScheduledReportRequest;
use App\Modules\Laporan\Services\ReportService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(): Response
    {
        activity('laporan')
            ->event('viewed')
            ->log('View Report Center');

        return Inertia::render('Reports/Index', [
            'jenisLaporan' => ['arsip', 'disposisi', 'retensi', 'peminjaman', 'pemusnahan'],
            'formats' => ['excel'],
        ]);
    }

    public function export(ExportReportRequest $request, ReportService $reports): StreamedResponse
    {
        $validated = $request->validated();
        $export = $reports->export(
            $validated['jenis_laporan'],
            $validated['format'],
            collect($validated)->except(['jenis_laporan', 'format'])->filter()->all()
        );

        activity('laporan')
            ->event('downloaded')
            ->withProperties(['filename' => $export['filename']])
            ->log('Download Report');

        return response()->streamDownload(
            fn () => print $export['content'],
            $export['filename'],
            [
                'Content-Type' => $export['mime'],
                'Cache-Control' => 'no-store, no-cache, must-revalidate',
            ]
        );
    }

    public function schedules(ReportService $reports): Response
    {
        return Inertia::render('Reports/Schedules', [
            'scheduledReports' => $reports->schedules(),
        ]);
    }

    public function storeSchedule(StoreScheduledReportRequest $request, ReportService $reports): RedirectResponse
    {
        $reports->schedule($request->validated());

        return redirect()
            ->route('reports.schedules')
            ->with('success', 'Scheduled report berhasil dibuat.');
    }
}
