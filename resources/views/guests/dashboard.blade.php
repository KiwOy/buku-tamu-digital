@extends('layouts.guest')

@section('content')
<style>
    :root {
        --primary-pastel: #7C6AA2;
        --secondary-pastel: #F7CAC9;
        --success-pastel: #B8E8C0;
        --warning-pastel: #FFE5B4;
        --info-pastel: #B0E0E6;
        --bg-warm: #F0E9DF;
        --text-dark: #4A4A4A;
        --shadow-soft: 0 2px 8px rgba(140, 131, 177, 0.12);
    }

    body {
        background: linear-gradient(135deg, var(--bg-warm) 0%, #E8DFD0 100%);
        font-family: 'Montserrat', sans-serif;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        position: relative;
        overflow-x: hidden;
    }

    body::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle, rgba(124, 106, 162, 0.1) 0%, transparent 70%);
        animation: float 20s infinite ease-in-out;
    }

    body::after {
        content: '';
        position: absolute;
        bottom: -50%;
        left: -50%;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle, rgba(247, 202, 201, 0.15) 0%, transparent 70%);
        animation: float 25s infinite ease-in-out reverse;
    }

    @keyframes float {
        0%, 100% { transform: translate(0, 0) rotate(0deg); }
        33% { transform: translate(30px, -30px) rotate(5deg); }
        66% { transform: translate(-20px, 20px) rotate(-5deg); }
    }

    .guest-card {
        background: #FFF8E7;
        border-radius: 24px;
        box-shadow: 0 8px 32px rgba(124, 106, 162, 0.2);
        max-width: 600px;
        width: 100%;
        overflow: hidden;
        position: relative;
        z-index: 10;
        animation: fadeInUp 0.6s ease-out;
    }

    .guest-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 6px;
        background: linear-gradient(90deg, var(--primary-pastel) 0%, var(--secondary-pastel) 100%);
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .card-header {
        background: linear-gradient(135deg, var(--primary-pastel) 0%, #9B89C0 100%);
        color: white;
        padding: 2.5rem 2rem;
        text-align: center;
    }

    .welcome-title {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
        letter-spacing: 0.5px;
    }

    .event-name {
        font-size: 1.1rem;
        font-weight: 500;
        margin: 0;
        opacity: 0.95;
    }

    .card-body {
        padding: 3rem 2rem;
    }

    .status-pending {
        text-align: center;
    }

    .qr-icon {
        width: 100px;
        height: 100px;
        margin: 0 auto 1.5rem;
        background: linear-gradient(135deg, var(--warning-pastel) 0%, #FFEDC0 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: pulse 2s infinite;
    }

    .qr-icon i {
        font-size: 3rem;
        color: white;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.05); }
    }

    .status-text {
        font-size: 1.1rem;
        color: var(--text-dark);
        margin-bottom: 2rem;
        line-height: 1.6;
    }

    .confirm-btn {
        background: var(--primary-pastel);
        color: white;
        border: none;
        padding: 1rem 3rem;
        border-radius: 50px;
        font-size: 1.1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        font-family: 'Montserrat', sans-serif;
    }

    .confirm-btn:hover:not(:disabled) {
        background: #6A5989;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(124, 106, 162, 0.3);
    }

    .confirm-btn:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }

    .status-confirmed {
        text-align: center;
    }

    .success-icon {
        width: 100px;
        height: 100px;
        margin: 0 auto 1.5rem;
        background: linear-gradient(135deg, var(--success-pastel) 0%, #C8F0D0 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: successBounce 0.6s ease-out;
    }

    .success-icon i {
        font-size: 3.5rem;
        color: white;
    }

    @keyframes successBounce {
        0% { transform: scale(0); }
        50% { transform: scale(1.1); }
        100% { transform: scale(1); }
    }

    .success-title {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        font-weight: 700;
        color: var(--primary-pastel);
        margin-bottom: 1rem;
    }

    .confirmation-time {
        font-size: 1.1rem;
        color: var(--text-dark);
        margin-bottom: 2rem;
        font-weight: 500;
    }

    .instruction-box {
        background: linear-gradient(135deg, var(--info-pastel) 0%, #C8E8F0 100%);
        padding: 1.5rem;
        border-radius: 16px;
        margin-top: 2rem;
    }

    .instruction-text {
        font-size: 1.1rem;
        color: white;
        margin: 0;
        line-height: 1.6;
    }

    @media (max-width: 576px) {
        .card-header {
            padding: 2rem 1.5rem;
        }

        .welcome-title {
            font-size: 1.6rem;
        }

        .event-name {
            font-size: 1rem;
        }

        .card-body {
            padding: 2rem 1.5rem;
        }

        .qr-icon, .success-icon {
            width: 80px;
            height: 80px;
        }

        .qr-icon i {
            font-size: 2.5rem;
        }

        .success-icon i {
            font-size: 3rem;
        }

        .status-text, .confirmation-time, .instruction-text {
            font-size: 1rem;
        }

        .success-title {
            font-size: 1.6rem;
        }

        .confirm-btn {
            padding: 0.9rem 2rem;
            font-size: 1rem;
        }
    }
</style>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<div class="guest-card">
    <div class="card-header">
        <h1 class="welcome-title">Selamat Datang, {{ $guest->nama }}! 👋</h1>
        <p class="event-name">{{ $guest->event->nama_event ?? 'Event Default' }}</p>
    </div>
    
    <div class="card-body">
        @if($guest->status_kehadiran === 'belum_hadir')
            <div class="status-pending">
                <div class="qr-icon">
                    <i class="fas fa-qrcode"></i>
                </div>
                <p class="status-text">Silakan konfirmasi kehadiran Anda dengan menekan tombol di bawah ini</p>
                <button id="scanBtn" class="confirm-btn">
                    <i class="fas fa-check-circle me-2"></i>Konfirmasi Kehadiran
                </button>
            </div>
        @else
            <div class="status-confirmed">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2 class="success-title">Kehadiran Terkonfirmasi! ✓</h2>
                <p class="confirmation-time">
                    <i class="fas fa-clock me-2"></i>
                    {{ $guest->waktu_scan->format('d F Y, H:i') }} WIB
                </p>
                
                <div class="instruction-box">
                    <p class="instruction-text">
                        <i class="fas fa-gift me-2"></i>
                        <strong>Silahkan tunjukkan halaman ini ke meja receptionist untuk mengambil souvenir</strong>
                    </p>
                </div>
            </div>
        @endif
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
            // Smooth transition effect
            this.innerHTML = '<i class="fas fa-check-circle me-2"></i>Berhasil!';
            setTimeout(() => {
                location.reload();
            }, 800);
        } else {
            throw new Error('Konfirmasi gagal');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        this.disabled = false;
        this.innerHTML = '<i class="fas fa-check-circle me-2"></i>Konfirmasi Kehadiran';
        alert('Terjadi kesalahan, silakan coba lagi');
    });
});
</script>
@endif
@endsection
