<?php

namespace App\Services;

use App\Models\KoreksiStok;
use App\Models\Pengguna;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DecideKoreksiStok
{
    public function execute(Pengguna $approver, KoreksiStok $koreksi, string $status): KoreksiStok
    {
        if (! in_array($status, ['disetujui', 'ditolak'], true)) {
            throw ValidationException::withMessages([
                'status' => 'Keputusan koreksi tidak valid.',
            ]);
        }

        return DB::transaction(function () use ($approver, $koreksi, $status): KoreksiStok {
            $lockedKoreksi = KoreksiStok::query()
                ->whereKey($koreksi->id_koreksi)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedKoreksi->status !== 'diajukan') {
                throw ValidationException::withMessages([
                    'status' => 'Koreksi ini sudah diputuskan dan tidak dapat diubah lagi.',
                ]);
            }

            $lockedKoreksi->status = $status;
            $lockedKoreksi->disetujui_oleh = $approver->id_pengguna;
            $lockedKoreksi->tgl_persetujuan = now();
            $lockedKoreksi->save();

            return $lockedKoreksi;
        });
    }
}
