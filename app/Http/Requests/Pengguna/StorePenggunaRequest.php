<?php

namespace App\Http\Requests\Pengguna;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class StorePenggunaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_pengguna' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'unique:pengguna,username'],
            'id_peran' => ['required', 'integer', 'exists:peran,id_peran'],
            'status_akun' => ['required', 'in:aktif,nonaktif'],
            'password' => [
                'required',
                'confirmed',
                Password::min(12)->letters()->mixedCase()->numbers()->symbols(),
            ],
        ];
    }
}
