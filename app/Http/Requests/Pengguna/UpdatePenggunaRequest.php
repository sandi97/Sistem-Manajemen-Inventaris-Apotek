<?php

namespace App\Http\Requests\Pengguna;

use App\Models\Pengguna;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdatePenggunaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $pengguna = $this->route('pengguna');
        $ignoreId = $pengguna instanceof Pengguna ? $pengguna->id_pengguna : $pengguna;

        return [
            'nama_pengguna' => ['required', 'string', 'max:100'],
            'username' => [
                'required',
                'string',
                'max:50',
                Rule::unique('pengguna', 'username')->ignore($ignoreId, 'id_pengguna'),
            ],
            'id_peran' => ['required', 'integer', 'exists:peran,id_peran'],
            'status_akun' => ['required', 'in:aktif,nonaktif'],
            'password' => [
                'nullable',
                'confirmed',
                Password::min(12)->letters()->mixedCase()->numbers()->symbols(),
            ],
        ];
    }
}
