@extends('backend.v_layouts.app')
@section('content')
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">{{ $judul }}</h4>
            <form method="get" action="{{ route('backend.laporan.penjualan') }}" class="form-row align-items-end mb-4">
                <div class="form-group col-md-3">
                    <label for="dari">Dari tanggal</label>
                    <input id="dari" type="date" name="dari" value="{{ $filters['dari'] ?? '' }}" class="form-control">
                </div>
                <div class="form-group col-md-3">
                    <label for="sampai">Sampai tanggal</label>
                    <input id="sampai" type="date" name="sampai" value="{{ $filters['sampai'] ?? '' }}" class="form-control">
                </div>
                <div class="form-group col-md-3">
                    <label for="q">Nomor transaksi</label>
                    <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control">
                </div>
                <div class="form-group col-md-3">
                    <button class="btn btn-primary" type="submit">Filter</button>
                    <a href="{{ route('backend.laporan.penjualan') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr><th>Tanggal</th><th>No. Transaksi</th><th>Kasir</th><th>Baris Detail</th><th>Total Jumlah</th><th>Total Penjualan</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $transaction)
                            <tr>
                                <td>{{ $transaction->tanggal?->format('d-m-Y H:i') }}</td>
                                <td>{{ $transaction->no_transaksi }}</td>
                                <td>{{ $transaction->pengguna->nama_pengguna }}</td>
                                <td>{{ $transaction->detail_obat_keluar_count }}</td>
                                <td>{{ $transaction->total_jumlah ?? 0 }}</td>
                                <td>Rp {{ number_format((float) $transaction->total_nilai, 2, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center">Tidak ada penjualan pada rentang ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $transactions->links() }}
        </div>
    </div>
@endsection
