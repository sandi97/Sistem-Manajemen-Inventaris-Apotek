<?php

namespace App\Http\Resources;

use App\Models\Pengguna;
use App\Services\PermissionService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ObatResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $data = [
            'id_obat' => $this->id_obat,
            'kode_obat' => $this->kode_obat,
            'nama_obat' => $this->nama_obat,
            'jenis_obat' => $this->jenis_obat,
            'satuan' => $this->satuan,
            'deskripsi' => $this->deskripsi,
            'harga_jual' => $this->harga_jual,
            'stok_minimum' => $this->stok_minimum,
        ];

        $user = $request->user();
        if ($user instanceof Pengguna
            && app(PermissionService::class)->canViewPurchasePrice($user)) {
            $data['harga_beli'] = $this->harga_beli;
        }

        return $data;
    }
}
