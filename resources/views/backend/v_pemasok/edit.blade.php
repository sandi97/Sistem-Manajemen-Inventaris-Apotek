@extends('backend.v_layouts.app')
@section('content')
    <div class="card">
        <form action="{{ route('backend.pemasok.update', $pemasok) }}" method="post">
            @csrf
            @method('put')
            <div class="card-body">
                <h4 class="card-title">{{ $judul }}</h4>
                <div class="form-group">
                    <label for="nama_pemasok">Nama Pemasok</label>
                    <input id="nama_pemasok" name="nama_pemasok"
                        value="{{ old('nama_pemasok', $pemasok->nama_pemasok) }}"
                        class="form-control @error('nama_pemasok') is-invalid @enderror" required maxlength="100">
                    @error('nama_pemasok')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="3"
                        class="form-control @error('alamat') is-invalid @enderror" maxlength="255">{{ old('alamat', $pemasok->alamat) }}</textarea>
                    @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="telepon">Telepon</label>
                    <input id="telepon" name="telepon" value="{{ old('telepon', $pemasok->telepon) }}"
                        class="form-control @error('telepon') is-invalid @enderror" maxlength="20">
                    @error('telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $pemasok->email) }}"
                        class="form-control @error('email') is-invalid @enderror" maxlength="100">
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="card-body border-top">
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="{{ route('backend.pemasok.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection
