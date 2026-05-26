{{-- resources/views/vendor/nfc/scan.blade.php --}}

@extends('layouts.app')

@section('content')
<div class="page-header">
    <h3 class="page-title">
        <span class="page-title-icon bg-gradient-warning text-white me-2">
            <i class="mdi mdi-nfc"></i>
        </span> Scan NFC Staff
    </h3>
    <nav aria-label="breadcrumb">
        <ul class="breadcrumb">
            <li class="breadcrumb-item active" aria-current="page">
                <span class="badge badge-warning">Mode Vendor</span>
            </li>
        </ul>
    </nav>
</div>

{{-- Alert Info --}}
<div class="alert alert-info alert-dismissible fade show" role="alert">
    <i class="mdi mdi-information btn-icon-prepend"></i>
    Tempelkan NFC Tag staff ke perangkat untuk mencatat absensi.
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>

<div class="row">
    {{-- KIRI: Scanner --}}
    <div class="col-lg-5 grid-margin stretch-card">
        <div class="card">
            <div class="card-body text-center">
                <h4 class="card-title">NFC Reader</h4>

                <div id="reader-area" class="my-4 p-4 border rounded bg-light">
                    <i class="mdi mdi-nfc-variant" style="font-size: 5rem; color: #ccc;"></i>
                    <p class="text-muted mt-3">Tekan tombol untuk mulai</p>
                </div>

                {{-- Toggle Tipe Log --}}
                <div class="btn-group mb-3" role="group">
                    <input type="radio" class="btn-check" name="tipe_log" id="tipe-masuk" value="masuk" checked>
                    <label class="btn btn-outline-success" for="tipe-masuk">
                        <i class="mdi mdi-login"></i> MASUK
                    </label>
                    <input type="radio" class="btn-check" name="tipe_log" id="tipe-keluar" value="keluar">
                    <label class="btn btn-outline-danger" for="tipe-keluar">
                        <i class="mdi mdi-logout"></i> KELUAR
                    </label>
                </div>

                <br>

                {{-- Tombol Utama --}}
                <button type="button" class="btn btn-gradient-warning btn-lg" id="startNfcBtn">
                    <i class="mdi mdi-nfc-search-variant btn-icon-prepend"></i>
                    Mulai Scan NFC
                </button>
            </div>
        </div>
    </div>

    {{-- KANAN: Hasil Scan --}}
    <div class="col-lg-7 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Hasil Scan</h4>

                {{-- Default State --}}
                <div id="empty-state" class="text-center py-5">
                    <i class="mdi mdi-nfc-off" style="font-size: 4rem; color: #ccc;"></i>
                    <p class="text-muted mt-3">Belum ada hasil scan</p>
                </div>

                {{-- Loading State --}}
                <div id="loading-state" class="text-center py-5" style="display:none;">
                    <div class="spinner-border text-warning mb-3" role="status"></div>
                    <p class="text-muted">Memproses...</p>
                </div>

                {{-- Success Result --}}
                <div id="success-state" style="display:none;">
                    <div class="alert alert-success d-flex align-items-center mb-3">
                        <i class="mdi mdi-check-circle fs-4 me-2"></i>
                        <span id="success-msg">Berhasil!</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th width="40%">Serial Number</th>
                                <td id="res-serial">-</td>
                            </tr>
                            <tr>
                                <th>Nama Pemilik</th>
                                <td id="res-nama">-</td>
                            </tr>
                            <tr>
                                <th>Tipe</th>
                                <td id="res-tipe">-</td>
                            </tr>
                            <tr>
                                <th>Waktu Scan</th>
                                <td id="res-waktu">-</td>
                            </tr>
                        </table>
                    </div>
                    <button type="button" class="btn btn-outline-secondary w-100 mt-3" id="resetBtn">
                        <i class="mdi mdi-refresh"></i> Scan Ulang
                    </button>
                </div>

                {{-- Error Result --}}
                <div id="error-state" style="display:none;">
                    <div class="alert alert-danger d-flex align-items-center mb-3">
                        <i class="mdi mdi-alert-circle fs-4 me-2"></i>
                        <span id="error-msg">Gagal!</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th width="40%">Serial Number</th>
                                <td id="err-serial" class="text-danger">-</td>
                            </tr>
                            <tr>
                                <th>Pesan</th>
                                <td id="err-pesan">-</td>
                            </tr>
                        </table>
                    </div>
                    <button type="button" class="btn btn-outline-secondary w-100 mt-3" id="retryBtn">
                        <i class="mdi mdi-refresh"></i> Scan Ulang
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Recent Scans Card --}}
<div class="row mt-3">
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Scan Terakhir</h4>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Serial Number</th>
                                <th>Nama Pemilik</th>
                                <th>Tipe Log</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentScans as $index => $log)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td><code>{{ $log->nfcTag->serial_number ?? '-' }}</code></td>
                                    <td>{{ $log->nfcTag->nama_pemilik ?? '-' }}</td>
                                    <td>
                                        @if($log->tipe_log == 'masuk')
                                            <span class="badge badge-success">MASUK</span>
                                        @else
                                            <span class="badge badge-danger">KELUAR</span>
                                        @endif
                                    </td>
                                    <td>{{ $log->scanned_at->format('d/m/Y H:i:s') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="mdi mdi-clipboard-text-off" style="font-size: 2rem;"></i>
                                        <p class="mt-2">Belum ada scan terakhir</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const startBtn     = document.getElementById('startNfcBtn');
    const readerArea   = document.getElementById('reader-area');
    const resetBtn     = document.getElementById('resetBtn');
    const retryBtn     = document.getElementById('retryBtn');

    // State containers
    const emptyState   = document.getElementById('empty-state');
    const loadingState  = document.getElementById('loading-state');
    const successState  = document.getElementById('success-state');
    const errorState    = document.getElementById('error-state');

    let ndef = null;
    let isScanning = false;

    function showState(state) {
        emptyState.style.display   = state === 'empty'   ? 'block'  : 'none';
        loadingState.style.display  = state === 'loading' ? 'block'  : 'none';
        successState.style.display  = state === 'success' ? 'block'  : 'none';
        errorState.style.display    = state === 'error'   ? 'block'  : 'none';
    }

    function setReader(msg, icon, color) {
        readerArea.innerHTML =
            '<i class="mdi ' + icon + '" style="font-size:5rem;color:' + color + ';"></i>' +
            '<p class="text-muted mt-3">' + msg + '</p>';
    }

    function playBeep() {
        const audio = new Audio('{{ asset("sounds/notification.mp3") }}');
        audio.currentTime = 0;
        audio.play().catch(() => {});
    }

    function resetAll() {
        showState('empty');
        setReader('Tekan tombol untuk mulai', 'mdi-nfc-variant', '#ccc');
        startBtn.style.display = 'inline-block';
        startBtn.innerHTML = '<i class="mdi mdi-nfc-search-variant btn-icon-prepend"></i> Mulai Scan NFC';
        startBtn.disabled = false;
        if (ndef) { ndef = null; isScanning = false; }
    }

    async function prosesScan(serial, tipeLog) {
        showState('loading');
        setReader('<div class="spinner-border text-warning mb-2"></div><p>Memproses...</p>', '', '');

        try {
            const response = await fetch('{{ route('vendor.nfc.scan.proses') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ serial_number: serial, tipe_log: tipeLog })
            });

            const data = await response.json();

            if (data.status === 'ok') {
                document.getElementById('success-msg').textContent = data.pesan;
                document.getElementById('res-serial').textContent  = data.data.serial;
                document.getElementById('res-nama').textContent    = data.data.nama;
                document.getElementById('res-tipe').textContent    = data.data.tipe;
                document.getElementById('res-waktu').textContent  = data.data.waktu;
                showState('success');
                setReader('<i class="mdi mdi-check-circle text-success" style="font-size:5rem;"></i><p class="text-success mt-3">Scan lagi</p>', '', '');
            } else {
                document.getElementById('error-msg').textContent  = 'Gagal!';
                document.getElementById('err-serial').textContent = serial;
                document.getElementById('err-pesan').textContent = data.pesan;
                showState('error');
                setReader('<i class="mdi mdi-alert-circle text-danger" style="font-size:5rem;"></i><p class="text-danger mt-3">Coba lagi</p>', '', '');
            }
        } catch (err) {
            document.getElementById('error-msg').textContent  = 'Error!';
            document.getElementById('err-serial').textContent = serial;
            document.getElementById('err-pesan').textContent = 'Gagal mengirim data: ' + err.message;
            showState('error');
            setReader('<i class="mdi mdi-alert-circle text-danger" style="font-size:5rem;"></i><p class="text-danger mt-3">Coba lagi</p>', '', '');
        }
    }

    startBtn.addEventListener('click', async function() {
        if (!('NDEFReader' in window)) {
            alert('Browser tidak mendukung Web NFC. Gunakan Android Chrome.');
            return;
        }

        try {
            ndef = new NDEFReader();
            await ndef.scan();

            isScanning = true;
            startBtn.disabled = true;
            startBtn.innerHTML = '<i class="mdi mdi-loading mdi-spin btn-icon-prepend"></i> Mendeteksi NFC...';
            setReader('<div class="spinner-border text-warning mb-2"></div><p class="text-warning">Mendeteksi NFC...</p>', '', '');

            ndef.onreading = function(event) {
                playBeep();
                const serial  = event.serialNumber;
                const tipeLog = document.querySelector('input[name="tipe_log"]:checked').value;
                prosesScan(serial, tipeLog);
                isScanning = false;
                startBtn.innerHTML = '<i class="mdi mdi-nfc-search-variant btn-icon-prepend"></i> Mulai Scan NFC';
                startBtn.disabled = false;
            };

            ndef.onreadingerror = function() {
                alert('Gagal membaca NFC. Pastikan NFC aktif dan kartu didekatkan.');
                startBtn.innerHTML = '<i class="mdi mdi-nfc-search-variant btn-icon-prepend"></i> Mulai Scan NFC';
                startBtn.disabled = false;
                setReader('<i class="mdi mdi-nfc-variant" style="font-size:5rem;color:#ccc;"></i><p class="text-muted mt-3">Tekan tombol untuk mulai</p>', '', '');
            };
        } catch (error) {
            alert('NFC tidak tersedia: ' + error.message);
            startBtn.innerHTML = '<i class="mdi mdi-nfc-search-variant btn-icon-prepend"></i> Mulai Scan NFC';
            startBtn.disabled = false;
        }
    });

    resetBtn.addEventListener('click', resetAll);
    retryBtn.addEventListener('click', resetAll);
});
</script>
@endpush