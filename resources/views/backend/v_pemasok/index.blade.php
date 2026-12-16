@extends('backend.v_layouts.app')
@section('content')
    <div class="row">
        <div class="col-12">
            @can('apotek-permission', ['pemasok', 'INSERT'])
                <a href="{{ route('backend.pemasok.create') }}" class="btn btn-primary mb-3">Tambah Pemasok</a>
            @endcan
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ $judul }}</h5>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Pemasok</th>
                                    <th>Telepon</th>
                                    <th>Email</th>
                                    <th>Transaksi Penerimaan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($pemasok as $row)
                                    <tr>
                                        <td>{{ $pemasok->firstItem() + $loop->index }}</td>
                                        <td>{{ $row->nama_pemasok }}</td>
                                        <td>{{ $row->telepon ?? '-' }}</td>
                                        <td>{{ $row->email ?? '-' }}</td>
                                        <td>{{ $row->obat_masuk_count }}</td>
                                        <td>
                                            @can('apotek-permission', ['pemasok', 'UPDATE'])
                                                <a href="{{ route('backend.pemasok.edit', $row) }}"
                                                    class="btn btn-cyan btn-sm">Ubah</a>
                                            @endcan
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center">Belum ada data pemasok.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $pemasok->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
