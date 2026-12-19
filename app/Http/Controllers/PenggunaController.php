<?php

namespace App\Http\Controllers;

use App\Helpers\ImageHelper;
use App\Http\Requests\Pengguna\StorePenggunaRequest;
use App\Http\Requests\Pengguna\UpdatePenggunaRequest;
use App\Models\Pengguna;
use App\Models\Peran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(): View
    {
        return view('backend.v_pengguna.index', [
            'judul' => 'Manajemen Pengguna',
            'pengguna' => Pengguna::with('peran')->orderBy('id_pengguna')->get(),
        ]);
    }

    public function create(): View
    {
        return view('backend.v_pengguna.create', [
            'judul' => 'Tambah Pengguna',
            'peran' => Peran::orderBy('id_peran')->get(),
        ]);
    }

    public function store(StorePenggunaRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $foto = null;
        if ($request->hasFile('foto')) {
            $foto = $this->uploadFoto($request->file('foto'));
        }

        Pengguna::create([
            'nama_pengguna' => $validated['nama_pengguna'],
            'username' => $validated['username'],
            'email' => $validated['email'] ?? null,
            'no_hp' => $validated['no_hp'] ?? null,
            'foto' => $foto,
            'id_peran' => $validated['id_peran'],
            'status_akun' => $validated['status_akun'],
            'password_hash' => Hash::make($validated['password']),
            'salt' => null,
            'created_at' => now(),
        ]);

        return redirect()->route('backend.pengguna.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(Pengguna $pengguna): View
    {
        return view('backend.v_pengguna.edit', [
            'judul' => 'Ubah Pengguna',
            'pengguna' => $pengguna->load('peran'),
            'peran' => Peran::orderBy('id_peran')->get(),
        ]);
    }

    public function update(UpdatePenggunaRequest $request, Pengguna $pengguna): RedirectResponse
    {
        $validated = $request->validated();
        $currentUser = Auth::user();
        $targetRole = Peran::findOrFail($validated['id_peran']);

        if ($currentUser->is($pengguna)
            && ($validated['status_akun'] !== 'aktif' || (int) $validated['id_peran'] !== (int) $pengguna->id_peran)) {
            return back()->withErrors([
                'status_akun' => 'Anda tidak dapat menonaktifkan diri sendiri atau mengubah peran akun sendiri.',
            ])->withInput();
        }

        $isActiveTechnical = $pengguna->status_akun === 'aktif'
            && $pengguna->peran?->nama_peran === 'teknis';
        $willRemainActiveTechnical = $validated['status_akun'] === 'aktif'
            && $targetRole->nama_peran === 'teknis';

        if ($isActiveTechnical && ! $willRemainActiveTechnical) {
            $anotherActiveTechnical = Pengguna::query()
                ->where('id_peran', $pengguna->id_peran)
                ->where('status_akun', 'aktif')
                ->where('id_pengguna', '!=', $pengguna->id_pengguna)
                ->exists();

            if (! $anotherActiveTechnical) {
                return back()->withErrors([
                    'id_peran' => 'Pertahankan setidaknya satu akun teknis yang aktif.',
                ])->withInput();
            }
        }

        $pengguna->fill([
            'nama_pengguna' => $validated['nama_pengguna'],
            'username' => $validated['username'],
            'email' => $validated['email'] ?? null,
            'no_hp' => $validated['no_hp'] ?? null,
            'id_peran' => $validated['id_peran'],
            'status_akun' => $validated['status_akun'],
        ]);

        if ($request->hasFile('foto')) {
            $oldFoto = $pengguna->foto;
            $pengguna->foto = $this->uploadFoto($request->file('foto'));

            if ($oldFoto) {
                $oldPath = public_path('storage/img-user/'.$oldFoto);
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }
        }

        if (! empty($validated['password'])) {
            $pengguna->password_hash = Hash::make($validated['password']);
            $pengguna->salt = null;
        }

        $pengguna->save();

        return redirect()->route('backend.pengguna.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    private function uploadFoto($file): string
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $fileName = date('YmdHis').'_'.uniqid().'.'.$extension;
        ImageHelper::uploadAndResize($file, 'storage/img-user/', $fileName, 385, 400);

        return $fileName;
    }
}
