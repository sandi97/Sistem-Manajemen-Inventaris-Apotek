<?php

namespace App\Policies;

use App\Models\ObatMasuk;
use App\Models\Pengguna;
use App\Services\TransactionAccessService;

class ObatMasukPolicy
{
    public function viewAny(Pengguna $user): bool
    {
        return app(TransactionAccessService::class)->canViewAnyIncoming($user);
    }

    public function view(Pengguna $user, ObatMasuk $transaction): bool
    {
        return app(TransactionAccessService::class)->canViewIncoming($user, $transaction);
    }

    public function create(Pengguna $user): bool
    {
        return app(TransactionAccessService::class)->canCreateIncoming($user);
    }
}
