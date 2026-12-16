<?php

namespace App\Http\Requests\Obat;

use App\Models\Obat;
use App\Models\Pengguna;
use App\Services\PermissionService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateObatRequest extends FormRequest
{
    public function rules(): array
    {
        $obat = $this->route('obat');
        $ignoreId = $obat instanceof Obat ? $obat->id_obat : $obat;
        $user = $this->user();
        $canViewPurchasePrice = $user instanceof Pengguna
            && app(PermissionService::class)->canViewPurchasePrice($user);

        return [
            'kode_obat' => [
                'required',
                'string',
                'max:20',
                Rule::unique('obat', 'kode_obat')->ignore($ignoreId, 'id_obat'),
            ],
            'nama_obat' => ['required', 'string', 'max:100'],
            'jenis_obat' => ['nullable', 'string', 'max:50'],
            'satuan' => ['required', 'string', 'max:20'],
            'deskripsi' => ['nullable', 'string', 'max:255'],
            'harga_beli' => $canViewPurchasePrice
                ? ['required', 'numeric', 'decimal:0,2', 'between:0,9999999999.99']
                : ['prohibited'],
            'harga_jual' => ['required', 'numeric', 'decimal:0,2', 'between:0,9999999999.99'],
            'stok_minimum' => ['required', 'integer', 'min:0', 'max:2147483647'],
        ];
    }
}
