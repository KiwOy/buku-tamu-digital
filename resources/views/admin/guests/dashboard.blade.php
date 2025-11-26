@extends('layouts.guest')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">

<style>
    :root {
        --primary-pastel: #7C6AA2;
        --secondary-pastel: #F7CAC9;
        --success-pastel: #B8E8C0;
        --accent-pastel: #FFE5B4;
        --bg-warm: #F0E9DF;
        --text-dark: #4A4A4A;
        --shadow-soft: 0 2px 8px rgba(140, 131, 177, 0.12);
    }

    body {
        background-color: var(--bg-warm);
        font-family: 'Montserrat', sans-serif;
        color: var(--text-dark);
    }

    h1, h2, h3, h4 {
        font-family: 'Playfair Display', serif;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .card-elegant {
        background: #FFF8E7;
        border: none;
        border-radius: 20px;
        box-shadow: var(--shadow-soft);
        overflow: hidden;
    }

    .card-header-elegant {
        background: linear-gradient(135deg, var(--primary-pastel) 0%, #9B89C0 100%);
        color: white;
        padding: 2rem;
        text-align: center;
        border: none;
    }

    .card-header-elegant h4 {
        font-size: 1.8rem;
        margin-bottom: 0.5rem;
        color: white;
    }

    .card-header-elegant p {
        font-size: 1.1rem;
        opacity: 0.95;
    }

    .btn-custom {
        font-family: 'Montserrat', sans-serif;
        font-weight: 500;
        padding: 0.85rem 2.5rem;
        border-radius: 50px;
        border: none;
        transition: all 0.3s ease;
        font-size: 1.05rem;
    }

    .btn-primary-custom {
        background: var(--primary-pastel);
        color: white;
    }

    .btn-primary-custom:hover {
        background: #6A5989;
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(124, 106, 162, 0.3);
    }

    .btn-primary-custom:disabled {
        background: #C0C0C0;
        transform: none;
        cursor: not-allowed;
    }

    .alert-elegant {
        border-radius: 15px;
        border: none;
        padding: 1.5rem;
        box-shadow: var(--shadow-soft);
    }

    .alert-success-elegant {
        background: linear-gradient(135deg, var(--success-pastel) 0%, #C8F0D0 100%);
        color: white;
    }

    .alert-info-elegant {
        background: linear-gradient(135deg, var(--accent-pastel) 0%, #FFEDC0 100%);
        color: var(--text-dark);
        border-left: 4px solid var(--primary-pastel);
    }

    .icon-large {
        font-size: 4rem;
        margin-bottom: 1rem;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    .welcome-section {
        padding: 2rem;
        text-align: center;
    }

    .success-section {
        padding: 2rem;
    }

    @media (max-width: 768px) {
        .card-header-elegant h4 {
            font-size: 1.4rem;
        }
        
        .card-header-elegant p {
            font-size: 0.95rem;
        }

        .btn-custom {
            padding: 0.7rem 2rem;
            font-size: 0.95rem;
        }
    }
</style>
@endpush

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-8">
            <div class="card-elegant">
                <div class="card-header-elegant">
                    <h4>Selamat Datang, {{ $guest->nama }}!</h4>
                    <p class="mb-0">Event: {{ $guest->event->nama_event ?? 'Event Default' }}</p>
                </div>
                
                <div class="card-body">
                    @if($guest->status_kehadiran === 'belum_hadir')
                        <div class="welcome-section">
                            <i class="fas fa-qrcode icon-large" style="color: var(--primary-pastel);"></i>
                            <h5 class="mb-3" style="color: var(--text-dark);">Konfirmasi Kehadiran Anda</h5>
                            <p class="text-muted mb-4">Silakan klik tombol di bawah untuk mengonfirmasi kehadiran Anda di acara ini</p>
                            <button id="scanBtn" class="btn btn-custom btn-primary-custom">
                                <i class="fas fa-check-circle me-2"></i>Konfirmasi Kehadiran
                            </button>
                        </div>
                    @else
                        <div class="success-section">
                            <div class="alert alert-elegant alert-success-elegant text-center">
                                <i class="fas fa-check-circle icon-large"></i>
                                <h5 class="mb-2">Kehadiran Sudah Dikonfirmasi!</h5>
                                <p class="mb-0">Waktu konfirmasi: <strong>{{ $guest->waktu_scan->format('d/m/Y H:i:s') }}</strong></p>
                            </div>
                            
                            <div class="alert alert-elegant alert-info-elegant mt-4">
                                <i class="fas fa-gift me-2"></i>
                                <strong>Selamat datang!</strong> Silahkan tunjukkan halaman ini ke meja receptionist untuk mengambil souvenir
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@if($guest->status_kehadiran === 'belum_hadir')
<script>
document.getElementById('scanBtn').addEventListener('click', function() {
    this.disabled = true;
    this.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
    
    fetch('{{ route("guest.scan", $guest->qr_code) }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success message
            const btn = document.getElementById('scanBtn');
            btn.innerHTML = '<i class="fas fa-check me-2"></i>' + data.message;
            btn.style.background = 'var(--success-pastel)';
            
            // Reload after 1.5 seconds
            setTimeout(() => {
                location.reload();
            }, 1500);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        const btn = document.getElementById('scanBtn');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-check-circle me-2"></i>Konfirmasi Kehadiran';
        alert('Terjadi kesalahan, silakan coba lagi');
    });
});
</script>
@endif
@endsection
