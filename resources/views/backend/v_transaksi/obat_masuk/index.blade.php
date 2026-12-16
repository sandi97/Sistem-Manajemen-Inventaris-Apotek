@extends('backend.v_layouts.app')
@section('content')
    <div class="row">
        <div class="col-12">
            @can('apotek-permission', ['obat_masuk', 'INSERT'])
                <a href="{{ route('backend.obat-masuk.create') }}" class="btn btn-primary mb-3">Catat Penerimaan</a>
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
                                    <th>Pemasok</th>
                                    <th>Petugas</th>
                                    <th>Jumlah Baris</th>
                                    <th>Detail</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($transactions as $transaction)
                                    <tr>
                                        <td>{{ $transactions->firstItem() + $loop->index }}</td>
                                        <td>{{ $transaction->no_transaksi }}</td>
                                        <td>{{ $transaction->tanggal?->format('d-m-Y H:i') }}</td>
                                        <td>{{ $transaction->pemasok?->nama_pemasok ?? '-' }}</td>
                                        <td>{{ $transaction->pengguna?->nama_pengguna ?? '-' }}</td>
                                        <td>{{ $transaction->detail_obat_masuk_count }}</td>
                                        <td>
                                            <a href="{{ route('backend.obat-masuk.show', $transaction) }}"
                                                class="btn btn-info btn-sm">Lihat</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="text-center">Belum ada transaksi penerimaan.</td></tr>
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
