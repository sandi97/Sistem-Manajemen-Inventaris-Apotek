@extends('backend.v_layouts.app')
@section('content')
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="card-title mb-0">{{ $judul }}</h4>
                @can('create', \App\Models\KoreksiStok::class)
                    <a href="{{ route('backend.koreksi-stok.create') }}" class="btn btn-primary">Ajukan Koreksi</a>
                @endcan
            </div>
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Tanggal Pengajuan</th>
                            <th>Batch / Obat</th>
                            <th>Stok Saat Ini</th>
                            <th>Jumlah Diajukan</th>
                            <th>Pengaju</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($koreksiStok as $koreksi)
                            <tr>
                                <td>{{ $koreksi->tgl_pengajuan?->format('d-m-Y H:i') }}</td>
                                <td>{{ $koreksi->batchObat->nomor_batch }} — {{ $koreksi->batchObat->obat->nama_obat }}</td>
                                <td>{{ $koreksi->batchObat->jumlah_stok }}</td>
                                <td>{{ $koreksi->jumlah_baru }}</td>
                                <td>{{ $koreksi->pengaju->nama_pengguna }}</td>
                                <td>{{ ucfirst($koreksi->status) }}</td>
                                <td>
                                    <a href="{{ route('backend.koreksi-stok.show', $koreksi) }}" class="btn btn-sm btn-info">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Belum ada pengajuan koreksi stok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $koreksiStok->links() }}
        </div>
    </div>
@endsection
