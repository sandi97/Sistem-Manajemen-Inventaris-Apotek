@extends('backend.v_layouts.app')
@section('content')
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">{{ $judul }}</h4>
            <form method="get" action="{{ route('backend.laporan.penerimaan') }}" class="form-row align-items-end mb-4">
                <div class="form-group col-md-3">
                    <label for="dari">Dari tanggal</label>
                    <input id="dari" type="date" name="dari" value="{{ $filters['dari'] ?? '' }}" class="form-control">
                </div>
                <div class="form-group col-md-3">
                    <label for="sampai">Sampai tanggal</label>
                    <input id="sampai" type="date" name="sampai" value="{{ $filters['sampai'] ?? '' }}" class="form-control">
                </div>
                <div class="form-group col-md-3">
                    <label for="id_pemasok">Pemasok</label>
                    <select id="id_pemasok" name="id_pemasok" class="form-control">
                        <option value="">Semua pemasok</option>
                        @foreach ($pemasok as $item)
                            <option value="{{ $item->id_pemasok }}" @selected(($filters['id_pemasok'] ?? '') == $item->id_pemasok)>
                                {{ $item->nama_pemasok }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <label for="q">Nomor transaksi</label>
                    <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control">
                </div>
                <div class="form-group col-md-1">
                    <button class="btn btn-primary" type="submit">Filter</button>
                    <a href="{{ route('backend.laporan.penerimaan') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th>Tanggal</th><th>No. Transaksi</th><th>Pemasok</th><th>Petugas</th>
                            <th>Baris Detail</th><th>Total Jumlah</th>
                            @if ($includePurchasePrice)<th>Total Pembelian</th>@endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $transaction)
                            <tr>
                                <td>{{ $transaction->tanggal?->format('d-m-Y H:i') }}</td>
                                <td>{{ $transaction->no_transaksi }}</td>
                                <td>{{ $transaction->pemasok->nama_pemasok }}</td>
                                <td>{{ $transaction->pengguna->nama_pengguna }}</td>
                                <td>{{ $transaction->detail_obat_masuk_count }}</td>
                                <td>{{ $transaction->total_jumlah ?? 0 }}</td>
                                @if ($includePurchasePrice)
                                    <td>Rp {{ number_format((float) $transaction->total_nilai, 2, ',', '.') }}</td>
                                @endif
                            </tr>
                        @empty
                            <tr><td colspan="{{ $includePurchasePrice ? 7 : 6 }}" class="text-center">Tidak ada penerimaan pada rentang ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $transactions->links() }}
        </div>
    </div>
@endsection
