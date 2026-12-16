<?php

namespace App\Http\Controllers;

use App\Http\Requests\Reports\ReportFilterRequest;
use App\Models\KoreksiStok;
use App\Models\LogAktivitas;
use App\Models\ObatKeluar;
use App\Models\ObatMasuk;
use App\Models\Pemasok;
use App\Models\Pengguna;
use App\Services\ReportAccessService;
use App\Services\StockReportService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public function __construct(
        private ReportAccessService $access,
        private StockReportService $stockReports
    ) {
    }

    public function persediaan(ReportFilterRequest $request): View
    {
        $user = $this->authenticatedUser($request);
        $this->authorizeReport($user, 'persediaan');
        $filters = $request->validated();

        return view('backend.v_laporan.persediaan', [
            'judul' => 'Laporan Persediaan',
            'filters' => $filters,
            ...$this->stockReports->report($filters),
        ]);
    }

    public function penerimaan(ReportFilterRequest $request): View
    {
        $user = $this->authenticatedUser($request);
        $this->authorizeReport($user, 'penerimaan');
        $filters = $request->validated();
        $includePurchasePrice = $this->access->canViewPurchasePrice($user);

        $query = ObatMasuk::query()
            ->select(['id_masuk', 'no_transaksi', 'tanggal', 'id_pemasok', 'id_pengguna'])
            ->with([
                'pemasok:id_pemasok,nama_pemasok',
                'pengguna:id_pengguna,nama_pengguna',
            ])
            ->withCount('detailObatMasuk')
            ->withSum('detailObatMasuk as total_jumlah', 'jumlah');

        if ($includePurchasePrice) {
            $query->addSelect([
                'total_nilai' => DB::table('detail_obat_masuk')
                    ->selectRaw('COALESCE(SUM(detail_obat_masuk.jumlah * detail_obat_masuk.harga_beli), 0)')
                    ->whereColumn('detail_obat_masuk.id_masuk', 'obat_masuk.id_masuk'),
            ]);
        }

        $this->applyDateRange($query, 'tanggal', $filters);

        if (! empty($filters['q'])) {
            $query->where('no_transaksi', 'like', '%'.$filters['q'].'%');
        }

        if (! empty($filters['id_pemasok'])) {
            $query->where('id_pemasok', $filters['id_pemasok']);
        }

        if (! $this->access->canViewAllIncoming($user)) {
            $query->where('id_pengguna', $user->id_pengguna);
        }

        return view('backend.v_laporan.penerimaan', [
            'judul' => 'Laporan Penerimaan',
            'filters' => $filters,
            'includePurchasePrice' => $includePurchasePrice,
            'pemasok' => Pemasok::query()
                ->select(['id_pemasok', 'nama_pemasok'])
                ->orderBy('nama_pemasok')
                ->get(),
            'transactions' => $query
                ->orderByDesc('tanggal')
                ->orderByDesc('id_masuk')
                ->paginate(20)
                ->withQueryString(),
        ]);
    }

    public function penjualan(ReportFilterRequest $request): View
    {
        $user = $this->authenticatedUser($request);
        $this->authorizeReport($user, 'penjualan');
        $filters = $request->validated();

        $query = ObatKeluar::query()
            ->select([
                'id_keluar',
                'no_transaksi',
                'tanggal',
                'tujuan_pengeluaran',
                'id_pengguna',
            ])
            ->with('pengguna:id_pengguna,nama_pengguna')
            ->withCount('detailObatKeluar')
            ->withSum('detailObatKeluar as total_jumlah', 'jumlah')
            ->addSelect([
                'total_nilai' => DB::table('detail_obat_keluar')
                    ->selectRaw('COALESCE(SUM(detail_obat_keluar.jumlah * detail_obat_keluar.harga_jual), 0)')
                    ->whereColumn('detail_obat_keluar.id_keluar', 'obat_keluar.id_keluar'),
            ])
            ->where('tujuan_pengeluaran', 'penjualan');

        $this->applyDateRange($query, 'tanggal', $filters);

        if (! empty($filters['q'])) {
            $query->where('no_transaksi', 'like', '%'.$filters['q'].'%');
        }

        if (! $this->access->canViewAllOutgoing($user)) {
            $query->where('id_pengguna', $user->id_pengguna);
        }

        return view('backend.v_laporan.penjualan', [
            'judul' => 'Laporan Penjualan',
            'filters' => $filters,
            'transactions' => $query
                ->orderByDesc('tanggal')
                ->orderByDesc('id_keluar')
                ->paginate(20)
                ->withQueryString(),
        ]);
    }

    public function koreksi(ReportFilterRequest $request): View
    {
        $user = $this->authenticatedUser($request);
        $this->authorizeReport($user, 'koreksi');
        $filters = $request->validated();

        $query = KoreksiStok::query()
            ->with([
                'batchObat:id_batch,nomor_batch,id_obat,jumlah_stok',
                'batchObat.obat:id_obat,kode_obat,nama_obat',
                'pengaju:id_pengguna,nama_pengguna',
                'penyetuju:id_pengguna,nama_pengguna',
            ]);

        $this->applyDateRange($query, 'tgl_pengajuan', $filters);

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['q'])) {
            $query->whereHas('batchObat', function ($batchQuery) use ($filters): void {
                $batchQuery->where('nomor_batch', 'like', '%'.$filters['q'].'%')
                    ->orWhereHas('obat', function ($medicineQuery) use ($filters): void {
                        $medicineQuery->where('kode_obat', 'like', '%'.$filters['q'].'%')
                            ->orWhere('nama_obat', 'like', '%'.$filters['q'].'%');
                    });
            });
        }

        if (! $this->access->canViewAllCorrections($user)) {
            $query->where('diajukan_oleh', $user->id_pengguna);
        }

        return view('backend.v_laporan.koreksi', [
            'judul' => 'Laporan Koreksi Stok',
            'filters' => $filters,
            'transactions' => $query
                ->orderByDesc('tgl_pengajuan')
                ->orderByDesc('id_koreksi')
                ->paginate(20)
                ->withQueryString(),
        ]);
    }

    public function audit(ReportFilterRequest $request): View
    {
        $user = $this->authenticatedUser($request);
        $this->authorizeReport($user, 'audit');
        $filters = $request->validated();

        $query = LogAktivitas::query()
            ->select(['id_log', 'id_pengguna', 'waktu', 'tindakan', 'objek', 'hasil'])
            ->with('pengguna:id_pengguna,nama_pengguna');

        $this->applyDateRange($query, 'waktu', $filters);

        foreach (['objek', 'tindakan', 'id_pengguna'] as $filter) {
            if (! empty($filters[$filter])) {
                $query->where($filter, $filters[$filter]);
            }
        }

        if (! empty($filters['q'])) {
            $query->where(function (Builder $logQuery) use ($filters): void {
                $logQuery->where('objek', 'like', '%'.$filters['q'].'%')
                    ->orWhere('tindakan', 'like', '%'.$filters['q'].'%');
            });
        }

        return view('backend.v_laporan.audit', [
            'judul' => 'Audit Aktivitas',
            'filters' => $filters,
            'transactions' => $query
                ->orderByDesc('waktu')
                ->orderByDesc('id_log')
                ->paginate(25)
                ->withQueryString(),
        ]);
    }

    private function authenticatedUser(Request $request): Pengguna
    {
        $user = $request->user();
        abort_unless($user instanceof Pengguna, 403);

        return $user;
    }

    private function authorizeReport(Pengguna $user, string $report): void
    {
        abort_unless($this->access->allows($user, $report), 403);
    }

    private function applyDateRange(Builder $query, string $column, array $filters): void
    {
        if (! empty($filters['dari'])) {
            $query->where($column, '>=', $filters['dari'].' 00:00:00');
        }

        if (! empty($filters['sampai'])) {
            $exclusiveEnd = Carbon::createFromFormat('Y-m-d', $filters['sampai'])
                ->addDay()
                ->startOfDay()
                ->format('Y-m-d H:i:s');
            $query->where($column, '<', $exclusiveEnd);
        }
    }
}
