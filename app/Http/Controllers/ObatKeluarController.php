<?php

namespace App\Http\Controllers;

use App\Http\Requests\Transaksi\StoreObatKeluarRequest;
use App\Models\Obat;
use App\Models\ObatKeluar;
use App\Models\Pengguna;
use App\Services\CreateObatKeluar;
use App\Services\ReceiptQueryService;
use App\Services\TransactionAccessService;
use App\Services\TransactionNumberGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ObatKeluarController extends Controller
{
    public function __construct(
        private TransactionAccessService $transactionAccess,
        private TransactionNumberGenerator $numbers,
        private ReceiptQueryService $receipts
    ) {
    }

    public function index(Request $request): View
    {
        $user = $this->authenticatedUser($request);
        $this->authorize('viewAny', ObatKeluar::class);

        $query = ObatKeluar::query()
            ->with('pengguna:id_pengguna,nama_pengguna')
            ->withCount('detailObatKeluar')
            ->where('tujuan_pengeluaran', 'penjualan')
            ->orderByDesc('tanggal');

        if (! $this->transactionAccess->canViewAllOutgoing($user)) {
            $query->where('id_pengguna', $user->id_pengguna);
        }

        return view('backend.v_transaksi.obat_keluar.index', [
            'judul' => 'Transaksi Penjualan',
            'transactions' => $query->paginate(20),
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('createSale', ObatKeluar::class);

        $obat = Obat::query()
            ->select(['id_obat', 'kode_obat', 'nama_obat', 'satuan', 'harga_jual'])
            ->whereHas('batchObat', function ($query) {
                $query->where('jumlah_stok', '>', 0)
                    ->whereDate('tanggal_kedaluwarsa', '>=', now()->toDateString());
            })
            ->with(['batchObat' => function ($query) {
                $query->select([
                    'id_batch',
                    'nomor_batch',
                    'id_obat',
                    'tanggal_kedaluwarsa',
                    'jumlah_stok',
                ])
                    ->where('jumlah_stok', '>', 0)
                    ->whereDate('tanggal_kedaluwarsa', '>=', now()->toDateString())
                    ->orderBy('tanggal_kedaluwarsa');
            }])
            ->orderBy('nama_obat')
            ->get();

        return view('backend.v_transaksi.obat_keluar.create', [
            'judul' => 'POS Kasir',
            'noTransaksi' => $this->numbers->outgoing(),
            'obat' => $obat,
        ]);
    }

    public function store(StoreObatKeluarRequest $request, CreateObatKeluar $action): RedirectResponse
    {
        $user = $this->authenticatedUser($request);
        $this->authorize('createSale', ObatKeluar::class);
        $transaction = $action->execute($user, $request->validated());

        return redirect()->route('backend.obat-keluar.receipt', $transaction)
            ->with(
                $transaction->wasRecentlyCreated ? 'success' : 'info',
                $transaction->wasRecentlyCreated
                    ? 'Penjualan berhasil disimpan.'
                    : 'Nomor transaksi tersebut sudah tercatat; struk sebelumnya ditampilkan kembali.'
            );
    }

    public function receipt(Request $request, ObatKeluar $obatKeluar): View
    {
        $this->authorize('view', $obatKeluar);

        return view('backend.v_transaksi.obat_keluar.receipt', [
            'judul' => 'Struk Penjualan',
            ...$this->receipts->outgoing($obatKeluar->id_keluar),
        ]);
    }

    private function authenticatedUser(Request $request): Pengguna
    {
        $user = $request->user();
        abort_unless($user instanceof Pengguna, 403);

        return $user;
    }
}
