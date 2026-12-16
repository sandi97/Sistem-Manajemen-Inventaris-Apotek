@extends('backend.v_layouts.app')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body border-top">
                    <h5 class="card-title">{{ $judul }}</h5>
                    <div class="alert alert-success" role="alert">
                        <h4 class="alert-heading">Selamat datang, {{ Auth::user()->nama_pengguna }}</h4>
                        Peran Anda:
                        <b>{{ Auth::user()->peran?->nama_peran ?? 'belum ditetapkan' }}</b>.
                        <hr>
                        <p class="mb-0">Sistem Manajemen Inventaris Apotek.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if ($inventory)
        <div class="row">
            <div class="col-md-3">
                <div class="card"><div class="card-body">
                    <h6>Total Stok</h6><h3>{{ number_format($inventory['totalStok'], 0, ',', '.') }}</h3>
                </div></div>
            </div>
            <div class="col-md-3">
                <div class="card"><div class="card-body">
                    <h6>Jumlah Batch</h6><h3>{{ number_format($inventory['totalBatch'], 0, ',', '.') }}</h3>
                </div></div>
            </div>
            <div class="col-md-3">
                <div class="card"><div class="card-body">
                    <h6>Produk Stok Rendah</h6><h3>{{ number_format($inventory['jumlahStokRendah'], 0, ',', '.') }}</h3>
                </div></div>
            </div>
            <div class="col-md-3">
                <div class="card"><div class="card-body">
                    <h6>Batch Kedaluwarsa / ≤ 90 Hari</h6>
                    <h3>{{ number_format($inventory['batchKedaluwarsa'] + $inventory['batchMendekatiKedaluwarsa'], 0, ',', '.') }}</h3>
                </div></div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-5">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Peringatan Stok Minimum</h5>
                        @forelse ($inventory['produkStokRendah'] as $produk)
                            <div class="d-flex justify-content-between border-bottom py-2">
                                <span>{{ $produk->kode_obat }} — {{ $produk->nama_obat }}</span>
                                <strong>{{ $produk->total_stok }} / min {{ $produk->stok_minimum }}</strong>
                            </div>
                        @empty
                            <p class="mb-0">Tidak ada produk di bawah stok minimum.</p>
                        @endforelse
                        @can('apotek-report', 'persediaan')
                            <a href="{{ route('backend.laporan.persediaan', ['kondisi_stok' => 'rendah']) }}"
                                class="btn btn-sm btn-outline-primary mt-3">Lihat laporan persediaan</a>
                        @endcan
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Stok per Batch dan Lokasi</h5>
                        <div class="table-responsive">
                            <table class="table table-sm table-striped">
                                <thead><tr><th>Batch / Obat</th><th>Lokasi</th><th>Stok</th><th>Kedaluwarsa</th></tr></thead>
                                <tbody>
                                    @forelse ($inventory['batchAktif'] as $batch)
                                        <tr>
                                            <td>{{ $batch->nomor_batch }} — {{ $batch->obat->nama_obat }}</td>
                                            <td>{{ $batch->lokasiPenyimpanan->nama_lokasi }}</td>
                                            <td>{{ $batch->jumlah_stok }}</td>
                                            <td>
                                                {{ $batch->tanggal_kedaluwarsa->format('d-m-Y') }}
                                                @if ($batch->tanggal_kedaluwarsa->lt(today()))
                                                    <span class="badge badge-danger">Kedaluwarsa</span>
                                                @elseif ($batch->tanggal_kedaluwarsa->lte(today()->addDays(90)))
                                                    <span class="badge badge-warning">Segera</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="4" class="text-center">Belum ada stok batch.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        {{ $inventory['batchAktif']->links() }}
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info">
            Dashboard stok tidak tersedia untuk peran Anda. Gunakan menu yang sesuai dengan hak akses.
        </div>
    @endif
@endsection
