@extends('backend.v_layouts.app')
@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ $judul }}</h5>
                    <form method="get" action="{{ route('backend.batch-obat.index') }}" class="form-row mb-3">
                        <div class="form-group col-md-5">
                            <label for="id_obat">Obat</label>
                            <select id="id_obat" name="id_obat" class="form-control">
                                <option value="">Semua obat</option>
                                @foreach ($obat as $item)
                                    <option value="{{ $item->id_obat }}"
                                        @selected((string) ($filters['id_obat'] ?? '') === (string) $item->id_obat)>
                                        {{ $item->kode_obat }} - {{ $item->nama_obat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-5">
                            <label for="id_lokasi">Lokasi</label>
                            <select id="id_lokasi" name="id_lokasi" class="form-control">
                                <option value="">Semua lokasi</option>
                                @foreach ($lokasi as $item)
                                    <option value="{{ $item->id_lokasi }}"
                                        @selected((string) ($filters['id_lokasi'] ?? '') === (string) $item->id_lokasi)>
                                        {{ $item->kode_lokasi }} - {{ $item->nama_lokasi }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary mr-2">Filter</button>
                            <a href="{{ route('backend.batch-obat.index') }}" class="btn btn-secondary">Reset</a>
                        </div>
                    </form>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Obat</th>
                                    <th>Nomor Batch</th>
                                    <th>Kedaluwarsa</th>
                                    <th>Lokasi</th>
                                    <th>Jumlah Stok</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($batch as $row)
                                    <tr>
                                        <td>{{ $batch->firstItem() + $loop->index }}</td>
                                        <td>{{ $row->obat->kode_obat }} - {{ $row->obat->nama_obat }}</td>
                                        <td>{{ $row->nomor_batch }}</td>
                                        <td>{{ $row->tanggal_kedaluwarsa->format('d-m-Y') }}</td>
                                        <td>{{ $row->lokasiPenyimpanan->kode_lokasi }} - {{ $row->lokasiPenyimpanan->nama_lokasi }}</td>
                                        <td>{{ $row->jumlah_stok }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center">Tidak ada batch sesuai filter.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $batch->links() }}
                    <p class="text-muted mb-0">Stok batch ditampilkan read-only dan hanya berubah melalui transaksi atau koreksi yang disetujui.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
