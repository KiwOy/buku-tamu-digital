@extends('layouts.admin')

@section('title', 'QR Code Tamu')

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
        --bg-warm: #F0E9DF;
        --text-dark: #4A4A4A;
        --shadow-soft: 0 2px 8px rgba(140, 131, 177, 0.12);
    }

    body {
        background-color: var(--bg-warm);
        font-family: 'Montserrat', sans-serif;
        color: var(--text-dark);
    }

    h2, h4, h5 {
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

    .card-header-custom {
        background: linear-gradient(135deg, var(--info-pastel) 0%, #C8E8F0 100%);
        border: none;
        padding: 1.25rem;
        color: white;
    }

    .card-header-custom h5 {
        margin-bottom: 0;
        color: white;
    }

    .qr-container {
        display: inline-block;
        padding: 30px;
        background: white;
        border: 3px solid var(--primary-pastel);
        border-radius: 20px;
        box-shadow: 0 4px 16px rgba(124, 106, 162, 0.15);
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

    .btn-success-custom {
        background: var(--success-pastel);
        color: white;
    }

    .btn-success-custom:hover {
        background: #A0D8B0;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(184, 232, 192, 0.25);
        color: white;
    }

    .btn-warning-custom {
        background: var(--warning-pastel);
        color: var(--text-dark);
    }

    .btn-warning-custom:hover {
        background: #FFDAA0;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 229, 180, 0.25);
    }

    .btn-secondary-custom {
        background: #E8E8E8;
        color: var(--text-dark);
    }

    .btn-secondary-custom:hover {
        background: #D0D0D0;
        transform: translateY(-2px);
    }

    .detail-table {
        font-size: 0.95rem;
    }

    .detail-table td {
        padding: 1rem 0.5rem;
        border-bottom: 1px solid #F0F0F0;
    }

    .detail-table tr:last-child td {
        border-bottom: none;
    }

    .badge-custom {
        font-family: 'Montserrat', sans-serif;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-weight: 500;
    }

    .badge-success-custom {
        background-color: var(--success-pastel);
        color: white;
    }

    .badge-secondary-custom {
        background-color: #E8E8E8;
        color: var(--text-dark);
    }

    .badge-info-custom {
        background-color: var(--info-pastel);
        color: white;
    }

    .alert-elegant {
        border-radius: 15px;
        border: none;
    }

    @media (max-width: 768px) {
        .page-header h2 {
            font-size: 1.6rem;
        }

        .btn-custom {
            padding: 0.7rem 1.5rem;
            font-size: 0.9rem;
        }

        .qr-container {
            padding: 20px;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="mb-3 mb-md-0">
            <h2 class="mb-1"><i class="fas fa-qrcode me-2"></i>QR Code Tamu</h2>
            <p class="text-muted mb-0">Undangan digital untuk: <strong>{{ $guest->nama }}</strong></p>
        </div>
        <a href="{{ route('admin.guests.index') }}" class="btn btn-custom btn-secondary-custom">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="row justify-content-center g-4">
        {{-- QR Code Card --}}
        <div class="col-lg-6">
            <div class="card-elegant">
                <div class="card-body text-center p-4 p-md-5">
                    <div class="mb-4">
                        <h4 class="mb-2" style="color: var(--primary-pastel);">{{ $guest->nama }}</h4>
                        <p class="text-muted mb-1"><i class="fas fa-map-marker-alt me-1"></i>{{ $guest->alamat }}</p>
                        <p class="text-muted mb-0"><i class="fas fa-phone me-1"></i>{{ $guest->nomor_kontak }}</p>
                    </div>

                    @if(isset($qrCodeExists) && $qrCodeExists)
                    <div class="my-4">
                        <div class="qr-container">
                            <img src="{{ asset($qrCodePath) }}?v={{ time() }}" 
                                 alt="QR Code {{ $guest->nama }}" 
                                 class="img-fluid" 
                                 style="max-width: 280px; display: block;">
                        </div>
                    </div>

                    <div class="d-grid gap-3 mt-4">
                        <a href="{{ asset($qrCodePath) }}" 
                           download="QR_{{ str_replace(' ', '_', $guest->nama) }}.png" 
                           class="btn btn-custom btn-primary-custom">
                            <i class="fas fa-download me-2"></i>Download QR Code
                        </a>
                        <a href="{{ route('admin.guests.share-whatsapp', $guest->id) }}" 
                           class="btn btn-custom btn-success-custom"
                           target="_blank">
                            <i class="fab fa-whatsapp me-2"></i>Share via WhatsApp
                        </a>
                    </div>
                    @else
                    <div class="alert alert-warning alert-elegant my-4">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        QR Code sedang di-generate. Mohon refresh halaman ini.
                    </div>
                    <button onclick="window.location.reload();" class="btn btn-custom btn-primary-custom w-100">
                        <i class="fas fa-sync-alt me-2"></i>Refresh Halaman
                    </button>
                    @endif
                </div>
            </div>
        </div>

        {{-- Detail Card --}}
        <div class="col-lg-6">
            <div class="card-elegant mb-4">
                <div class="card-header-custom">
                    <h5>
                        <i class="fas fa-user-circle me-2"></i>Detail Tamu
                    </h5>
                </div>
                <div class="card-body p-4">
                    <table class="table detail-table table-borderless mb-0">
                        <tr>
                            <td width="40%" class="text-muted fw-semibold">Nama Lengkap</td>
                            <td>{{ $guest->nama }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-semibold">Event</td>
                            <td>
                                <span class="badge badge-custom badge-info-custom">
                                    {{ $guest->event->nama_event }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-semibold">Nomor Kontak</td>
                            <td>{{ $guest->nomor_kontak }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-semibold">Alamat</td>
                            <td>{{ $guest->alamat }}</td>
                        </tr>
                        <tr>
                            <td class="text-muted fw-semibold">Status Kehadiran</td>
                            <td>
                                @if($guest->status_kehadiran === 'hadir')
                                    <span class="badge badge-custom badge-success-custom">
                                        <i class="fas fa-check me-1"></i>Sudah Hadir
                                    </span>
                                @else
                                    <span class="badge badge-custom badge-secondary-custom">
                                        <i class="fas fa-clock me-1"></i>Belum Hadir
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @if($guest->waktu_scan)
                        <tr>
                            <td class="text-muted fw-semibold">Waktu Check-in</td>
                            <td>
                                <i class="fas fa-calendar-check me-1" style="color: var(--success-pastel);"></i>
                                {{ $guest->waktu_scan->format('d M Y, H:i') }} WIB
                            </td>
                        </tr>
                        @endif
                        <tr>
                            <td class="text-muted fw-semibold">Dashboard Tamu</td>
                            <td>
                                <a href="{{ route('guest.dashboard', $guest->qr_code) }}" 
                                   target="_blank" 
                                   class="btn btn-sm"
                                   style="background-color: var(--primary-pastel); color: white; border-radius: 20px; padding: 0.4rem 1rem; font-weight: 500;">
                                    <i class="fas fa-external-link-alt me-1"></i>Buka Dashboard
                                </a>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            {{-- Actions --}}
            <div class="d-grid gap-3">
                <a href="{{ route('admin.guests.edit', $guest) }}" class="btn btn-custom btn-warning-custom">
                    <i class="fas fa-edit me-2"></i>Edit Data Tamu
                </a>
                <a href="{{ route('admin.guests.index') }}" class="btn btn-custom btn-secondary-custom">
                    <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
