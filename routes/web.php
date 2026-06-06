<?php

use App\Http\Controllers\HealthCheckController;
use App\Http\Controllers\ProfileController;
use App\Modules\ArsipDinamis\Controllers\ArsipDinamisController;
use App\Modules\ArsipStatis\Controllers\ArsipStatisController;
use App\Modules\ArsipVital\Controllers\ArsipVitalController;
use App\Modules\ArsipVital\Controllers\SecurityCenterController;
use App\Modules\Dashboard\Controllers\DashboardController;
use App\Modules\Disposisi\Controllers\DisposisiController;
use App\Modules\JadwalRetensi\Controllers\JadwalRetensiController;
use App\Modules\KlasifikasiArsip\Controllers\KlasifikasiArsipController;
use App\Modules\Laporan\Controllers\ReportController;
use App\Modules\Monitoring\Controllers\AnalyticsController;
use App\Modules\Monitoring\Controllers\AuditCenterController;
use App\Modules\Monitoring\Controllers\ExecutiveDashboardController;
use App\Modules\Monitoring\Controllers\MonitoringCenterController;
use App\Modules\Peminjaman\Controllers\PeminjamanController;
use App\Modules\Pemusnahan\Controllers\PemusnahanController;
use App\Modules\Retensi\Controllers\RetensiController;
use App\Modules\Search\Controllers\SearchController;
use App\Modules\UnitKerja\Controllers\UnitKerjaController;
use App\Modules\UserManagement\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/health', HealthCheckController::class)
    ->middleware('throttle:health')
    ->name('health');

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified', 'can:dashboard.view'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Peminjaman routes
    Route::get('peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::post('peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('peminjaman/{peminjaman}', [PeminjamanController::class, 'show'])->name('peminjaman.show');
    Route::post('peminjaman/{peminjaman}/approve', [PeminjamanController::class, 'approve'])->name('peminjaman.approve');
    Route::post('peminjaman/{peminjaman}/reject', [PeminjamanController::class, 'reject'])->name('peminjaman.reject');
    Route::post('peminjaman/{peminjaman}/return', [PeminjamanController::class, 'returned'])->name('peminjaman.return');

    Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])
        ->name('users.reset-password');
    Route::resource('users', UserController::class)->except(['show']);

    Route::post('/units/{unit}/restore', [UnitKerjaController::class, 'restore'])
        ->name('units.restore');
    Route::resource('units', UnitKerjaController::class);

    Route::post('/jadwal-retensis/{jadwalRetensi}/restore', [JadwalRetensiController::class, 'restore'])
        ->name('jadwal-retensis.restore');
    Route::resource('jadwal-retensis', JadwalRetensiController::class);

    Route::post('/klasifikasi-arsips/{klasifikasiArsip}/restore', [KlasifikasiArsipController::class, 'restore'])
        ->name('klasifikasi-arsips.restore');
    Route::resource('klasifikasi-arsips', KlasifikasiArsipController::class);

    Route::post('/arsip-dinamis/{arsip}/restore', [ArsipDinamisController::class, 'restore'])
        ->name('arsip-dinamis.restore');
    Route::post('/arsip-dinamis/{arsip}/files', [ArsipDinamisController::class, 'uploadFile'])
        ->name('arsip-dinamis.files.store');
    Route::get('/arsip-dinamis/files/{arsipFile}/download', [ArsipDinamisController::class, 'downloadFile'])
        ->name('arsip-dinamis.files.download');
    Route::delete('/arsip-dinamis/files/{arsipFile}', [ArsipDinamisController::class, 'deleteFile'])
        ->name('arsip-dinamis.files.destroy');
    Route::resource('arsip-dinamis', ArsipDinamisController::class)
        ->parameters(['arsip-dinamis' => 'arsip']);

    Route::get('/arsip-statis', [ArsipStatisController::class, 'index'])
        ->name('arsip-statis.index');
    Route::get('/arsip-statis/create', [ArsipStatisController::class, 'create'])
        ->name('arsip-statis.create');
    Route::post('/arsip-statis', [ArsipStatisController::class, 'store'])
        ->name('arsip-statis.store');
    Route::post('/arsip-statis/{arsip}/restore', [ArsipStatisController::class, 'restore'])
        ->name('arsip-statis.restore');
    Route::post('/arsip-statis/{arsip}/files', [ArsipStatisController::class, 'uploadFile'])
        ->name('arsip-statis.files.store');
    Route::get('/arsip-statis/files/{arsipFile}/download', [ArsipStatisController::class, 'downloadFile'])
        ->name('arsip-statis.files.download');
    Route::delete('/arsip-statis/files/{arsipFile}', [ArsipStatisController::class, 'deleteFile'])
        ->name('arsip-statis.files.destroy');
    Route::get('/arsip-statis/{arsip}/edit', [ArsipStatisController::class, 'edit'])
        ->name('arsip-statis.edit');
    Route::put('/arsip-statis/{arsip}', [ArsipStatisController::class, 'update'])
        ->name('arsip-statis.update');
    Route::delete('/arsip-statis/{arsip}', [ArsipStatisController::class, 'destroy'])
        ->name('arsip-statis.destroy');
    Route::get('/arsip-statis/{arsip}', [ArsipStatisController::class, 'show'])
        ->name('arsip-statis.show');

    Route::get('/arsip-vital', [ArsipVitalController::class, 'index'])->name('arsip-vital.index');
    Route::get('/arsip-vital/create', [ArsipVitalController::class, 'create'])->name('arsip-vital.create');
    Route::post('/arsip-vital', [ArsipVitalController::class, 'store'])->name('arsip-vital.store');
    Route::post('/arsip-vital/{arsip}/restore', [ArsipVitalController::class, 'restore'])->name('arsip-vital.restore');
    Route::get('/arsip-vital/{arsip}/edit', [ArsipVitalController::class, 'edit'])->name('arsip-vital.edit');
    Route::put('/arsip-vital/{arsip}', [ArsipVitalController::class, 'update'])->name('arsip-vital.update');
    Route::delete('/arsip-vital/{arsip}', [ArsipVitalController::class, 'archive'])->name('arsip-vital.archive');
    Route::get('/arsip-vital/{arsip}', [ArsipVitalController::class, 'show'])->name('arsip-vital.show');
    Route::post('/arsip-vital/{arsip}/request-access', [ArsipVitalController::class, 'requestAccess'])->name('arsip-vital.request-access');
    Route::post('/arsip-vital/access-requests/{accessRequest}/approve', [ArsipVitalController::class, 'approveAccess'])->name('arsip-vital.access.approve');
    Route::post('/arsip-vital/access-requests/{accessRequest}/reject', [ArsipVitalController::class, 'rejectAccess'])->name('arsip-vital.access.reject');
    Route::get('/arsip-vital/files/{arsipFile}/download', [ArsipVitalController::class, 'download'])->name('arsip-vital.files.download');

    Route::get('/search', [SearchController::class, 'index'])
        ->middleware('can:search.view')
        ->name('search.index');
    Route::get('/search/results', [SearchController::class, 'results'])
        ->middleware(['can:search.view', 'throttle:search'])
        ->name('search.results');
    Route::get('/search/suggest', [SearchController::class, 'suggest'])
        ->middleware(['can:search.view', 'throttle:search'])
        ->name('search.suggest');
    Route::get('/search/analytics', [SearchController::class, 'analytics'])
        ->middleware('can:search.view')
        ->name('search.analytics');
    Route::get('/search/ocr-monitoring', [SearchController::class, 'ocrMonitoring'])
        ->middleware('can:ocr.view')
        ->name('search.ocr-monitoring');
    Route::get('/search/index-monitoring', [SearchController::class, 'indexMonitoring'])
        ->middleware('can:search.view')
        ->name('search.index-monitoring');
    Route::post('/search/ocr-results/{ocrResult}/reprocess', [SearchController::class, 'reprocessOcr'])
        ->middleware('can:ocr.reprocess')
        ->name('search.ocr.reprocess');
    Route::get('/search/open/{arsip}', [SearchController::class, 'open'])
        ->middleware('can:search.view')
        ->name('search.open');

    Route::get('/disposisi/my-task', [DisposisiController::class, 'myTask'])
        ->middleware('can:disposisi.view')
        ->name('disposisi.my-task');
    Route::get('/disposisi/{disposisi}/timeline', [DisposisiController::class, 'timeline'])
        ->middleware('can:disposisi.view')
        ->name('disposisi.timeline');
    Route::post('/disposisi/{disposisi}/approve', [DisposisiController::class, 'approve'])
        ->name('disposisi.approve');
    Route::post('/disposisi/{disposisi}/reject', [DisposisiController::class, 'reject'])
        ->name('disposisi.reject');
    Route::post('/disposisi/{disposisi}/forward', [DisposisiController::class, 'forward'])
        ->name('disposisi.forward');
    Route::post('/disposisi/{disposisi}/complete', [DisposisiController::class, 'complete'])
        ->name('disposisi.complete');
    Route::resource('disposisi', DisposisiController::class)->except(['destroy']);

    Route::get('/retensi', [RetensiController::class, 'index'])->name('retensi.index');
    Route::get('/retensi/{retensi}', [RetensiController::class, 'show'])->name('retensi.show');
    Route::post('/retensi/{retensi}/evaluate', [RetensiController::class, 'evaluate'])->name('retensi.evaluate');
    Route::post('/arsip-dinamis/{arsip}/transfer', [RetensiController::class, 'transfer'])->name('arsip.transfer');

    Route::get('/pemusnahan', [PemusnahanController::class, 'index'])->name('pemusnahan.index');
    Route::post('/pemusnahan', [PemusnahanController::class, 'store'])->name('pemusnahan.store');
    Route::get('/pemusnahan/{pemusnahan}', [PemusnahanController::class, 'show'])->name('pemusnahan.show');
    Route::post('/pemusnahan/{pemusnahan}/verify', [PemusnahanController::class, 'verify'])->name('pemusnahan.verify');
    Route::post('/pemusnahan/{pemusnahan}/approve', [PemusnahanController::class, 'approve'])->name('pemusnahan.approve');
    Route::post('/pemusnahan/{pemusnahan}/destroy-record', [PemusnahanController::class, 'destroyRecord'])->name('pemusnahan.destroy-record');

    Route::get('/security', [SecurityCenterController::class, 'dashboard'])->name('security.dashboard');
    Route::get('/security/access-requests', [SecurityCenterController::class, 'accessRequests'])->name('security.access-requests');
    Route::get('/security/access-logs', [SecurityCenterController::class, 'accessLogs'])->name('security.access-logs');
    Route::get('/security/backups', [SecurityCenterController::class, 'backups'])->name('security.backups');
    Route::get('/security/recoveries', [SecurityCenterController::class, 'recoveries'])->name('security.recoveries');
    Route::post('/security/arsip-vital/{arsip}/recovery', [SecurityCenterController::class, 'requestRecovery'])->name('security.recovery.request');
    Route::post('/security/recoveries/{recoveryLog}/approve', [SecurityCenterController::class, 'approveRecovery'])->name('security.recovery.approve');
    Route::post('/security/recoveries/{recoveryLog}/recovered', [SecurityCenterController::class, 'markRecovered'])->name('security.recovery.recovered');

    Route::get('/executive-dashboard', ExecutiveDashboardController::class)
        ->middleware('can:dashboard.view')
        ->name('executive.dashboard');
    Route::get('/analytics', AnalyticsController::class)
        ->middleware('can:analytics.view')
        ->name('analytics.index');
    Route::get('/audit-center', AuditCenterController::class)
        ->middleware('can:audit.view')
        ->name('audit.index');
    Route::get('/monitoring-center', MonitoringCenterController::class)
        ->middleware('can:dashboard.view')
        ->name('monitoring.index');
    Route::get('/reports', [ReportController::class, 'index'])
        ->middleware('can:report.view')
        ->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])
        ->middleware('can:report.export')
        ->name('reports.export');
    Route::get('/reports/schedules', [ReportController::class, 'schedules'])
        ->middleware('can:report.schedule')
        ->name('reports.schedules');
    Route::post('/reports/schedules', [ReportController::class, 'storeSchedule'])
        ->middleware('can:report.schedule')
        ->name('reports.schedules.store');
});

require __DIR__.'/auth.php';
