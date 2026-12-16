<?php

namespace App\Providers;

use App\Auth\ApotekUserProvider;
use App\Models\Pengguna;
use App\Services\PermissionService;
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
        //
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
    }
}
