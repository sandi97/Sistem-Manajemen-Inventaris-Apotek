<?php

namespace App\Services;

use App\Models\Pengguna;

class ReportAccessService
{
    public function __construct(
        private PermissionService $permissions,
        private TransactionAccessService $transactions,
        private KoreksiStokAccessService $corrections
    ) {
    }

    public function allows(Pengguna $user, string $report): bool
    {
        return match ($report) {
            'persediaan' => $this->permissions->allows($user, 'laporan_persediaan', 'SELECT')
                || $this->permissions->allows($user, 'batch_obat', 'SELECT'),
            'penerimaan' => $this->canViewAllIncoming($user)
                || $this->transactions->canViewAnyIncoming($user),
            'penjualan' => $this->canViewAllOutgoing($user)
                || $this->transactions->canViewAnyOutgoing($user),
            'koreksi' => $this->corrections->canViewAny($user),
            'audit' => $this->permissions->allows($user, 'log_aktivitas', 'SELECT'),
            default => false,
        };
    }

    public function canViewAllIncoming(Pengguna $user): bool
    {
        return $this->permissions->allows($user, 'laporan_penerimaan', 'SELECT')
            || $this->transactions->canViewAllIncoming($user);
    }

    public function canViewAllOutgoing(Pengguna $user): bool
    {
        return $this->permissions->allows($user, 'laporan_penjualan', 'SELECT')
            || $this->transactions->canViewAllOutgoing($user);
    }

    public function canViewPurchasePrice(Pengguna $user): bool
    {
        return $this->permissions->allows($user, 'detail_obat_masuk', 'SELECT');
    }

    public function canViewAllCorrections(Pengguna $user): bool
    {
        return $this->corrections->canDecide($user);
    }
}
