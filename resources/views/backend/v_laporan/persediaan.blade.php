@extends('backend.v_layouts.app')
@section('content')
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">{{ $judul }} <small class="text-muted">(stok saat ini)</small></h4>
            <form method="get" action="{{ route('backend.laporan.persediaan') }}" class="form-row align-items-end mb-4">
                <div class="form-group col-md-3">
                    <label for="q">Obat / kode</label>
                    <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control">
                </div>
                <div class="form-group col-md-3">
                    <label for="id_lokasi">Lokasi batch</label>
                    <select id="id_lokasi" name="id_lokasi" class="form-control">
                        <option value="">Semua lokasi</option>
                        @foreach ($lokasi as $item)
                            <option value="{{ $item->id_lokasi }}" @selected(($filters['id_lokasi'] ?? '') == $item->id_lokasi)>
                                {{ $item->kode_lokasi }} — {{ $item->nama_lokasi }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <label for="kedaluwarsa">Masa kedaluwarsa</label>
                    <select id="kedaluwarsa" name="kedaluwarsa" class="form-control">
                        <option value="">Semua</option>
                        <option value="kedaluwarsa" @selected(($filters['kedaluwarsa'] ?? '') === 'kedaluwarsa')>Kedaluwarsa</option>
                        <option value="mendekati" @selected(($filters['kedaluwarsa'] ?? '') === 'mendekati')>≤ 90 hari</option>
                        <option value="aman" @selected(($filters['kedaluwarsa'] ?? '') === 'aman')>Lebih dari 90 hari</option>
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <label for="kondisi_stok">Stok produk</label>
                    <select id="kondisi_stok" name="kondisi_stok" class="form-control">
                        <option value="">Semua</option>
                        <option value="rendah" @selected(($filters['kondisi_stok'] ?? '') === 'rendah')>Di bawah minimum</option>
                        <option value="cukup" @selected(($filters['kondisi_stok'] ?? '') === 'cukup')>Di atas minimum</option>
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <button class="btn btn-primary" type="submit">Filter</button>
                    <a href="{{ route('backend.laporan.persediaan') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>

            <div class="row">
                <div class="col-md-3"><div class="alert alert-info mb-3">Total stok: <strong>{{ number_format($totalStok, 0, ',', '.') }}</strong></div></div>
                <div class="col-md-3"><div class="alert alert-info mb-3">Total batch: <strong>{{ number_format($totalBatch, 0, ',', '.') }}</strong></div></div>
                <div class="col-md-3"><div class="alert alert-warning mb-3">Produk stok rendah: <strong>{{ number_format($jumlahStokRendah, 0, ',', '.') }}</strong></div></div>
                <div class="col-md-3"><div class="alert alert-danger mb-3">Batch kedaluwarsa: <strong>{{ number_format($batchKedaluwarsa, 0, ',', '.') }}</strong></div></div>
            </div>

            <h5 class="mt-3">Ringkasan per Obat</h5>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead><tr><th>Kode</th><th>Nama Obat</th><th>Total Stok</th><th>Stok Minimum</th><th>Jumlah Batch</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($produk as $item)
                            <tr>
                                <td>{{ $item->kode_obat }}</td>
                                <td>{{ $item->nama_obat }}</td>
                                <td>{{ $item->total_stok }}</td>
                                <td>{{ $item->stok_minimum }}</td>
                                <td>{{ $item->jumlah_batch }}</td>
                                <td>
                                    @if ($item->total_stok <= $item->stok_minimum)
                                        <span class="badge badge-warning">Stok rendah</span>
                                    @else
                                        <span class="badge badge-success">Cukup</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center">Tidak ada data obat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $produk->links() }}

            <h5 class="mt-4">Stok per Batch dan Lokasi</h5>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead><tr><th>Batch</th><th>Obat</th><th>Lokasi</th><th>Stok</th><th>Kedaluwarsa</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($batch as $item)
                            <tr>
                                <td>{{ $item->nomor_batch }}</td>
                                <td>{{ $item->obat->kode_obat }} — {{ $item->obat->nama_obat }}</td>
                                <td>{{ $item->lokasiPenyimpanan->nama_lokasi }}</td>
                                <td>{{ $item->jumlah_stok }}</td>
                                <td>{{ $item->tanggal_kedaluwarsa->format('d-m-Y') }}</td>
                                <td>
                                    @if ($item->tanggal_kedaluwarsa->lt(today()))
                                        <span class="badge badge-danger">Kedaluwarsa</span>
                                    @elseif ($item->tanggal_kedaluwarsa->lte(today()->addDays(90)))
                                        <span class="badge badge-warning">Segera kedaluwarsa</span>
                                    @else
                                        <span class="badge badge-success">Aman</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center">Tidak ada batch sesuai filter.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $batch->links() }}
        </div>
    </div>
@endsection
