<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const PERMISSIONS = [
        [3, 'obat', 'SELECT', 'Phase 4: pilih obat untuk penerimaan'],
        [3, 'pemasok', 'SELECT', 'Phase 4: pilih pemasok untuk penerimaan'],
        [3, 'batch_obat', 'INSERT', 'Phase 4: buat batch melalui penerimaan'],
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
