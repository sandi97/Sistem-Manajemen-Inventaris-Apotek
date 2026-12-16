@extends('backend.v_layouts.app')
@section('content')
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">{{ $judul }}</h4>
            <form method="get" action="{{ route('backend.laporan.koreksi') }}" class="form-row align-items-end mb-4">
                <div class="form-group col-md-3">
                    <label for="dari">Dari tanggal</label>
                    <input id="dari" type="date" name="dari" value="{{ $filters['dari'] ?? '' }}" class="form-control">
                </div>
                <div class="form-group col-md-3">
                    <label for="sampai">Sampai tanggal</label>
                    <input id="sampai" type="date" name="sampai" value="{{ $filters['sampai'] ?? '' }}" class="form-control">
                </div>
                <div class="form-group col-md-2">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="form-control">
                        <option value="">Semua</option>
                        @foreach (['diajukan', 'disetujui', 'ditolak'] as $status)
                            <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3">
                    <label for="q">Batch / obat</label>
                    <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control">
                </div>
                <div class="form-group col-md-1">
                    <button class="btn btn-primary" type="submit">Filter</button>
                    <a href="{{ route('backend.laporan.koreksi') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr><th>Waktu</th><th>Batch / Obat</th><th>Stok Saat Ini</th><th>Jumlah Diajukan</th><th>Alasan</th><th>Pengaju</th><th>Status</th><th>Penyetuju</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $koreksi)
                            <tr>
                                <td>{{ $koreksi->tgl_pengajuan?->format('d-m-Y H:i') }}</td>
                                <td>{{ $koreksi->batchObat->nomor_batch }} — {{ $koreksi->batchObat->obat->nama_obat }}</td>
                                <td>{{ $koreksi->batchObat->jumlah_stok }}</td>
                                <td>{{ $koreksi->jumlah_baru }}</td>
                                <td>{{ $koreksi->alasan }}</td>
                                <td>{{ $koreksi->pengaju->nama_pengguna }}</td>
                                <td>{{ ucfirst($koreksi->status) }}</td>
                                <td>{{ $koreksi->penyetuju?->nama_pengguna ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center">Tidak ada koreksi pada filter ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $transactions->links() }}
        </div>
    </div>
@endsection
