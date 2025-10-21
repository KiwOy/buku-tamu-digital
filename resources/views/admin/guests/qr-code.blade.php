@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>QR Code - {{ $guest->nama }}</h2>
        <a href="{{ route('admin.guests.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center p-5">
                    <h4 class="mb-3">{{ $guest->nama }}</h4>
                    <p class="text-muted mb-4">{{ $guest->alamat }}</p>
                    
                    <!-- QR Code Image -->
                    @if(file_exists(public_path($qrCodePath)))
                        <div class="my-4">
                            <img src="{{ asset($qrCodePath) }}" alt="QR Code" class="img-fluid border p-3" style="max-width: 300px;">
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="d-grid gap-2">
                            <a href="{{ asset($qrCodePath) }}" download="qrcode-{{ $guest->nama }}.png" class="btn btn-primary">
                                <i class="bi bi-download me-1"></i> Download QR Code
                            </a>
                            <a href="{{ route('admin.guests.share-whatsapp', $guest->id) }}" class="btn btn-success">
                                <i class="bi bi-whatsapp me-1"></i> Share via WhatsApp
                            </a>
                            <a href="{{ route('admin.guests.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
                            </a>
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            QR Code belum tersedia. Silakan coba lagi.
                        </div>
                        <a href="{{ route('admin.guests.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
