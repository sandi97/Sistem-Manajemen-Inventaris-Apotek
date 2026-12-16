@extends('backend.v_layouts.app')
@section('content')
    <div class="row">
        <div class="col-12">
            @can('apotek-permission', ['obat', 'INSERT'])
                <a href="{{ route('backend.obat.create') }}" class="btn btn-primary mb-3">Tambah Obat</a>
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
                                    <th>Nama Obat</th>
                                    <th>Jenis</th>
                                    <th>Satuan</th>
                                    @if ($showPurchasePrice)
                                        <th>Harga Beli</th>
                                    @endif
                                    <th>Harga Jual</th>
                                    <th>Stok Minimum</th>
                                    @can('apotek-permission', ['obat', 'UPDATE'])
                                        <th>Aksi</th>
                                    @endcan
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($obat as $row)
                                    <tr>
                                        <td>{{ $obat->firstItem() + $loop->index }}</td>
                                        <td>{{ $row['kode_obat'] }}</td>
                                        <td>{{ $row['nama_obat'] }}</td>
                                        <td>{{ $row['jenis_obat'] ?? '-' }}</td>
                                        <td>{{ $row['satuan'] }}</td>
                                        @if ($showPurchasePrice)
                                            <td>{{ $row['harga_beli'] }}</td>
                                        @endif
                                        <td>{{ $row['harga_jual'] }}</td>
                                        <td>{{ $row['stok_minimum'] }}</td>
                                        @can('apotek-permission', ['obat', 'UPDATE'])
                                            <td>
                                                <a href="{{ route('backend.obat.edit', $row['id_obat']) }}"
                                                    class="btn btn-cyan btn-sm">Ubah</a>
                                            </td>
                                        @endcan
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ $showPurchasePrice ? 9 : 8 }}" class="text-center">
                                            Belum ada data obat.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $obat->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
