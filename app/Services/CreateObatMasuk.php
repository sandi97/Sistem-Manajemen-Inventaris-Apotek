<?php

namespace App\Services;

use App\Models\BatchObat;
use App\Models\DetailObatMasuk;
use App\Models\ObatMasuk;
use App\Models\Pengguna;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateObatMasuk
{
    public function __construct(private PermissionService $permissions)
    {
    }

    public function execute(Pengguna $user, array $data): ObatMasuk
    {
        $existing = $this->findExisting($data['no_transaksi']);

        if ($existing !== null) {
            return $this->returnExistingForOwner($existing, $user);
        }

        try {
            return DB::transaction(function () use ($user, $data): ObatMasuk {
                $existing = $this->findExisting($data['no_transaksi']);

                if ($existing !== null) {
                    return $this->returnExistingForOwner($existing, $user);
                }

                $transaction = ObatMasuk::create([
                    'no_transaksi' => $data['no_transaksi'],
                    'tanggal' => now(),
                    'id_pemasok' => $data['id_pemasok'],
                    'id_pengguna' => $user->id_pengguna,
                ]);

                $items = $data['items'];
                usort($items, function (array $left, array $right): int {
                    return [$left['nomor_batch'], (int) $left['id_obat']]
                        <=> [$right['nomor_batch'], (int) $right['id_obat']];
                });

                foreach ($items as $item) {
                    $batch = BatchObat::query()
                        ->where('nomor_batch', $item['nomor_batch'])
                        ->where('id_obat', $item['id_obat'])
                        ->lockForUpdate()
                        ->first();

                    if ($batch !== null) {
                        $sameExpiration = $batch->tanggal_kedaluwarsa->toDateString()
                            === $item['tanggal_kedaluwarsa'];
                        $sameLocation = (int) $batch->id_lokasi === (int) $item['id_lokasi'];

                        if (! $sameExpiration || ! $sameLocation) {
                            throw ValidationException::withMessages([
                                'items' => 'Nomor batch yang sudah ada harus memakai tanggal kedaluwarsa dan lokasi yang sama.',
                            ]);
                        }
                    } else {
                        $batch = BatchObat::create([
                            'nomor_batch' => $item['nomor_batch'],
                            'id_obat' => $item['id_obat'],
                            'tanggal_kedaluwarsa' => $item['tanggal_kedaluwarsa'],
                            'id_lokasi' => $item['id_lokasi'],
                            'jumlah_stok' => 0,
                        ]);
                    }

                    DetailObatMasuk::create([
                        'id_masuk' => $transaction->id_masuk,
                        'id_batch' => $batch->id_batch,
                        'jumlah' => $item['jumlah'],
                        'harga_beli' => $item['harga_beli'],
                    ]);
                }

                return $transaction;
            }, 3);
        } catch (QueryException $exception) {
            if (! $this->isDuplicateKey($exception)) {
                throw $exception;
            }

            $existing = $this->findExisting($data['no_transaksi']);

            if ($existing !== null) {
                return $this->returnExistingForOwner($existing, $user);
            }

            throw ValidationException::withMessages([
                'items' => 'Nomor batch dan obat tersebut sudah tercatat dengan data yang berbeda.',
            ]);
        }
    }

    private function findExisting(string $transactionNumber): ?ObatMasuk
    {
        return ObatMasuk::query()
            ->where('no_transaksi', $transactionNumber)
            ->first();
    }

    private function returnExistingForOwner(ObatMasuk $transaction, Pengguna $user): ObatMasuk
    {
        abort_unless((int) $transaction->id_pengguna === (int) $user->id_pengguna, 403);

        return $transaction;
    }

    private function isDuplicateKey(QueryException $exception): bool
    {
        return ($exception->errorInfo[0] ?? null) === '23000'
            && (int) ($exception->errorInfo[1] ?? 0) === 1062;
    }
}
