<?php

namespace App\Providers;

use App\Models\Arsip;
use App\Models\Disposisi;
use App\Models\JadwalRetensi;
use App\Models\KlasifikasiArsip;
use App\Models\Peminjaman;
use App\Models\Pemusnahan;
use App\Models\Retensi;
use App\Models\Unit;
use App\Models\User;
use App\Policies\ArsipPolicy;
use App\Policies\ArsipStatisPolicy;
use App\Policies\ArsipVitalPolicy;
use App\Policies\DisposisiPolicy;
use App\Policies\JadwalRetensiPolicy;
use App\Policies\KlasifikasiArsipPolicy;
use App\Policies\PeminjamanPolicy;
use App\Policies\PemusnahanPolicy;
use App\Policies\RetensiPolicy;
use App\Policies\UnitPolicy;
use App\Policies\UserPolicy;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::before(fn (User $user): ?bool => $user->hasRole('Super Admin') ? true : null);

        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(Unit::class, UnitPolicy::class);
        Gate::policy(JadwalRetensi::class, JadwalRetensiPolicy::class);
        Gate::policy(KlasifikasiArsip::class, KlasifikasiArsipPolicy::class);
        Gate::policy(Arsip::class, ArsipPolicy::class);
        Gate::define('arsip-statis.viewAny', [ArsipStatisPolicy::class, 'viewAny']);
        Gate::define('arsip-statis.view', [ArsipStatisPolicy::class, 'view']);
        Gate::define('arsip-statis.download', [ArsipStatisPolicy::class, 'download']);
        Gate::define('arsip-statis.create', [ArsipStatisPolicy::class, 'create']);
        Gate::define('arsip-statis.update', [ArsipStatisPolicy::class, 'update']);
        Gate::define('arsip-statis.delete', [ArsipStatisPolicy::class, 'delete']);
        Gate::define('arsip-statis.restore', [ArsipStatisPolicy::class, 'restore']);
        Gate::define('arsip-vital.viewAny', [ArsipVitalPolicy::class, 'viewAny']);
        Gate::define('arsip-vital.view', [ArsipVitalPolicy::class, 'view']);
        Gate::define('arsip-vital.request', [ArsipVitalPolicy::class, 'request']);
        Gate::define('arsip-vital.approve', [ArsipVitalPolicy::class, 'approve']);
        Gate::define('arsip-vital.download', [ArsipVitalPolicy::class, 'download']);
        Gate::define('arsip-vital.recover', [ArsipVitalPolicy::class, 'recover']);
        Gate::define('arsip-vital.create', [ArsipVitalPolicy::class, 'create']);
        Gate::define('arsip-vital.update', [ArsipVitalPolicy::class, 'update']);
        Gate::define('arsip-vital.archive', [ArsipVitalPolicy::class, 'archive']);
        Gate::define('arsip-vital.restore', [ArsipVitalPolicy::class, 'restore']);
        Gate::policy(Disposisi::class, DisposisiPolicy::class);
        Gate::policy(Retensi::class, RetensiPolicy::class);
        Gate::policy(Peminjaman::class, PeminjamanPolicy::class);
        Gate::policy(Pemusnahan::class, PemusnahanPolicy::class);

        RateLimiter::for('health', fn (Request $request) => Limit::perMinute(60)->by($request->ip()));
        RateLimiter::for('search', fn (Request $request) => Limit::perMinute(30)->by($request->user()?->id ?: $request->ip()));
        RateLimiter::for('download', fn (Request $request) => Limit::perMinute(20)->by($request->user()?->id ?: $request->ip()));

        Vite::prefetch(concurrency: 3);
    }
}
