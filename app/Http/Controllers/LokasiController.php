<?php

namespace App\Http\Controllers;

use App\Http\Requests\Lokasi\StoreLokasiRequest;
use App\Http\Requests\Lokasi\UpdateLokasiRequest;
use App\Models\LokasiPenyimpanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LokasiController extends Controller
{
    public function index(): View
    {
        return view('backend.v_lokasi.index', [
            'judul' => 'Lokasi Penyimpanan',
            'lokasi' => LokasiPenyimpanan::query()
                ->withCount('batchObat')
                ->orderBy('nama_lokasi')
                ->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('backend.v_lokasi.create', [
            'judul' => 'Tambah Lokasi',
        ]);
    }

    public function store(StoreLokasiRequest $request): RedirectResponse
    {
        LokasiPenyimpanan::create($request->validated());

        return redirect()->route('backend.lokasi.index')
            ->with('success', 'Lokasi penyimpanan berhasil ditambahkan.');
    }

    public function edit(LokasiPenyimpanan $lokasi): View
    {
        return view('backend.v_lokasi.edit', [
            'judul' => 'Ubah Lokasi',
            'lokasi' => $lokasi,
        ]);
    }

    public function update(UpdateLokasiRequest $request, LokasiPenyimpanan $lokasi): RedirectResponse
    {
        $lokasi->update($request->validated());

        return redirect()->route('backend.lokasi.index')
            ->with('success', 'Lokasi penyimpanan berhasil diperbarui.');
    }
}
