<?php

namespace App\Http\Requests\Lokasi;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLokasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kode_lokasi' => ['required', 'string', 'max:20', Rule::unique('lokasi_penyimpanan', 'kode_lokasi')],
            'nama_lokasi' => ['required', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string', 'max:150'],
        ];
    }
}
