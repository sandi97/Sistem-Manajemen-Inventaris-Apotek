<?php

namespace App\Http\Requests\Transaksi;

use Illuminate\Foundation\Http\FormRequest;

class StoreKoreksiStokRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_batch' => ['required', 'integer', 'exists:batch_obat,id_batch'],
            'jumlah_baru' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'alasan' => ['required', 'string', 'max:255'],
        ];
    }
}
