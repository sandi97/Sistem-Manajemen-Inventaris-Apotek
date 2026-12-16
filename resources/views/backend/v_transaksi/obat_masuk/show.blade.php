@extends('backend.v_layouts.app')
@section('content')
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">{{ $judul }}</h4>
            <dl class="row">
                <dt class="col-sm-3">No. Transaksi</dt>
                <dd class="col-sm-9">{{ $transaction->no_transaksi }}</dd>
                <dt class="col-sm-3">Tanggal</dt>
                <dd class="col-sm-9">{{ $transaction->tanggal?->format('d-m-Y H:i') }}</dd>
                <dt class="col-sm-3">Pemasok</dt>
                <dd class="col-sm-9">{{ $transaction->pemasok->nama_pemasok }}</dd>
                <dt class="col-sm-3">Petugas</dt>
                <dd class="col-sm-9">{{ $transaction->pengguna->nama_pengguna }}</dd>
            </dl>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Obat</th>
                            <th>Batch</th>
                            <th>Lokasi</th>
                            <th>Jumlah</th>
                            @if ($includePurchasePrice)
                                <th>Harga Beli</th>
                                <th>Subtotal</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td>{{ $item['kode_obat'] }} - {{ $item['nama_obat'] }} ({{ $item['satuan'] }})</td>
                                <td>{{ $item['nomor_batch'] }}</td>
                                <td>{{ $item['nama_lokasi'] }}</td>
                                <td>{{ $item['jumlah'] }}</td>
                                @if ($includePurchasePrice)
                                    <td>Rp {{ number_format($item['harga_beli'], 2, ',', '.') }}</td>
                                    <td>Rp {{ number_format($item['subtotal'], 2, ',', '.') }}</td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                    @if ($includePurchasePrice)
                        <tfoot>
                            <tr>
                                <th colspan="5" class="text-right">Total</th>
                                <th>Rp {{ number_format($total, 2, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
            <a href="{{ route('backend.obat-masuk.index') }}" class="btn btn-secondary">Kembali ke transaksi</a>
        </div>
    </div>
@endsection
