<?php

namespace App\Http\Requests\Transaksi;

use Illuminate\Foundation\Http\FormRequest;

class StoreObatMasukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'no_transaksi' => ['required', 'string', 'max:30', 'regex:/^IN-[0-9]{8}-[A-F0-9]{16}$/'],
            'id_pemasok' => ['required', 'integer', 'exists:pemasok,id_pemasok'],
            'items' => ['required', 'array', 'min:1', 'max:50'],
            'items.*.id_obat' => ['required', 'integer', 'exists:obat,id_obat'],
            'items.*.nomor_batch' => ['required', 'string', 'max:50'],
            'items.*.tanggal_kedaluwarsa' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'items.*.id_lokasi' => ['required', 'integer', 'exists:lokasi_penyimpanan,id_lokasi'],
            'items.*.jumlah' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'items.*.harga_beli' => ['required', 'numeric', 'decimal:0,2', 'between:0,9999999999.99'],
        ];
    }
}
