<?php

namespace App\Services;

use App\Models\KoreksiStok;
use App\Models\Pengguna;

class KoreksiStokAccessService
{
    public function __construct(private PermissionService $permissions)
    {
    }

    public function canViewAny(Pengguna $user): bool
    {
        return $this->canDecide($user) || $this->canCreate($user);
    }

    public function canView(Pengguna $user, KoreksiStok $koreksi): bool
    {
        return $this->canDecide($user)
            || ($this->canCreate($user)
                && (int) $koreksi->diajukan_oleh === (int) $user->id_pengguna);
    }

    public function canCreate(Pengguna $user): bool
    {
        return $this->permissions->allows($user, 'koreksi_stok', 'INSERT');
    }

    public function canDecide(Pengguna $user): bool
    {
        return $this->permissions->allows($user, 'koreksi_stok', 'UPDATE');
    }
}
