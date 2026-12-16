<?php

namespace App\Http\Requests\Reports;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReportFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'dari' => ['nullable', 'date_format:Y-m-d'],
            'sampai' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:dari'],
            'q' => ['nullable', 'string', 'max:100'],
            'id_lokasi' => ['nullable', 'integer', 'exists:lokasi_penyimpanan,id_lokasi'],
            'kedaluwarsa' => ['nullable', Rule::in(['kedaluwarsa', 'mendekati', 'aman'])],
            'kondisi_stok' => ['nullable', Rule::in(['rendah', 'cukup'])],
            'id_pemasok' => ['nullable', 'integer', 'exists:pemasok,id_pemasok'],
            'id_pengguna' => ['nullable', 'integer', 'exists:pengguna,id_pengguna'],
            'status' => ['nullable', Rule::in(['diajukan', 'disetujui', 'ditolak'])],
            'objek' => ['nullable', 'string', 'max:50'],
            'tindakan' => ['nullable', 'string', 'max:30'],
        ];
    }
}
