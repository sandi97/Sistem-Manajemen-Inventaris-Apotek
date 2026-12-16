<?php

namespace App\Policies;

use App\Models\KoreksiStok;
use App\Models\Pengguna;
use App\Services\KoreksiStokAccessService;

class KoreksiStokPolicy
{
    public function viewAny(Pengguna $user): bool
    {
        return app(KoreksiStokAccessService::class)->canViewAny($user);
    }

    public function view(Pengguna $user, KoreksiStok $koreksi): bool
    {
        return app(KoreksiStokAccessService::class)->canView($user, $koreksi);
    }

    public function create(Pengguna $user): bool
    {
        return app(KoreksiStokAccessService::class)->canCreate($user);
    }

    public function decide(Pengguna $user): bool
    {
        return app(KoreksiStokAccessService::class)->canDecide($user);
    }
}
