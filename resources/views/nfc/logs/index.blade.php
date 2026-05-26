{{-- resources/views/nfc/logs/index.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="page-header">
    <h3 class="page-title">
        <span class="page-title-icon bg-gradient-primary text-white me-2">
            <i class="mdi mdi-nfc"></i>
        </span> Log Aktivitas NFC
    </h3>
    <nav aria-label="breadcrumb">
        <ul class="breadcrumb">
            <li class="breadcrumb-item active" aria-current="page">
                <span></span>Riwayat scan semua kartu NFC <i class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
            </li>
        </ul>
    </nav>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="mdi mdi-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="row">
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Riwayat Scan NFC</h4>

                {{-- Form Filter --}}
                <form method="GET" action="{{ route('nfc.logs.index') }}" class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label class="form-label">Vendor</label>
                        <select name="vendor_id" class="form-select">
                            <option value="">Semua Vendor</option>
                            @foreach($vendors as $vendor)
                                <option value="{{ $vendor->id }}" {{ request('vendor_id') == $vendor->id ? 'selected' : '' }}>
                                    {{ $vendor->nama_vendor }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Tipe Log</label>
                        <select name="tipe_log" class="form-select">
                            <option value="">Semua</option>
                            <option value="masuk" {{ request('tipe_log') == 'masuk' ? 'selected' : '' }}>Masuk</option>
                            <option value="keluar" {{ request('tipe_log') == 'keluar' ? 'selected' : '' }}>Keluar</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Mulai</label>
                        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Selesai</label>
                        <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                    </div>
                    <div class="col-md-3 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-gradient-primary btn-sm">
                            <i class="mdi mdi-filter"></i> Filter
                        </button>
                        <a href="{{ route('nfc.logs.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="mdi mdi-refresh"></i> Reset
                        </a>
                        <a href="{{ route('nfc.logs.export', request()->query()) }}" class="btn btn-outline-info btn-sm">
                            <i class="mdi mdi-download"></i> Export
                        </a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="bg-light text-center">
                            <tr>
                                <th>No</th>
                                <th>Waktu Scan</th>
                                <th>Serial Number</th>
                                <th>Nama Pemilik</th>
                                <th>Tipe</th>
                                <th>Operator</th>
                                <th>Vendor</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($logs as $index => $log)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td>{{ $log->formatted_scanned_at }}</td>
                                    <td><span class="badge badge-primary">{{ $log->nfcTag->serial_number ?? '-' }}</span></td>
                                    <td class="fw-bold">{{ $log->nfcTag->nama_pemilik ?? '-' }}</td>
                                    <td class="text-center">{!! $log->type_badge !!}</td>
                                    <td>{{ $log->user->name ?? '-' }}</td>
                                    <td>{{ $log->vendor->nama_vendor ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        <i class="mdi mdi-clipboard-text" style="font-size: 3rem;"></i>
                                        <p class="mt-2">Belum ada log aktivitas NFC.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">
                    {{ $logs->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection