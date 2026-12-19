@extends('backend.v_layouts.app')
@section('content')
    <div class="card">
        <form action="{{ route('backend.pengguna.update', $pengguna) }}" method="post" enctype="multipart/form-data">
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
                    <label for="email">Email (opsional)</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $pengguna->email) }}"
                        class="form-control @error('email') is-invalid @enderror" maxlength="100">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label for="no_hp">No. HP (opsional)</label>
                    <input id="no_hp" name="no_hp" type="text" value="{{ old('no_hp', $pengguna->no_hp) }}"
                        class="form-control @error('no_hp') is-invalid @enderror" maxlength="20">
                    @error('no_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label for="foto">Foto Profil (opsional; jpeg/jpg/png/gif, maks 1 MB)</label>
                    @if ($pengguna->foto && file_exists(public_path('storage/img-user/'.$pengguna->foto)))
                        <div class="mb-2">
                            <img src="{{ asset('storage/img-user/'.$pengguna->foto) }}"
                                alt="{{ $pengguna->nama_pengguna }}" class="img-thumbnail"
                                style="width: 100px; height: 100px; object-fit: cover;">
                        </div>
                    @endif
                    <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/gif"
                        class="form-control @error('foto') is-invalid @enderror">
                    @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
