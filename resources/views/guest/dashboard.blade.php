@extends('layouts.guest')

@section('content')
<div class="guest-card">
    <div class="card-header">
        <h1 class="welcome-title">Selamat Datang, {{ $guest->nama }}!</h1>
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
                <h2 class="success-title">Kehadiran Terkonfirmasi!</h2>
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
            setTimeout(() => {
                location.reload();
            }, 1000);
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
