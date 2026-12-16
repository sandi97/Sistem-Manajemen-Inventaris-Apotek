<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (! DB::table('peran')->where('id_peran', 6)->exists()) {
            return;
        }

        $exists = DB::table('izin_akses')
            ->where('id_peran', 6)
            ->where('objek', 'log_aktivitas')
            ->where('tindakan', 'SELECT')
            ->exists();

        if (! $exists) {
            DB::table('izin_akses')->insert([
                'id_peran' => 6,
                'objek' => 'log_aktivitas',
                'tindakan' => 'SELECT',
                'catatan' => 'Phase 6: audit read-only',
            ]);
        }
    }

    public function down(): void
    {
        DB::table('izin_akses')
            ->where('id_peran', 6)
            ->where('objek', 'log_aktivitas')
            ->where('tindakan', 'SELECT')
            ->where('catatan', 'Phase 6: audit read-only')
            ->delete();
    }
};
