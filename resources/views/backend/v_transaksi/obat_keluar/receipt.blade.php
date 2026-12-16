@extends('backend.v_layouts.app')
@section('content')
    <style>
        @media print {
            .topbar,
            .left-sidebar,
            .footer,
            .no-print {
                display: none !important;
            }

            .page-wrapper {
                margin: 0 !important;
            }

            .container-fluid {
                padding: 0 !important;
            }

            body {
                background: #fff !important;
            }
        }
    </style>
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h4 class="card-title">Struk Penjualan</h4>
                    <p class="mb-1">No. Transaksi: <strong>{{ $transaction->no_transaksi }}</strong></p>
                    <p class="mb-1">Tanggal: {{ $transaction->tanggal?->format('d-m-Y H:i') }}</p>
                    <p class="mb-1">Kasir: {{ $transaction->pengguna->nama_pengguna }}</p>
                </div>
                <div class="no-print">
                    <button type="button" class="btn btn-primary" onclick="window.print()">Cetak</button>
                    <a href="{{ route('backend.obat-keluar.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
            <hr>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Obat</th>
                            <th>Batch</th>
                            <th class="text-right">Jumlah</th>
                            <th class="text-right">Harga</th>
                            <th class="text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td>{{ $item['nama_obat'] }} ({{ $item['satuan'] }})</td>
                                <td>{{ $item['nomor_batch'] }}</td>
                                <td class="text-right">{{ $item['jumlah'] }}</td>
                                <td class="text-right">Rp {{ number_format($item['harga_jual'], 2, ',', '.') }}</td>
                                <td class="text-right">Rp {{ number_format($item['subtotal'], 2, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-right">Total</th>
                            <th class="text-right">Rp {{ number_format($total, 2, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection
