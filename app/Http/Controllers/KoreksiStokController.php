<?php

namespace App\Http\Controllers;

use App\Http\Requests\Transaksi\DecideKoreksiStokRequest;
use App\Http\Requests\Transaksi\StoreKoreksiStokRequest;
use App\Models\BatchObat;
use App\Models\KoreksiStok;
use App\Models\Pengguna;
use App\Services\CreateKoreksiStok;
use App\Services\DecideKoreksiStok;
use App\Services\KoreksiStokAccessService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KoreksiStokController extends Controller
{
    public function __construct(private KoreksiStokAccessService $access)
    {
    }

    public function index(Request $request): View
    {
        $user = $this->authenticatedUser($request);
        $this->authorize('viewAny', KoreksiStok::class);

        $query = KoreksiStok::query()
            ->with([
                'batchObat:id_batch,nomor_batch,id_obat,id_lokasi,jumlah_stok',
                'batchObat.obat:id_obat,kode_obat,nama_obat',
                'pengaju:id_pengguna,nama_pengguna',
                'penyetuju:id_pengguna,nama_pengguna',
            ])
            ->orderByRaw("CASE WHEN status = 'diajukan' THEN 0 ELSE 1 END")
            ->orderByDesc('tgl_pengajuan');

        if (! $this->access->canDecide($user)) {
            $query->where('diajukan_oleh', $user->id_pengguna);
        }

        return view('backend.v_koreksi_stok.index', [
            'judul' => 'Koreksi Stok',
            'koreksiStok' => $query->paginate(20),
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', KoreksiStok::class);

        return view('backend.v_koreksi_stok.create', [
            'judul' => 'Ajukan Koreksi Stok',
            'batchObat' => BatchObat::query()
                ->select([
                    'id_batch',
                    'nomor_batch',
                    'id_obat',
                    'id_lokasi',
                    'tanggal_kedaluwarsa',
                    'jumlah_stok',
                ])
                ->with([
                    'obat:id_obat,kode_obat,nama_obat',
                    'lokasiPenyimpanan:id_lokasi,kode_lokasi,nama_lokasi',
                ])
                ->orderBy('nomor_batch')
                ->get(),
        ]);
    }

    public function store(StoreKoreksiStokRequest $request, CreateKoreksiStok $action): RedirectResponse
    {
        $user = $this->authenticatedUser($request);
        $this->authorize('create', KoreksiStok::class);
        $koreksi = $action->execute($user, $request->validated());

        return redirect()->route('backend.koreksi-stok.show', $koreksi)
            ->with('success', 'Pengajuan koreksi stok berhasil dikirim.');
    }

    public function show(Request $request, KoreksiStok $koreksiStok): View
    {
        $this->authorize('view', $koreksiStok);
        $koreksiStok->load([
            'batchObat:id_batch,nomor_batch,id_obat,id_lokasi,jumlah_stok',
            'batchObat.obat:id_obat,kode_obat,nama_obat',
            'batchObat.lokasiPenyimpanan:id_lokasi,kode_lokasi,nama_lokasi',
            'pengaju:id_pengguna,nama_pengguna',
            'penyetuju:id_pengguna,nama_pengguna',
        ]);

        return view('backend.v_koreksi_stok.show', [
            'judul' => 'Detail Koreksi Stok',
            'koreksi' => $koreksiStok,
        ]);
    }

    public function decide(
        DecideKoreksiStokRequest $request,
        KoreksiStok $koreksiStok,
        DecideKoreksiStok $action
    ): RedirectResponse {
        $user = $this->authenticatedUser($request);
        $this->authorize('decide', $koreksiStok);
        $koreksi = $action->execute($user, $koreksiStok, $request->validated('status'));

        return redirect()->route('backend.koreksi-stok.show', $koreksi)
            ->with(
                'success',
                $koreksi->status === 'disetujui'
                    ? 'Koreksi disetujui dan stok diperbarui oleh trigger.'
                    : 'Koreksi ditolak; stok tidak berubah.'
            );
    }

    private function authenticatedUser(Request $request): Pengguna
    {
        $user = $request->user();
        abort_unless($user instanceof Pengguna, 403);

        return $user;
    }
}
