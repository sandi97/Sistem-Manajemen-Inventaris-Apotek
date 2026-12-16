<?php

namespace App\Services;

use App\Models\Pengguna;

class PermissionService
{
    private const KNOWN_OBJECTS = [
        'batch_obat',
        'konfigurasi_sistem',
        'detail_obat_keluar',
        'detail_obat_masuk',
        'izin_akses',
        'koreksi_stok',
        'laporan_penerimaan',
        'laporan_penjualan',
        'laporan_persediaan',
        'lokasi_penyimpanan',
        'log_aktivitas',
        'obat',
        'obat_keluar',
        'obat_masuk',
        'pemasok',
        'pengguna',
        'pengujian_hak_akses',
        'peran',
    ];

    private const LEGACY_OBJECTS = [
        'laporan persediaan, penerimaan, penjualan' => [
            'laporan_persediaan',
            'laporan_penerimaan',
            'laporan_penjualan',
        ],
        'obat_masuk / detail_obat_masuk' => [
            'obat_masuk',
            'detail_obat_masuk',
        ],
        'obat_keluar / detail_obat_keluar' => [
            'obat_keluar',
            'detail_obat_keluar',
        ],
        'obat (tanpa harga_beli)' => ['obat'],
        'db_apotek' => [
            'konfigurasi_sistem',
            'pengguna',
            'peran',
            'izin_akses',
            'pengujian_hak_akses',
        ],
    ];

    public function allows(Pengguna $user, string $object, string $action): bool
    {
        if ($user->status_akun !== 'aktif') {
            return false;
        }

        $object = strtolower(trim($object));
        $action = strtoupper(trim($action));

        if (! in_array($object, self::KNOWN_OBJECTS, true)
            || ! in_array($action, ['SELECT', 'INSERT', 'UPDATE', 'DELETE'], true)) {
            return false;
        }

        $role = $user->peran;

        if ($role === null) {
            return false;
        }

        foreach ($role->izinAkses as $permission) {
            $permissionObjects = $this->objectsForPermission($permission->objek);

            if (! in_array($object, $permissionObjects, true)) {
                continue;
            }

            $permissionAction = strtoupper($permission->tindakan);

            if ($permissionAction === 'ALL' || $permissionAction === $action) {
                return true;
            }
        }

        return false;
    }

    public function canViewPurchasePrice(?Pengguna $user): bool
    {
        return $user !== null
            && $user->status_akun === 'aktif'
            && in_array($user->peran?->nama_peran, ['apoteker', 'teknis'], true);
    }

    private function objectsForPermission(string $object): array
    {
        $object = strtolower(trim($object));

        if (isset(self::LEGACY_OBJECTS[$object])) {
            return self::LEGACY_OBJECTS[$object];
        }

        return in_array($object, self::KNOWN_OBJECTS, true) ? [$object] : [];
    }
}
