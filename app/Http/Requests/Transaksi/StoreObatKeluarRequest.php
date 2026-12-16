<?php

namespace App\Http\Requests\Transaksi;

use Illuminate\Foundation\Http\FormRequest;

class StoreObatKeluarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'no_transaksi' => ['required', 'string', 'max:30', 'regex:/^OUT-[0-9]{8}-[A-F0-9]{16}$/'],
            'items' => ['required', 'array', 'min:1', 'max:50'],
            'items.*.id_obat' => ['required', 'integer', 'exists:obat,id_obat'],
            'items.*.id_batch' => ['required', 'integer', 'distinct', 'exists:batch_obat,id_batch'],
            'items.*.jumlah' => ['required', 'integer', 'min:1', 'max:2147483647'],
        ];
    }
}
