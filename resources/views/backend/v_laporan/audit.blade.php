@extends('backend.v_layouts.app')
@section('content')
    <div class="card">
        <div class="card-body">
            <h4 class="card-title">{{ $judul }} <small class="text-muted">— hanya baca</small></h4>
            <form method="get" action="{{ route('backend.audit.index') }}" class="form-row align-items-end mb-4">
                <div class="form-group col-md-2">
                    <label for="dari">Dari tanggal</label>
                    <input id="dari" type="date" name="dari" value="{{ $filters['dari'] ?? '' }}" class="form-control">
                </div>
                <div class="form-group col-md-2">
                    <label for="sampai">Sampai tanggal</label>
                    <input id="sampai" type="date" name="sampai" value="{{ $filters['sampai'] ?? '' }}" class="form-control">
                </div>
                <div class="form-group col-md-2">
                    <label for="objek">Objek</label>
                    <input id="objek" name="objek" value="{{ $filters['objek'] ?? '' }}" maxlength="50" class="form-control">
                </div>
                <div class="form-group col-md-2">
                    <label for="tindakan">Tindakan</label>
                    <input id="tindakan" name="tindakan" value="{{ $filters['tindakan'] ?? '' }}" maxlength="30" class="form-control">
                </div>
                <div class="form-group col-md-2">
                    <label for="q">Pencarian</label>
                    <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" class="form-control">
                </div>
                <div class="form-group col-md-2">
                    <button class="btn btn-primary" type="submit">Filter</button>
                    <a href="{{ route('backend.audit.index') }}" class="btn btn-secondary">Reset</a>
                </div>
            </form>
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead><tr><th>Waktu</th><th>Pengguna</th><th>Tindakan</th><th>Objek</th><th>Hasil</th></tr></thead>
                    <tbody>
                        @forelse ($transactions as $log)
                            <tr>
                                <td>{{ $log->waktu?->format('d-m-Y H:i:s') }}</td>
                                <td>{{ $log->pengguna?->nama_pengguna ?? 'Sistem' }}</td>
                                <td>{{ $log->tindakan }}</td>
                                <td>{{ $log->objek }}</td>
                                <td>{{ ucfirst($log->hasil) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center">Tidak ada aktivitas pada filter ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $transactions->links() }}
        </div>
    </div>
@endsection
