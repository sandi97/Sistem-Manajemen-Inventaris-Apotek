<?php

namespace App\Http\Requests\Lokasi;

use App\Models\LokasiPenyimpanan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLokasiRequest extends FormRequest
{
    public function rules(): array
    {
        $lokasi = $this->route('lokasi');
        $ignoreId = $lokasi instanceof LokasiPenyimpanan ? $lokasi->id_lokasi : $lokasi;

        return [
            'kode_lokasi' => [
                'required',
                'string',
                'max:20',
                Rule::unique('lokasi_penyimpanan', 'kode_lokasi')->ignore($ignoreId, 'id_lokasi'),
            ],
            'nama_lokasi' => ['required', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string', 'max:150'],
        ];
    }
}
