@extends('backend.v_layouts.app')
@section('content')
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">{{ $judul }}</h4>
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <dl class="row">
                <dt class="col-sm-3">Batch / Obat</dt>
                <dd class="col-sm-9">
                    {{ $koreksi->batchObat->nomor_batch }} —
                    {{ $koreksi->batchObat->obat->kode_obat }} - {{ $koreksi->batchObat->obat->nama_obat }}
                </dd>
                <dt class="col-sm-3">Lokasi</dt>
                <dd class="col-sm-9">{{ $koreksi->batchObat->lokasiPenyimpanan->nama_lokasi }}</dd>
                <dt class="col-sm-3">Stok saat ini</dt>
                <dd class="col-sm-9">{{ $koreksi->batchObat->jumlah_stok }}</dd>
                <dt class="col-sm-3">Jumlah yang diajukan</dt>
                <dd class="col-sm-9">{{ $koreksi->jumlah_baru }}</dd>
                <dt class="col-sm-3">Alasan</dt>
                <dd class="col-sm-9">{{ $koreksi->alasan }}</dd>
                <dt class="col-sm-3">Pengaju</dt>
                <dd class="col-sm-9">{{ $koreksi->pengaju->nama_pengguna }}</dd>
                <dt class="col-sm-3">Waktu pengajuan</dt>
                <dd class="col-sm-9">{{ $koreksi->tgl_pengajuan?->format('d-m-Y H:i') }}</dd>
                <dt class="col-sm-3">Status</dt>
                <dd class="col-sm-9">{{ ucfirst($koreksi->status) }}</dd>
                @if ($koreksi->penyetuju)
                    <dt class="col-sm-3">Diputuskan oleh</dt>
                    <dd class="col-sm-9">{{ $koreksi->penyetuju->nama_pengguna }}</dd>
                    <dt class="col-sm-3">Waktu keputusan</dt>
                    <dd class="col-sm-9">{{ $koreksi->tgl_persetujuan?->format('d-m-Y H:i') }}</dd>
                @endif
            </dl>
            @can('decide', $koreksi)
                @if ($koreksi->status === 'diajukan')
                    <form action="{{ route('backend.koreksi-stok.decide', $koreksi) }}" method="post" class="mt-3">
                        @csrf
                        <button type="submit" name="status" value="disetujui" class="btn btn-success">
                            Setujui koreksi
                        </button>
                        <button type="submit" name="status" value="ditolak" class="btn btn-danger">
                            Tolak koreksi
                        </button>
                    </form>
                @endif
            @endcan
            <a href="{{ route('backend.koreksi-stok.index') }}" class="btn btn-secondary mt-3">Kembali ke daftar</a>
        </div>
    </div>
@endsection
