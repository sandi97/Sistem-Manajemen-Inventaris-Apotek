<?php

namespace App\Services;

use App\Models\BatchObat;
use App\Models\LokasiPenyimpanan;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class StockReportService
{
    public function dashboard(): array
    {
        return [
            ...$this->overview(),
            'produkStokRendah' => $this->productStockQuery()
                ->whereRaw('COALESCE(stock_by_product.total_stok, 0) <= obat.stok_minimum')
                ->orderBy('obat.nama_obat')
                ->limit(10)
                ->get(),
            'batchAktif' => $this->batchQuery([])
                ->where('jumlah_stok', '>', 0)
                ->orderBy('tanggal_kedaluwarsa')
                ->orderBy('id_batch')
                ->paginate(10, ['*'], 'batch_page')
                ->withQueryString(),
        ];
    }

    public function report(array $filters): array
    {
        $produkQuery = $this->productStockQuery();

        if (! empty($filters['q'])) {
            $produkQuery->where(function (Builder $query) use ($filters): void {
                $query->where('obat.kode_obat', 'like', '%'.$filters['q'].'%')
                    ->orWhere('obat.nama_obat', 'like', '%'.$filters['q'].'%');
            });
        }

        if (($filters['kondisi_stok'] ?? null) === 'rendah') {
            $produkQuery->whereRaw('COALESCE(stock_by_product.total_stok, 0) <= obat.stok_minimum');
        } elseif (($filters['kondisi_stok'] ?? null) === 'cukup') {
            $produkQuery->whereRaw('COALESCE(stock_by_product.total_stok, 0) > obat.stok_minimum');
        }

        $produk = $produkQuery
            ->orderBy('obat.nama_obat')
            ->paginate(15, ['*'], 'produk_page')
            ->withQueryString();

        $batch = $this->batchQuery($filters)
            ->orderBy('tanggal_kedaluwarsa')
            ->orderBy('id_batch')
            ->paginate(20, ['*'], 'batch_page')
            ->withQueryString();

        return [
            ...$this->overview(),
            'produk' => $produk,
            'batch' => $batch,
            'lokasi' => LokasiPenyimpanan::query()
                ->select(['id_lokasi', 'kode_lokasi', 'nama_lokasi'])
                ->orderBy('nama_lokasi')
                ->get(),
        ];
    }

    private function overview(): array
    {
        $cutoff = now()->addDays(90)->toDateString();

        return [
            'totalStok' => (int) DB::table('batch_obat')->sum('jumlah_stok'),
            'totalBatch' => BatchObat::query()->count(),
            'jumlahStokRendah' => (clone $this->productStockQuery())
                ->whereRaw('COALESCE(stock_by_product.total_stok, 0) <= obat.stok_minimum')
                ->count(),
            'batchKedaluwarsa' => BatchObat::query()
                ->where('jumlah_stok', '>', 0)
                ->where('tanggal_kedaluwarsa', '<', now()->toDateString())
                ->count(),
            'batchMendekatiKedaluwarsa' => BatchObat::query()
                ->where('jumlah_stok', '>', 0)
                ->whereBetween('tanggal_kedaluwarsa', [now()->toDateString(), $cutoff])
                ->count(),
        ];
    }

    private function productStockQuery(): Builder
    {
        $stockByProduct = DB::table('batch_obat')
            ->select('id_obat')
            ->selectRaw('SUM(jumlah_stok) AS total_stok')
            ->selectRaw('COUNT(*) AS jumlah_batch')
            ->groupBy('id_obat');

        return DB::table('obat')
            ->leftJoinSub($stockByProduct, 'stock_by_product', function ($join): void {
                $join->on('obat.id_obat', '=', 'stock_by_product.id_obat');
            })
            ->select([
                'obat.id_obat',
                'obat.kode_obat',
                'obat.nama_obat',
                'obat.stok_minimum',
            ])
            ->selectRaw('COALESCE(stock_by_product.total_stok, 0) AS total_stok')
            ->selectRaw('COALESCE(stock_by_product.jumlah_batch, 0) AS jumlah_batch');
    }

    private function batchQuery(array $filters): \Illuminate\Database\Eloquent\Builder
    {
        $query = BatchObat::query()
            ->with([
                'obat:id_obat,kode_obat,nama_obat,stok_minimum',
                'lokasiPenyimpanan:id_lokasi,kode_lokasi,nama_lokasi',
            ]);

        if (! empty($filters['q'])) {
            $query->whereHas('obat', function ($medicineQuery) use ($filters): void {
                $medicineQuery->where('kode_obat', 'like', '%'.$filters['q'].'%')
                    ->orWhere('nama_obat', 'like', '%'.$filters['q'].'%');
            });
        }

        if (! empty($filters['id_lokasi'])) {
            $query->where('id_lokasi', $filters['id_lokasi']);
        }

        $today = now()->toDateString();
        $cutoff = now()->addDays(90)->toDateString();

        if (($filters['kedaluwarsa'] ?? null) === 'kedaluwarsa') {
            $query->where('tanggal_kedaluwarsa', '<', $today);
        } elseif (($filters['kedaluwarsa'] ?? null) === 'mendekati') {
            $query->whereBetween('tanggal_kedaluwarsa', [$today, $cutoff]);
        } elseif (($filters['kedaluwarsa'] ?? null) === 'aman') {
            $query->where('tanggal_kedaluwarsa', '>', $cutoff);
        }

        return $query;
    }
}
