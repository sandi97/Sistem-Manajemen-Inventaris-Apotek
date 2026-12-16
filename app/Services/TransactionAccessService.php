<?php

namespace App\Services;

use App\Models\ObatKeluar;
use App\Models\ObatMasuk;
use App\Models\Pengguna;

class TransactionAccessService
{
    public function __construct(private PermissionService $permissions)
    {
    }

    public function canViewAnyIncoming(Pengguna $user): bool
    {
        return $this->canViewAllIncoming($user) || $this->canCreateIncoming($user);
    }

    public function canViewIncoming(Pengguna $user, ObatMasuk $transaction): bool
    {
        return $this->canViewAllIncoming($user)
            || ($this->canCreateIncoming($user)
                && (int) $transaction->id_pengguna === (int) $user->id_pengguna);
    }

    public function canCreateIncoming(Pengguna $user): bool
    {
        return $this->permissions->allows($user, 'obat_masuk', 'INSERT')
            && $this->permissions->allows($user, 'detail_obat_masuk', 'INSERT');
    }

    public function canViewAnyOutgoing(Pengguna $user): bool
    {
        return $this->canViewAllOutgoing($user)
            || ($user->peran?->nama_peran === 'kasir' && $this->canCreateOutgoing($user));
    }

    public function canViewOutgoing(Pengguna $user, ObatKeluar $transaction): bool
    {
        return $this->canViewAllOutgoing($user)
            || ($user->peran?->nama_peran === 'kasir'
                && $this->canCreateOutgoing($user)
                && (int) $transaction->id_pengguna === (int) $user->id_pengguna);
    }

    public function canCreateOutgoing(Pengguna $user): bool
    {
        return $this->permissions->allows($user, 'obat_keluar', 'INSERT')
            && $this->permissions->allows($user, 'detail_obat_keluar', 'INSERT');
    }

    public function canViewAllIncoming(Pengguna $user): bool
    {
        return $this->permissions->allows($user, 'obat_masuk', 'SELECT')
            && $this->permissions->allows($user, 'detail_obat_masuk', 'SELECT');
    }

    public function canViewAllOutgoing(Pengguna $user): bool
    {
        return $this->permissions->allows($user, 'obat_keluar', 'SELECT')
            && $this->permissions->allows($user, 'detail_obat_keluar', 'SELECT');
    }
}
