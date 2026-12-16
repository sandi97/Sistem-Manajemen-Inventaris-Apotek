@extends('backend.v_layouts.app')
@section('content')
    <div class="card">
        <form action="{{ route('backend.pengguna.update', $pengguna) }}" method="post">
            @csrf
            @method('put')
            <div class="card-body">
                <h4 class="card-title">{{ $judul }}</h4>

                <div class="form-group">
                    <label for="nama_pengguna">Nama</label>
                    <input id="nama_pengguna" name="nama_pengguna"
                        value="{{ old('nama_pengguna', $pengguna->nama_pengguna) }}"
                        class="form-control @error('nama_pengguna') is-invalid @enderror" required maxlength="100">
                    @error('nama_pengguna')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label for="username">Username</label>
                    <input id="username" name="username" value="{{ old('username', $pengguna->username) }}"
                        class="form-control @error('username') is-invalid @enderror" required maxlength="50">
                    @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label for="id_peran">Peran</label>
                    <select id="id_peran" name="id_peran" class="form-control @error('id_peran') is-invalid @enderror"
                        required>
                        @foreach ($peran as $role)
                            <option value="{{ $role->id_peran }}"
                                @selected(old('id_peran', $pengguna->id_peran) == $role->id_peran)>
                                {{ $role->nama_peran }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_peran')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label for="status_akun">Status akun</label>
                    <select id="status_akun" name="status_akun"
                        class="form-control @error('status_akun') is-invalid @enderror" required>
                        <option value="aktif"
                            @selected(old('status_akun', $pengguna->status_akun) === 'aktif')>Aktif</option>
                        <option value="nonaktif"
                            @selected(old('status_akun', $pengguna->status_akun) === 'nonaktif')>Nonaktif</option>
                    </select>
                    @error('status_akun')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label for="password">Password baru (opsional; minimal 12 karakter jika diisi)</label>
                    <input id="password" name="password" type="password"
                        class="form-control @error('password') is-invalid @enderror" autocomplete="new-password">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Konfirmasi password baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password"
                        class="form-control" autocomplete="new-password">
                </div>

            </div>
            <div class="card-body border-top">
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="{{ route('backend.pengguna.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection
