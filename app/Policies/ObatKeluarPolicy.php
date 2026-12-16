<?php

namespace App\Policies;

use App\Models\ObatKeluar;
use App\Models\Pengguna;
use App\Services\TransactionAccessService;

class ObatKeluarPolicy
{
    public function viewAny(Pengguna $user): bool
    {
        return app(TransactionAccessService::class)->canViewAnyOutgoing($user);
    }

    public function view(Pengguna $user, ObatKeluar $transaction): bool
    {
        return app(TransactionAccessService::class)->canViewOutgoing($user, $transaction);
    }

    public function create(Pengguna $user): bool
    {
        return app(TransactionAccessService::class)->canCreateOutgoing($user);
    }

    public function createSale(Pengguna $user): bool
    {
        return $user->peran?->nama_peran === 'kasir'
            && app(TransactionAccessService::class)->canCreateOutgoing($user);
    }
}
