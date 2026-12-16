@extends('backend.v_layouts.app')
@section('content')
    <div class="row">
        <div class="col-12">
            <a href="{{ route('backend.pengguna.create') }}" class="btn btn-primary mb-3">Tambah Pengguna</a>
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ $judul }}</h5>
                    <div class="table-responsive">
                        <table id="zero_config" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Username</th>
                                    <th>Peran</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pengguna as $row)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $row->nama_pengguna }}</td>
                                        <td>{{ $row->username }}</td>
                                        <td>{{ $row->peran?->nama_peran ?? '-' }}</td>
                                        <td>{{ ucfirst($row->status_akun) }}</td>
                                        <td>
                                            <a href="{{ route('backend.pengguna.edit', $row) }}"
                                                class="btn btn-cyan btn-sm">Ubah</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
