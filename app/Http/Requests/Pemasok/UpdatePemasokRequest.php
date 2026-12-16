<?php

namespace App\Http\Requests\Pemasok;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePemasokRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'nama_pemasok' => ['required', 'string', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:100'],
        ];
    }
}
