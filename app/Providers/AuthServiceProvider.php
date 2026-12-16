<?php

namespace App\Providers;

use App\Auth\ApotekUserProvider;
use App\Models\ObatKeluar;
use App\Models\ObatMasuk;
use App\Models\KoreksiStok;
use App\Models\Pengguna;
use App\Policies\KoreksiStokPolicy;
use App\Policies\ObatKeluarPolicy;
use App\Policies\ObatMasukPolicy;
use App\Services\PermissionService;
use App\Services\ReportAccessService;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        ObatKeluar::class => ObatKeluarPolicy::class,
        ObatMasuk::class => ObatMasukPolicy::class,
        KoreksiStok::class => KoreksiStokPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        Auth::provider('apotek', function ($app, array $config) {
            return new ApotekUserProvider($app['hash'], $config['model']);
        });

        Gate::define('apotek-permission', function (Pengguna $user, string $object, string $action): bool {
            return app(PermissionService::class)->allows($user, $object, $action);
        });

        Gate::define('apotek-pos', function (Pengguna $user): bool {
            return $user->peran?->nama_peran === 'kasir'
                && app(\App\Services\TransactionAccessService::class)->canCreateOutgoing($user)
                && app(PermissionService::class)->allows($user, 'obat', 'SELECT');
        });

        foreach (['persediaan', 'penerimaan', 'penjualan', 'koreksi', 'audit'] as $report) {
            Gate::define('apotek-report-'.$report, function (Pengguna $user) use ($report): bool {
                return app(ReportAccessService::class)->allows($user, $report);
            });
        }
    }
}
