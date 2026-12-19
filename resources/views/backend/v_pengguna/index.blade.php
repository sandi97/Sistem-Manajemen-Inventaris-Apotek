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
                                    <th>Foto</th>
                                    <th>Nama</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>No. HP</th>
                                    <th>Peran</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pengguna as $row)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            @if ($row->foto && file_exists(public_path('storage/img-user/'.$row->foto)))
                                                <img src="{{ asset('storage/img-user/'.$row->foto) }}"
                                                    alt="{{ $row->nama_pengguna }}" class="rounded-circle"
                                                    style="width: 34px; height: 34px; object-fit: cover;">
                                            @else
                                                <span class="rounded-circle bg-info text-white d-inline-flex align-items-center justify-content-center"
                                                    style="width: 34px; height: 34px; line-height: 1; font-weight: 600; font-size: 13px;">
                                                    {{ strtoupper(substr($row->nama_pengguna, 0, 1)) }}
                                                </span>
                                            @endif
                                        </td>
                                        <td>{{ $row->nama_pengguna }}</td>
                                        <td>{{ $row->username }}</td>
                                        <td>{{ $row->email ?? '-' }}</td>
                                        <td>{{ $row->no_hp ?? '-' }}</td>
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
