@extends('layouts.client')

@section('title', 'Detail Tamu')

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

    h2, h5, h6 {
        font-family: 'Playfair Display', serif;
        font-weight: 600;
        color: var(--primary-pastel);
        letter-spacing: 0.5px;
    }

    .page-header h2 {
        font-size: 2.2rem;
        margin-bottom: 0.5rem;
    }

    .card-elegant {
        background: #FFF8E7;
        border: none;
        border-radius: 16px;
        box-shadow: var(--shadow-soft);
    }

    .table-detail {
        font-size: 0.95rem;
    }

    .table-detail th {
        color: var(--primary-pastel);
        font-weight: 600;
        padding: 0.75rem 0;
    }

    .table-detail td {
        padding: 0.75rem 0;
    }

    .badge-custom {
        font-family: 'Montserrat', sans-serif;
        font-weight: 500;
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
    }

    .badge-primary-custom {
        background-color: var(--primary-pastel);
        color: white;
    }

    .badge-success-custom {
        background-color: var(--success-pastel);
        color: white;
    }

    .badge-secondary-custom {
        background-color: #E8E8E8;
        color: var(--text-dark);
    }

    .btn-custom {
        font-family: 'Montserrat', sans-serif;
        font-weight: 500;
        padding: 0.7rem 2rem;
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

    .btn-warning-custom {
        background: var(--warning-pastel);
        color: var(--text-dark);
    }

    .btn-warning-custom:hover {
        background: #FFDA94;
        transform: translateY(-2px);
    }

    .btn-danger-custom {
        background: #FFB4B4;
        color: white;
    }

    .btn-danger-custom:hover {
        background: #FF9494;
        transform: translateY(-2px);
    }

    .btn-success-custom {
        background: var(--success-pastel);
        color: white;
    }

    .btn-success-custom:hover {
        background: #A0D8B0;
        transform: translateY(-2px);
    }

    .btn-secondary-custom {
        background: #E8E8E8;
        color: var(--text-dark);
    }

    .btn-secondary-custom:hover {
        background: #D0D0D0;
        transform: translateY(-2px);
    }

    .qr-box {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        text-align: center;
        box-shadow: var(--shadow-soft);
    }

    .qr-box img {
        max-width: 280px;
        border: 3px solid var(--primary-pastel);
        border-radius: 12px;
        padding: 1rem;
    }

    .alert-warning-custom {
        background: linear-gradient(135deg, var(--warning-pastel) 0%, #FFEDC0 100%);
        color: var(--text-dark);
        border-radius: 12px;
        border: none;
    }

    @media (max-width: 768px) {
        .page-header h2 {
            font-size: 1.6rem;
        }

        .btn-custom {
            padding: 0.6rem 1.5rem;
            font-size: 0.9rem;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="mb-3 mb-md-0">
            <h2><i class="fas fa-user-circle me-2"></i>Detail Tamu</h2>
            <p class="text-muted mb-0">Informasi lengkap tamu: <strong>{{ $guest->nama }}</strong></p>
        </div>
        <a href="{{ route('client.guests.index') }}" class="btn btn-custom btn-secondary-custom">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card-elegant">
                <div class="card-body p-4">
                    <div class="row">
                        {{-- Informasi Tamu --}}
                        <div class="col-md-6 mb-4 mb-md-0">
                            <h6 class="mb-4">
                                <i class="fas fa-id-card me-2"></i>Informasi Tamu
                            </h6>
                            
                            <table class="table table-borderless table-detail">
                                <tr>
                                    <th width="40%">
                                        <i class="fas fa-user me-2" style="color: var(--warning-pastel);"></i>Nama
                                    </th>
                                    <td>: {{ $guest->nama }}</td>
                                </tr>
                                <tr>
                                    <th>
                                        <i class="fas fa-phone me-2" style="color: var(--warning-pastel);"></i>Nomor Kontak
                                    </th>
                                    <td>: {{ $guest->nomor_kontak }}</td>
                                </tr>
                                <tr>
                                    <th>
                                        <i class="fas fa-map-marker-alt me-2" style="color: var(--warning-pastel);"></i>Alamat
                                    </th>
                                    <td>: {{ $guest->alamat }}</td>
                                </tr>
                                <tr>
                                    <th>
                                        <i class="fas fa-calendar-alt me-2" style="color: var(--warning-pastel);"></i>Event
                                    </th>
                                    <td>: <span class="badge badge-custom badge-primary-custom">{{ $guest->event->nama_event }}</span></td>
                                </tr>
                                <tr>
                                    <th>
                                        <i class="fas fa-clipboard-check me-2" style="color: var(--warning-pastel);"></i>Status Kehadiran
                                    </th>
                                    <td>: 
                                        @if($guest->status_kehadiran == 'hadir')
                                            <span class="badge badge-custom badge-success-custom">
                                                <i class="fas fa-check me-1"></i>Hadir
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
                                    <th>
                                        <i class="fas fa-clock me-2" style="color: var(--warning-pastel);"></i>Waktu Kehadiran
                                    </th>
                                    <td>: {{ $guest->waktu_scan->format('d F Y, H:i') }} WIB</td>
                                </tr>
                                @endif
                            </table>

                            <div class="mt-4 d-flex flex-column flex-sm-row gap-2">
                                <a href="{{ route('client.guests.edit', $guest) }}" class="btn btn-custom btn-warning-custom">
                                    <i class="fas fa-edit me-2"></i>Edit
                                </a>
                                <form action="{{ route('client.guests.destroy', $guest) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus tamu ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-custom btn-danger-custom w-100">
                                        <i class="fas fa-trash me-2"></i>Hapus
                                    </button>
                                </form>
                            </div>
                        </div>

                        {{-- QR Code --}}
                        <div class="col-md-6">
                            <h6 class="mb-4">
                                <i class="fas fa-qrcode me-2"></i>QR Code Undangan
                            </h6>
                            
                            @if($qrCodeExists)
                                <div class="qr-box">
                                    <img src="{{ asset($qrCodePath) }}" alt="QR Code" class="img-fluid mb-3">
                                    
                                    <div class="d-flex flex-column gap-2">
                                        <a href="{{ asset($qrCodePath) }}" download="QR_{{ $guest->nama }}.png" class="btn btn-custom btn-success-custom">
                                            <i class="fas fa-download me-2"></i>Download QR
                                        </a>
                                        <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $guest->nomor_kontak)) }}?text={{ urlencode('Halo ' . $guest->nama . ', berikut link undangan Anda: ' . route('guest.dashboard', $guest->qr_code)) }}" 
                                           target="_blank" 
                                           class="btn btn-custom btn-success-custom">
                                            <i class="fab fa-whatsapp me-2"></i>Share WhatsApp
                                        </a>
                                    </div>

                                    <p class="text-muted mt-3 mb-0 small">
                                        <i class="fas fa-info-circle me-1"></i>Scan QR Code ini saat tamu hadir di acara
                                    </p>
                                </div>
                            @else
                                <div class="alert alert-warning-custom">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <strong>QR Code belum di-generate</strong>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
