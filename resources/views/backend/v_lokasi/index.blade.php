@extends('backend.v_layouts.app')
@section('content')
    <div class="row">
        <div class="col-12">
            @can('apotek-permission', ['lokasi_penyimpanan', 'INSERT'])
                <a href="{{ route('backend.lokasi.create') }}" class="btn btn-primary mb-3">Tambah Lokasi</a>
            @endcan
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ $judul }}</h5>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode</th>
                                    <th>Nama Lokasi</th>
                                    <th>Keterangan</th>
                                    <th>Jumlah Batch</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($lokasi as $row)
                                    <tr>
                                        <td>{{ $lokasi->firstItem() + $loop->index }}</td>
                                        <td>{{ $row->kode_lokasi }}</td>
                                        <td>{{ $row->nama_lokasi }}</td>
                                        <td>{{ $row->keterangan ?? '-' }}</td>
                                        <td>{{ $row->batch_obat_count }}</td>
                                        <td>
                                            @can('apotek-permission', ['lokasi_penyimpanan', 'UPDATE'])
                                                <a href="{{ route('backend.lokasi.edit', $row) }}"
                                                    class="btn btn-cyan btn-sm">Ubah</a>
                                            @endcan
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center">Belum ada lokasi penyimpanan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $lokasi->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
