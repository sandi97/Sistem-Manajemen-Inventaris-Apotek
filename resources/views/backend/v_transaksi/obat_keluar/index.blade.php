@extends('backend.v_layouts.app')
@section('content')
    <div class="row">
        <div class="col-12">
            @can('apotek-permission', ['obat_keluar', 'INSERT'])
                <a href="{{ route('backend.pos') }}" class="btn btn-primary mb-3">Buka POS</a>
            @endcan
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ $judul }}</h5>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>No. Transaksi</th>
                                    <th>Tanggal</th>
                                    <th>Kasir</th>
                                    <th>Jumlah Item</th>
                                    <th>Struk</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($transactions as $transaction)
                                    <tr>
                                        <td>{{ $transactions->firstItem() + $loop->index }}</td>
                                        <td>{{ $transaction->no_transaksi }}</td>
                                        <td>{{ $transaction->tanggal?->format('d-m-Y H:i') }}</td>
                                        <td>{{ $transaction->pengguna?->nama_pengguna ?? '-' }}</td>
                                        <td>{{ $transaction->detail_obat_keluar_count }}</td>
                                        <td>
                                            <a href="{{ route('backend.obat-keluar.receipt', $transaction) }}"
                                                class="btn btn-info btn-sm">Lihat / Cetak</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center">Belum ada transaksi penjualan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $transactions->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
