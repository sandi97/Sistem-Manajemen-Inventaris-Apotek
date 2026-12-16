<?php

namespace App\Http\Controllers;

use App\Models\User; // 1. Tambahkan pemanggilan Model User

class BerandaController extends Controller
{
    public function berandaBackend()
    {
        // 2. Ambil semua data user dari database
        $user = User::orderBy('id', 'desc')->get();

        // 3. Kirim data ke view dengan key 'index'
        return view('backend.v_beranda.index', [
            'judul' => 'Halaman Beranda',
            'index' => $user,
        ]);
    }
}
