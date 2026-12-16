@extends('backend.v_layouts.app')
@section('content')
    <div class="card">
        <form action="{{ route('backend.lokasi.update', $lokasi) }}" method="post">
            @csrf
            @method('put')
            <div class="card-body">
                <h4 class="card-title">{{ $judul }}</h4>
                <div class="form-group">
                    <label for="kode_lokasi">Kode Lokasi</label>
                    <input id="kode_lokasi" name="kode_lokasi" value="{{ old('kode_lokasi', $lokasi->kode_lokasi) }}"
                        class="form-control @error('kode_lokasi') is-invalid @enderror" required maxlength="20">
                    @error('kode_lokasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="nama_lokasi">Nama Lokasi</label>
                    <input id="nama_lokasi" name="nama_lokasi" value="{{ old('nama_lokasi', $lokasi->nama_lokasi) }}"
                        class="form-control @error('nama_lokasi') is-invalid @enderror" required maxlength="100">
                    @error('nama_lokasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="keterangan">Keterangan</label>
                    <textarea id="keterangan" name="keterangan" rows="3"
                        class="form-control @error('keterangan') is-invalid @enderror" maxlength="150">{{ old('keterangan', $lokasi->keterangan) }}</textarea>
                    @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="card-body border-top">
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="{{ route('backend.lokasi.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection
