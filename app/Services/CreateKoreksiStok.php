<?php

namespace App\Services;

use App\Models\BatchObat;
use App\Models\KoreksiStok;
use App\Models\Pengguna;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateKoreksiStok
{
    public function execute(Pengguna $user, array $data): KoreksiStok
    {
        return DB::transaction(function () use ($user, $data): KoreksiStok {
            $batch = BatchObat::query()
                ->whereKey($data['id_batch'])
                ->lockForUpdate()
                ->first();

            if ($batch === null) {
                throw ValidationException::withMessages([
                    'id_batch' => 'Batch yang dipilih tidak lagi tersedia.',
                ]);
            }

            return KoreksiStok::create([
                'id_batch' => $data['id_batch'],
                'jumlah_baru' => $data['jumlah_baru'],
                'alasan' => $data['alasan'],
                'diajukan_oleh' => $user->id_pengguna,
                'tgl_pengajuan' => now(),
                'status' => 'diajukan',
                'disetujui_oleh' => null,
                'tgl_persetujuan' => null,
            ]);
        });
    }
}
