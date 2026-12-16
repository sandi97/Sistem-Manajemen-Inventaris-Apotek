@extends('backend.v_layouts.app')
@section('content')
    <!-- contentAwal -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body border-top">
                    <h5 class="card-title"> {{ $judul }}</h5>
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
    <!-- contentAkhir -->
@endsection
