@extends('backend.v_layouts.app')
@section('content')
    <div class="card">
        <form action="{{ route('backend.obat.update', $obat) }}" method="post">
            @csrf
            @method('put')
            <div class="card-body">
                <h4 class="card-title">{{ $judul }}</h4>

                <div class="form-group">
                    <label for="kode_obat">Kode Obat</label>
                    <input id="kode_obat" name="kode_obat" value="{{ old('kode_obat', $obat->kode_obat) }}"
                        class="form-control @error('kode_obat') is-invalid @enderror" required maxlength="20">
                    @error('kode_obat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label for="nama_obat">Nama Obat</label>
                    <input id="nama_obat" name="nama_obat" value="{{ old('nama_obat', $obat->nama_obat) }}"
                        class="form-control @error('nama_obat') is-invalid @enderror" required maxlength="100">
                    @error('nama_obat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label for="jenis_obat">Jenis Obat</label>
                    <input id="jenis_obat" name="jenis_obat" value="{{ old('jenis_obat', $obat->jenis_obat) }}"
                        class="form-control @error('jenis_obat') is-invalid @enderror" maxlength="50">
                    @error('jenis_obat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label for="satuan">Satuan</label>
                    <input id="satuan" name="satuan" value="{{ old('satuan', $obat->satuan) }}"
                        class="form-control @error('satuan') is-invalid @enderror" required maxlength="20">
                    @error('satuan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3"
                        class="form-control @error('deskripsi') is-invalid @enderror" maxlength="255">{{ old('deskripsi', $obat->deskripsi) }}</textarea>
                    @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                @if ($showPurchasePrice)
                    <div class="form-group">
                        <label for="harga_beli">Harga Beli</label>
                        <input id="harga_beli" name="harga_beli" type="number" min="0" step="0.01"
                            value="{{ old('harga_beli', $obat->harga_beli) }}"
                            class="form-control @error('harga_beli') is-invalid @enderror" required>
                        @error('harga_beli')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                @endif

                <div class="form-group">
                    <label for="harga_jual">Harga Jual</label>
                    <input id="harga_jual" name="harga_jual" type="number" min="0" step="0.01"
                        value="{{ old('harga_jual', $obat->harga_jual) }}"
                        class="form-control @error('harga_jual') is-invalid @enderror" required>
                    @error('harga_jual')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label for="stok_minimum">Stok Minimum</label>
                    <input id="stok_minimum" name="stok_minimum" type="number" min="0" step="1"
                        value="{{ old('stok_minimum', $obat->stok_minimum) }}"
                        class="form-control @error('stok_minimum') is-invalid @enderror" required>
                    @error('stok_minimum')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="card-body border-top">
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="{{ route('backend.obat.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection
