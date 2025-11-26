@extends('layouts.admin')

@section('title', 'QR Scanner - Check-in Tamu')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">

<style>
    :root {
        --primary-pastel: #7C6AA2;
        --secondary-pastel: #F7CAC9;
        --success-pastel: #B8E8C0;
        --warning-pastel: #FFE5B4;
        --info-pastel: #B0E0E6;
        --danger-pastel: #FFB4B4;
        --bg-warm: #F0E9DF;
        --text-dark: #4A4A4A;
        --shadow-soft: 0 2px 8px rgba(140, 131, 177, 0.12);
    }

    body {
        background-color: var(--bg-warm);
        font-family: 'Montserrat', sans-serif;
        color: var(--text-dark);
    }

    h2, h3, h5 {
        font-family: 'Playfair Display', serif;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .page-header h2 {
        color: var(--primary-pastel);
        font-size: 2.2rem;
    }

    .card-elegant {
        background: #FFF8E7;
        border: none;
        border-radius: 20px;
        box-shadow: var(--shadow-soft);
        overflow: hidden;
    }

    #qr-reader {
        min-height: 350px;
        border-radius: 15px !important;
        overflow: hidden;
        background: white;
        border: 3px solid var(--primary-pastel);
    }

    #qr-reader video {
        border-radius: 15px !important;
    }

    .scanner-status {
        border-radius: 12px;
        border: none;
        padding: 1.25rem;
        border-left: 4px solid currentColor;
    }

    .result-card {
        border-radius: 20px;
        background: linear-gradient(135deg, var(--success-pastel) 0%, #C8F0D0 100%);
        box-shadow: 0 4px 16px rgba(184, 232, 192, 0.25);
        padding: 2rem;
    }

    .result-card.warning {
        background: linear-gradient(135deg, var(--warning-pastel) 0%, #FFEDC0 100%);
        box-shadow: 0 4px 16px rgba(255, 229, 180, 0.25);
    }

    .info-box {
        background: rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(10px);
        border-radius: 12px;
        padding: 1.25rem;
        border: 2px solid rgba(255, 255, 255, 0.4);
    }

    .btn-custom {
        font-family: 'Montserrat', sans-serif;
        font-weight: 500;
        padding: 0.85rem 2rem;
        border-radius: 50px;
        border: none;
        transition: all 0.3s ease;
    }

    .btn-primary-custom {
        background: var(--primary-pastel);
        color: white;
    }

    .btn-primary-custom:hover {
        background: #6A5989;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(124, 106, 162, 0.25);
        color: white;
    }

    .btn-danger-custom {
        background: var(--danger-pastel);
        color: white;
    }

    .btn-danger-custom:hover {
        background: #FF9A9A;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 180, 180, 0.25);
        color: white;
    }

    .btn-secondary-custom {
        background: #E8E8E8;
        color: var(--text-dark);
    }

    .btn-secondary-custom:hover {
        background: #D0D0D0;
        transform: translateY(-2px);
    }

    .stats-box {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        transition: transform 0.3s ease;
        box-shadow: var(--shadow-soft);
    }

    .stats-box:hover {
        transform: translateY(-5px);
    }

    .stats-box.success-style {
        border-left: 4px solid var(--success-pastel);
    }

    .stats-box.warning-style {
        border-left: 4px solid var(--warning-pastel);
    }

    .stats-box.info-style {
        border-left: 4px solid var(--info-pastel);
    }

    @media (max-width: 768px) {
        .page-header h2 {
            font-size: 1.6rem;
        }

        #qr-reader {
            min-height: 250px;
        }

        .btn-custom {
            padding: 0.7rem 1.5rem;
            font-size: 0.9rem;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">
            
            {{-- Header --}}
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
                <div class="mb-3 mb-md-0">
                    <h2 class="mb-1">
                        <i class="fas fa-qrcode me-2"></i>QR Scanner
                    </h2>
                    <p class="text-muted mb-0">Scan QR Code tamu untuk konfirmasi kehadiran otomatis</p>
                </div>
                <a href="{{ route('admin.guests.index') }}" class="btn btn-custom btn-secondary-custom">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>

            {{-- Scanner Card --}}
            <div class="card-elegant mb-4">
                <div class="card-body p-4 p-md-5">
                    
                    {{-- Scanner Area --}}
                    <div id="scanner-container" class="mb-4">
                        <div id="qr-reader"></div>
                    </div>

                    {{-- Status Area --}}
                    <div id="scan-status" class="alert scanner-status alert-info d-flex align-items-center" role="alert">
                        <i class="fas fa-info-circle me-3 fs-4"></i>
                        <div>
                            <strong>Siap untuk scan.</strong>
                            <span class="d-block small mt-1">Arahkan QR Code ke kamera untuk check-in otomatis.</span>
                        </div>
                    </div>

                    {{-- Result Area --}}
                    <div id="result-container" style="display: none;">
                        <div class="result-card">
                            <div class="text-center mb-4">
                                <div id="result-icon" class="mb-3">
                                    <i class="fas fa-check-circle text-white" style="font-size: 4.5rem;"></i>
                                </div>
                                <h3 id="result-title" class="mb-2 text-white">Check-in Berhasil!</h3>
                                <h4 id="guest-name" class="mb-0 fw-bold text-white">-</h4>
                            </div>
                            
                            <div class="row g-3 mt-2">
                                <div class="col-md-4">
                                    <div class="info-box">
                                        <small class="d-block mb-1 text-white opacity-75">Event</small>
                                        <p id="guest-event" class="mb-0 text-white"><strong>-</strong></p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-box">
                                        <small class="d-block mb-1 text-white opacity-75">Alamat</small>
                                        <p id="guest-address" class="mb-0 text-white"><strong>-</strong></p>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-box">
                                        <small class="d-block mb-1 text-white opacity-75">Waktu Check-in</small>
                                        <p id="guest-time" class="mb-0 text-white"><strong>-</strong></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Controls --}}
                    <div class="d-grid gap-3 mt-4">
                        <button id="start-scan-btn" class="btn btn-custom btn-primary-custom" onclick="startScanner()">
                            <i class="fas fa-camera me-2"></i>Mulai Scan
                        </button>
                        <button id="stop-scan-btn" class="btn btn-custom btn-danger-custom" onclick="stopScanner()" style="display: none;">
                            <i class="fas fa-stop-circle me-2"></i>Stop Scanner
                        </button>
                    </div>
                </div>
            </div>

            {{-- Statistics Card --}}
            <div class="card-elegant">
                <div class="card-body p-4">
                    <h5 class="card-title mb-4" style="color: var(--primary-pastel);">
                        <i class="fas fa-chart-line me-2"></i>
                        Statistik Kehadiran Hari Ini
                    </h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="stats-box success-style">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h3 class="mb-1 fw-bold" style="color: var(--success-pastel);" id="stat-hadir" data-value="{{ $stats['hadir'] ?? 0 }}">
                                            {{ $stats['hadir'] ?? 0 }}
                                        </h3>
                                        <small class="text-muted">Hadir</small>
                                    </div>
                                    <i class="fas fa-check-circle" style="font-size: 2rem; color: var(--success-pastel);"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stats-box warning-style">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h3 class="mb-1 fw-bold" style="color: var(--warning-pastel);" id="stat-belum" data-value="{{ $stats['belum_hadir'] ?? 0 }}">
                                            {{ $stats['belum_hadir'] ?? 0 }}
                                        </h3>
                                        <small class="text-muted">Belum Hadir</small>
                                    </div>
                                    <i class="fas fa-clock" style="font-size: 2rem; color: var(--warning-pastel);"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stats-box info-style">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h3 class="mb-1 fw-bold" style="color: var(--info-pastel);" id="stat-total" data-value="{{ $stats['total'] ?? 0 }}">
                                            {{ $stats['total'] ?? 0 }}
                                        </h3>
                                        <small class="text-muted">Total Tamu</small>
                                    </div>
                                    <i class="fas fa-users" style="font-size: 2rem; color: var(--info-pastel);"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- HTML5 QR Code Library --}}
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script>
let html5QrCode = null;
let isScanning = false;
let lastScannedCode = null;
let scanCooldown = false;

const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

console.log('=== QR Scanner Loaded ===');

function startScanner() {
    console.log('Starting scanner...');
    
    const config = {
        fps: 10,
        qrbox: { width: 280, height: 280 },
        aspectRatio: 1.0,
        disableFlip: false
    };

    html5QrCode = new Html5Qrcode("qr-reader");

    html5QrCode.start(
        { facingMode: "environment" },
        config,
        onScanSuccess,
        onScanError
    ).then(() => {
        isScanning = true;
        document.getElementById('start-scan-btn').style.display = 'none';
        document.getElementById('stop-scan-btn').style.display = 'block';
        updateStatus('success', '<strong>✅ Scanner aktif!</strong> Arahkan QR Code ke kamera.');
    }).catch(err => {
        console.error('Error:', err);
        let errorMsg = '<strong>Gagal mengakses kamera.</strong><br>';
        
        if (err.name === 'NotAllowedError') {
            errorMsg += 'Izinkan akses kamera di browser Anda.';
        } else if (err.name === 'NotFoundError') {
            errorMsg += 'Kamera tidak ditemukan.';
        } else {
            errorMsg += 'Gunakan browser Chrome/Firefox.';
        }
        
        updateStatus('danger', errorMsg);
    });
}

function stopScanner() {
    if (html5QrCode && isScanning) {
        html5QrCode.stop().then(() => {
            isScanning = false;
            scanCooldown = false;
            lastScannedCode = null;
            document.getElementById('start-scan-btn').style.display = 'block';
            document.getElementById('stop-scan-btn').style.display = 'none';
            updateStatus('secondary', '<strong>Scanner dihentikan.</strong> Klik "Mulai Scan" untuk memulai kembali.');
        });
    }
}

function onScanSuccess(decodedText, decodedResult) {
    if (scanCooldown || decodedText === lastScannedCode) {
        return;
    }
    
    console.log('QR Detected:', decodedText);
    
    lastScannedCode = decodedText;
    scanCooldown = true;
    
    if (isScanning) {
        stopScanner();
    }
    
    verifyQrCode(decodedText);
    
    setTimeout(() => {
        scanCooldown = false;
    }, 3000);
}

function onScanError(errorMessage) {
    // Ignore scan errors
}

function verifyQrCode(qrCode) {
    updateStatus('warning', '<i class="spinner-border spinner-border-sm me-2"></i><strong>Memverifikasi...</strong>');
    
    fetch('{{ route("admin.scanner.verify") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        },
        body: JSON.stringify({ qr_code: qrCode })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showResult('success', data.data);
            updateStatistics();
        } else if (data.already_present) {
            showResult('warning', data.data, 'Sudah Check-in');
        } else {
            updateStatus('danger', '<strong>QR Code tidak valid.</strong>');
            setTimeout(startScanner, 3000);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        updateStatus('danger', '<strong>Terjadi kesalahan.</strong>');
        setTimeout(startScanner, 3000);
    });
}

function showResult(type, data, customTitle = null) {
    const resultContainer = document.getElementById('result-container');
    const resultCard = resultContainer.querySelector('.result-card');
    
    if (type === 'success') {
        resultCard.className = 'result-card';
        document.getElementById('result-icon').innerHTML = '<i class="fas fa-check-circle text-white" style="font-size: 4.5rem;"></i>';
        document.getElementById('result-title').textContent = customTitle || 'Check-in Berhasil!';
    } else {
        resultCard.className = 'result-card warning';
        document.getElementById('result-icon').innerHTML = '<i class="fas fa-exclamation-circle text-white" style="font-size: 4.5rem;"></i>';
        document.getElementById('result-title').textContent = customTitle || 'Perhatian';
    }
    
    document.getElementById('guest-name').textContent = data.nama || '-';
    document.getElementById('guest-event').innerHTML = '<strong>' + (data.event || '-') + '</strong>';
    document.getElementById('guest-address').innerHTML = '<strong>' + (data.alamat || '-') + '</strong>';
    document.getElementById('guest-time').innerHTML = '<strong>' + (data.waktu_scan || '-') + '</strong>';
    
    document.getElementById('scan-status').style.display = 'none';
    resultContainer.style.display = 'block';
    
    setTimeout(() => {
        resultContainer.style.display = 'none';
        document.getElementById('scan-status').style.display = 'flex';
        lastScannedCode = null;
        startScanner();
    }, 4000);
}

function updateStatus(type, message) {
    const statusEl = document.getElementById('scan-status');
    statusEl.className = `alert scanner-status alert-${type} d-flex align-items-center`;
    statusEl.innerHTML = '<i class="fas fa-info-circle me-3 fs-4"></i><div>' + message + '</div>';
}

function updateStatistics() {
    const hadirEl = document.getElementById('stat-hadir');
    const belumEl = document.getElementById('stat-belum');
    
    const newHadir = parseInt(hadirEl.dataset.value) + 1;
    const newBelum = Math.max(0, parseInt(belumEl.dataset.value) - 1);
    
    hadirEl.dataset.value = newHadir;
    hadirEl.textContent = newHadir;
    
    belumEl.dataset.value = newBelum;
    belumEl.textContent = newBelum;
}
</script>
@endsection
