<?php

namespace App\Http\Controllers;

use App\Models\BatchObat;
use App\Models\LokasiPenyimpanan;
use App\Models\Obat;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BatchObatController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'id_obat' => ['nullable', 'integer', 'exists:obat,id_obat'],
            'id_lokasi' => ['nullable', 'integer', 'exists:lokasi_penyimpanan,id_lokasi'],
        ]);

        $query = BatchObat::query()
            ->with([
                'obat:id_obat,kode_obat,nama_obat',
                'lokasiPenyimpanan:id_lokasi,kode_lokasi,nama_lokasi',
            ])
            ->orderBy('tanggal_kedaluwarsa')
            ->orderBy('nomor_batch');

        if (! empty($filters['id_obat'])) {
            $query->where('id_obat', $filters['id_obat']);
        }

        if (! empty($filters['id_lokasi'])) {
            $query->where('id_lokasi', $filters['id_lokasi']);
        }

        return view('backend.v_batch_obat.index', [
            'judul' => 'Persediaan per Batch',
            'batch' => $query->paginate(20)->withQueryString(),
            'obat' => Obat::query()->select(['id_obat', 'kode_obat', 'nama_obat'])->orderBy('nama_obat')->get(),
            'lokasi' => LokasiPenyimpanan::query()
                ->select(['id_lokasi', 'kode_lokasi', 'nama_lokasi'])
                ->orderBy('nama_lokasi')
                ->get(),
            'filters' => $filters,
        ]);
    }
}
