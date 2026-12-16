<?php

namespace App\Http\Controllers;

use App\Http\Requests\Pemasok\StorePemasokRequest;
use App\Http\Requests\Pemasok\UpdatePemasokRequest;
use App\Models\Pemasok;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PemasokController extends Controller
{
    public function index(): View
    {
        return view('backend.v_pemasok.index', [
            'judul' => 'Data Pemasok',
            'pemasok' => Pemasok::query()
                ->withCount('obatMasuk')
                ->orderBy('nama_pemasok')
                ->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('backend.v_pemasok.create', [
            'judul' => 'Tambah Pemasok',
        ]);
    }

    public function store(StorePemasokRequest $request): RedirectResponse
    {
        Pemasok::create($request->validated());

        return redirect()->route('backend.pemasok.index')
            ->with('success', 'Data pemasok berhasil ditambahkan.');
    }

    public function edit(Pemasok $pemasok): View
    {
        return view('backend.v_pemasok.edit', [
            'judul' => 'Ubah Pemasok',
            'pemasok' => $pemasok,
        ]);
    }

    public function update(UpdatePemasokRequest $request, Pemasok $pemasok): RedirectResponse
    {
        $pemasok->update($request->validated());

        return redirect()->route('backend.pemasok.index')
            ->with('success', 'Data pemasok berhasil diperbarui.');
    }
}
