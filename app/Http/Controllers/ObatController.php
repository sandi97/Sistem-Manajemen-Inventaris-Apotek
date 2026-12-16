<?php

namespace App\Http\Controllers;

use App\Http\Requests\Obat\StoreObatRequest;
use App\Http\Requests\Obat\UpdateObatRequest;
use App\Http\Resources\ObatResource;
use App\Models\Obat;
use App\Models\Pengguna;
use App\Services\PermissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ObatController extends Controller
{
    public function __construct(private PermissionService $permissions)
    {
    }

    public function index(Request $request): View
    {
        $showPurchasePrice = $this->canViewPurchasePrice($request);
        $columns = [
            'id_obat',
            'kode_obat',
            'nama_obat',
            'jenis_obat',
            'satuan',
            'deskripsi',
            'harga_jual',
            'stok_minimum',
        ];

        if ($showPurchasePrice) {
            $columns[] = 'harga_beli';
        }

        $obat = Obat::query()
            ->select($columns)
            ->orderBy('nama_obat')
            ->paginate(20);

        $obat->getCollection()->transform(
            fn (Obat $item) => (new ObatResource($item))->toArray($request)
        );

        return view('backend.v_obat.index', [
            'judul' => 'Data Obat',
            'obat' => $obat,
            'showPurchasePrice' => $showPurchasePrice,
        ]);
    }

    public function create(Request $request): View
    {
        return view('backend.v_obat.create', [
            'judul' => 'Tambah Obat',
            'showPurchasePrice' => $this->canViewPurchasePrice($request),
        ]);
    }

    public function store(StoreObatRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['harga_beli'] = $validated['harga_beli'] ?? 0;

        Obat::create($validated);

        return redirect()->route('backend.obat.index')
            ->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function edit(Request $request, Obat $obat): View
    {
        return view('backend.v_obat.edit', [
            'judul' => 'Ubah Obat',
            'obat' => $obat,
            'showPurchasePrice' => $this->canViewPurchasePrice($request),
        ]);
    }

    public function update(UpdateObatRequest $request, Obat $obat): RedirectResponse
    {
        $obat->fill($request->validated());
        $obat->save();

        return redirect()->route('backend.obat.index')
            ->with('success', 'Data obat berhasil diperbarui.');
    }

    private function canViewPurchasePrice(Request $request): bool
    {
        $user = $request->user();

        return $user instanceof Pengguna && $this->permissions->canViewPurchasePrice($user);
    }
}
