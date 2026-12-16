<?php

namespace App\Http\Controllers;

use App\Http\Requests\Transaksi\StoreObatMasukRequest;
use App\Models\LokasiPenyimpanan;
use App\Models\Obat;
use App\Models\ObatMasuk;
use App\Models\Pemasok;
use App\Models\Pengguna;
use App\Services\CreateObatMasuk;
use App\Services\PermissionService;
use App\Services\ReceiptQueryService;
use App\Services\TransactionAccessService;
use App\Services\TransactionNumberGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ObatMasukController extends Controller
{
    public function __construct(
        private PermissionService $permissions,
        private TransactionAccessService $transactionAccess,
        private TransactionNumberGenerator $numbers,
        private ReceiptQueryService $receipts
    ) {
    }

    public function index(Request $request): View
    {
        $user = $this->authenticatedUser($request);
        $this->authorize('viewAny', ObatMasuk::class);

        $query = ObatMasuk::query()
            ->with(['pemasok:id_pemasok,nama_pemasok', 'pengguna:id_pengguna,nama_pengguna'])
            ->withCount('detailObatMasuk')
            ->orderByDesc('tanggal');

        if (! $this->transactionAccess->canViewAllIncoming($user)) {
            $query->where('id_pengguna', $user->id_pengguna);
        }

        return view('backend.v_transaksi.obat_masuk.index', [
            'judul' => 'Transaksi Penerimaan',
            'transactions' => $query->paginate(20),
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', ObatMasuk::class);

        return view('backend.v_transaksi.obat_masuk.create', [
            'judul' => 'Catat Penerimaan Obat',
            'noTransaksi' => $this->numbers->incoming(),
            'pemasok' => Pemasok::query()->orderBy('nama_pemasok')->get(),
            'obat' => Obat::query()
                ->select(['id_obat', 'kode_obat', 'nama_obat'])
                ->orderBy('nama_obat')
                ->get(),
            'lokasi' => LokasiPenyimpanan::query()
                ->select(['id_lokasi', 'kode_lokasi', 'nama_lokasi'])
                ->orderBy('nama_lokasi')
                ->get(),
        ]);
    }

    public function store(StoreObatMasukRequest $request, CreateObatMasuk $action): RedirectResponse
    {
        $user = $this->authenticatedUser($request);
        $this->authorize('create', ObatMasuk::class);
        $transaction = $action->execute($user, $request->validated());

        return redirect()->route('backend.obat-masuk.show', $transaction)
            ->with(
                $transaction->wasRecentlyCreated ? 'success' : 'info',
                $transaction->wasRecentlyCreated
                    ? 'Penerimaan obat berhasil dicatat.'
                    : 'Nomor transaksi tersebut sudah tercatat; data lama ditampilkan kembali.'
            );
    }

    public function show(Request $request, ObatMasuk $obatMasuk): View
    {
        $user = $this->authenticatedUser($request);
        $this->authorize('view', $obatMasuk);

        $includePurchasePrice = $this->permissions->allows($user, 'detail_obat_masuk', 'SELECT')
            || $this->permissions->canViewPurchasePrice($user);

        return view('backend.v_transaksi.obat_masuk.show', [
            'judul' => 'Detail Penerimaan',
            ...$this->receipts->incoming($obatMasuk->id_masuk, $includePurchasePrice),
            'includePurchasePrice' => $includePurchasePrice,
        ]);
    }

    private function authenticatedUser(Request $request): Pengguna
    {
        $user = $request->user();
        abort_unless($user instanceof Pengguna, 403);

        return $user;
    }
}
