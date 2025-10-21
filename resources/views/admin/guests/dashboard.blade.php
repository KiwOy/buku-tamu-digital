@extends('layouts.guest')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header text-center bg-primary text-white">
                <h4>Selamat Datang, {{ $guest->nama }}!</h4>
                <p class="mb-0">Event: {{ $guest->event->nama_event ?? 'Event Default' }}</p>
            </div>
            <div class="card-body text-center">
                @if($guest->status_kehadiran === 'belum_hadir')
                    <div class="mb-4">
                        <i class="fas fa-qrcode fa-3x text-primary mb-3"></i>
                        <p>Silakan klik tombol di bawah untuk konfirmasi kehadiran</p>
                        <button id="scanBtn" class="btn btn-primary btn-lg">Konfirmasi Kehadiran</button>
                    </div>
                @else
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <h5>Kehadiran Sudah Dikonfirmasi!</h5>
                        <p>Waktu konfirmasi: {{ $guest->waktu_scan->format('d/m/Y H:i:s') }}</p>
                        <div class="alert alert-info mt-3">
                            <strong>Selamat datang! Silahkan tunjukkan halaman ini ke meja receptionist untuk mengambil souvenir</strong>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@if($guest->status_kehadiran === 'belum_hadir')
<script>
document.getElementById('scanBtn').addEventListener('click', function() {
    this.disabled = true;
    this.innerHTML = 'Memproses...';
    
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
            alert(data.message);
            location.reload();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        this.disabled = false;
        this.innerHTML = 'Konfirmasi Kehadiran';
        alert('Terjadi kesalahan, silakan coba lagi');
    });
});
</script>
@endif
@endsection