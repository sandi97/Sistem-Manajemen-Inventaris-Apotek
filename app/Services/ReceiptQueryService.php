<?php

namespace App\Services;

use App\Models\ObatKeluar;
use App\Models\ObatMasuk;
use Illuminate\Support\Collection;

class ReceiptQueryService
{
    public function outgoing(int $transactionId): array
    {
        $transaction = ObatKeluar::query()
            ->select(['id_keluar', 'no_transaksi', 'tanggal', 'tujuan_pengeluaran', 'id_pengguna'])
            ->with([
                'pengguna:id_pengguna,nama_pengguna',
                'detailObatKeluar' => fn ($query) => $query
                    ->select(['id_detail_keluar', 'id_keluar', 'id_batch', 'jumlah', 'harga_jual'])
                    ->with([
                        'batchObat:id_batch,nomor_batch,id_obat',
                        'batchObat.obat:id_obat,kode_obat,nama_obat,satuan',
                    ]),
            ])
            ->findOrFail($transactionId);

        $items = $transaction->detailObatKeluar->map(fn ($detail) => [
            'nama_obat' => $detail->batchObat->obat->nama_obat,
            'kode_obat' => $detail->batchObat->obat->kode_obat,
            'satuan' => $detail->batchObat->obat->satuan,
            'nomor_batch' => $detail->batchObat->nomor_batch,
            'jumlah' => $detail->jumlah,
            'harga_jual' => (float) $detail->harga_jual,
            'subtotal' => round($detail->jumlah * (float) $detail->harga_jual, 2),
        ]);

        return [
            'transaction' => $transaction,
            'items' => $items,
            'total' => round($items->sum('subtotal'), 2),
        ];
    }

    public function incoming(int $transactionId, bool $includePurchasePrice): array
    {
        $detailColumns = ['id_detail_masuk', 'id_masuk', 'id_batch', 'jumlah'];
        if ($includePurchasePrice) {
            $detailColumns[] = 'harga_beli';
        }

        $transaction = ObatMasuk::query()
            ->select(['id_masuk', 'no_transaksi', 'tanggal', 'id_pemasok', 'id_pengguna'])
            ->with([
                'pemasok:id_pemasok,nama_pemasok',
                'pengguna:id_pengguna,nama_pengguna',
                'detailObatMasuk' => fn ($query) => $query
                    ->select($detailColumns)
                    ->with([
                        'batchObat:id_batch,nomor_batch,id_obat,id_lokasi',
                        'batchObat.obat:id_obat,kode_obat,nama_obat,satuan',
                        'batchObat.lokasiPenyimpanan:id_lokasi,kode_lokasi,nama_lokasi',
                    ]),
            ])
            ->findOrFail($transactionId);

        $items = $transaction->detailObatMasuk->map(function ($detail) use ($includePurchasePrice): array {
            $item = [
                'nama_obat' => $detail->batchObat->obat->nama_obat,
                'kode_obat' => $detail->batchObat->obat->kode_obat,
                'satuan' => $detail->batchObat->obat->satuan,
                'nomor_batch' => $detail->batchObat->nomor_batch,
                'nama_lokasi' => $detail->batchObat->lokasiPenyimpanan->nama_lokasi,
                'jumlah' => $detail->jumlah,
            ];

            if ($includePurchasePrice) {
                $item['harga_beli'] = (float) $detail->harga_beli;
                $item['subtotal'] = round($detail->jumlah * (float) $detail->harga_beli, 2);
            }

            return $item;
        });

        return [
            'transaction' => $transaction,
            'items' => $items,
            'total' => $includePurchasePrice
                ? round($items->sum('subtotal'), 2)
                : null,
        ];
    }
}
