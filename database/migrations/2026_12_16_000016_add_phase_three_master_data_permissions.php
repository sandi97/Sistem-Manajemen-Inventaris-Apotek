<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const PERMISSIONS = [
        [3, 'lokasi_penyimpanan', 'SELECT', 'Phase 3: baca lokasi penyimpanan'],
        [3, 'lokasi_penyimpanan', 'INSERT', 'Phase 3: tambah lokasi penyimpanan'],
        [3, 'lokasi_penyimpanan', 'UPDATE', 'Phase 3: ubah lokasi penyimpanan'],
        [4, 'pemasok', 'SELECT', 'Phase 3: baca data pemasok'],
    ];

    public function up(): void
    {
        foreach (self::PERMISSIONS as [$roleId, $object, $action, $note]) {
            if (! DB::table('peran')->where('id_peran', $roleId)->exists()) {
                continue;
            }

            $exists = DB::table('izin_akses')
                ->where('id_peran', $roleId)
                ->where('objek', $object)
                ->where('tindakan', $action)
                ->exists();

            if (! $exists) {
                DB::table('izin_akses')->insert([
                    'id_peran' => $roleId,
                    'objek' => $object,
                    'tindakan' => $action,
                    'catatan' => $note,
                ]);
            }
        }
    }

    public function down(): void
    {
        foreach (self::PERMISSIONS as [$roleId, $object, $action, $note]) {
            DB::table('izin_akses')
                ->where('id_peran', $roleId)
                ->where('objek', $object)
                ->where('tindakan', $action)
                ->where('catatan', $note)
                ->delete();
        }
    }
};
