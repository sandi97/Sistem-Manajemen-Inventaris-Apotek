@extends('backend.v_layouts.app')
@section('content')
    <div class="card">
        <form action="{{ route('backend.koreksi-stok.store') }}" method="post">
            @csrf
            <div class="card-body">
                <h4 class="card-title">{{ $judul }}</h4>
                <p class="text-muted">Pengajuan tidak mengubah stok. Stok hanya disesuaikan oleh trigger setelah apoteker menyetujui.</p>
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="form-group">
                    <label for="id_batch">Batch obat</label>
                    <select id="id_batch" name="id_batch" class="form-control @error('id_batch') is-invalid @enderror" required>
                        <option value="">Pilih batch</option>
                        @foreach ($batchObat as $batch)
                            <option value="{{ $batch->id_batch }}" @selected(old('id_batch') == $batch->id_batch)>
                                {{ $batch->nomor_batch }} — {{ $batch->obat->kode_obat }} - {{ $batch->obat->nama_obat }}
                                — {{ $batch->lokasiPenyimpanan->nama_lokasi }} — stok {{ $batch->jumlah_stok }}
                                — kedaluwarsa {{ $batch->tanggal_kedaluwarsa->format('d-m-Y') }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_batch')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="jumlah_baru">Jumlah stok fisik</label>
                    <input id="jumlah_baru" name="jumlah_baru" type="number" min="0" max="2147483647"
                        value="{{ old('jumlah_baru') }}"
                        class="form-control @error('jumlah_baru') is-invalid @enderror" required>
                    @error('jumlah_baru')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="alasan">Alasan koreksi</label>
                    <textarea id="alasan" name="alasan" maxlength="255" rows="3"
                        class="form-control @error('alasan') is-invalid @enderror" required>{{ old('alasan') }}</textarea>
                    @error('alasan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="card-body border-top">
                <button type="submit" class="btn btn-primary">Kirim Pengajuan</button>
                <a href="{{ route('backend.koreksi-stok.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection
