<?php

namespace App\Services;

use App\Models\BatchObat;
use App\Models\DetailObatKeluar;
use App\Models\Obat;
use App\Models\ObatKeluar;
use App\Models\Pengguna;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateObatKeluar
{
    public function execute(Pengguna $user, array $data): ObatKeluar
    {
        $existing = $this->findExisting($data['no_transaksi']);

        if ($existing !== null) {
            return $this->returnExistingForOwner($existing, $user);
        }

        try {
            return DB::transaction(function () use ($user, $data): ObatKeluar {
                $existing = $this->findExisting($data['no_transaksi']);

                if ($existing !== null) {
                    return $this->returnExistingForOwner($existing, $user);
                }

                $itemsByBatch = [];
                foreach ($data['items'] as $item) {
                    $batchId = (int) $item['id_batch'];
                    $itemsByBatch[$batchId][] = $item;
                }

                $batchIds = array_keys($itemsByBatch);
                sort($batchIds, SORT_NUMERIC);

                $batches = BatchObat::query()
                    ->whereIn('id_batch', $batchIds)
                    ->orderBy('id_batch')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id_batch');

                if ($batches->count() !== count($batchIds)) {
                    throw ValidationException::withMessages([
                        'items' => 'Salah satu batch yang dipilih tidak lagi tersedia.',
                    ]);
                }

                $productIds = $batches->pluck('id_obat')->unique()->sort()->values();
                $products = Obat::query()
                    ->select(['id_obat', 'harga_jual'])
                    ->whereIn('id_obat', $productIds)
                    ->orderBy('id_obat')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id_obat');

                foreach ($itemsByBatch as $batchId => $items) {
                    $batch = $batches->get($batchId);
                    $totalQuantity = 0;

                    foreach ($items as $item) {
                        if ((int) $item['id_obat'] !== (int) $batch->id_obat) {
                            throw ValidationException::withMessages([
                                'items' => 'Batch yang dipilih bukan milik obat tersebut.',
                            ]);
                        }

                        $quantity = (int) $item['jumlah'];
                        if ($quantity < 1) {
                            throw ValidationException::withMessages([
                                'items' => 'Jumlah obat harus lebih dari nol.',
                            ]);
                        }

                        $totalQuantity += $quantity;
                    }

                    if ($batch->tanggal_kedaluwarsa->lt(now()->startOfDay())) {
                        throw ValidationException::withMessages([
                            'items' => 'Batch kedaluwarsa tidak dapat dijual.',
                        ]);
                    }

                    if ($batch->jumlah_stok < $totalQuantity) {
                        throw ValidationException::withMessages([
                            'items' => 'Stok batch tidak mencukupi untuk jumlah yang diminta.',
                        ]);
                    }
                }

                $transaction = ObatKeluar::create([
                    'no_transaksi' => $data['no_transaksi'],
                    'tanggal' => now(),
                    'tujuan_pengeluaran' => 'penjualan',
                    'id_pengguna' => $user->id_pengguna,
                ]);

                foreach ($data['items'] as $item) {
                    $batch = $batches->get((int) $item['id_batch']);
                    $product = $products->get((int) $batch->id_obat);

                    if ($product === null) {
                        throw ValidationException::withMessages([
                            'items' => 'Obat pada batch yang dipilih tidak ditemukan.',
                        ]);
                    }

                    DetailObatKeluar::create([
                        'id_keluar' => $transaction->id_keluar,
                        'id_batch' => $batch->id_batch,
                        'jumlah' => $item['jumlah'],
                        'harga_jual' => $product->harga_jual,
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

            throw $exception;
        }
    }

    private function findExisting(string $transactionNumber): ?ObatKeluar
    {
        return ObatKeluar::query()
            ->where('no_transaksi', $transactionNumber)
            ->first();
    }

    private function returnExistingForOwner(ObatKeluar $transaction, Pengguna $user): ObatKeluar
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
