@extends('layouts.client')

@section('title', 'Dashboard Client')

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

    .stats-card {
        background: white;
        border-radius: 16px;
        border: none;
        box-shadow: var(--shadow-soft);
        transition: transform 0.3s ease;
    }

    .stats-card:hover {
        transform: translateY(-5px);
    }

    .stats-card.primary-border {
        border-left: 4px solid var(--primary-pastel);
    }

    .stats-card.success-border {
        border-left: 4px solid var(--success-pastel);
    }

    .stats-card.info-border {
        border-left: 4px solid var(--info-pastel);
    }

    .icon-box {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .icon-box.primary {
        background: linear-gradient(135deg, rgba(124, 106, 162, 0.15) 0%, rgba(155, 137, 192, 0.15) 100%);
        color: var(--primary-pastel);
    }

    .icon-box.success {
        background: linear-gradient(135deg, rgba(184, 232, 192, 0.15) 0%, rgba(200, 240, 208, 0.15) 100%);
        color: var(--success-pastel);
    }

    .icon-box.info {
        background: linear-gradient(135deg, rgba(176, 224, 230, 0.15) 0%, rgba(200, 232, 240, 0.15) 100%);
        color: var(--info-pastel);
    }

    .btn-action {
        font-family: 'Montserrat', sans-serif;
        font-weight: 500;
        padding: 1.5rem 1rem;
        border-radius: 15px;
        border: none;
        transition: all 0.3s ease;
        text-align: center;
        display: block;
    }

    .btn-action:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
    }

    .btn-action i {
        font-size: 2rem;
        display: block;
        margin-bottom: 0.5rem;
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

    .badge-info-custom {
        background-color: var(--info-pastel);
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 2rem;
        color: #888;
    }

    @media (max-width: 768px) {
        .page-header h2 {
            font-size: 1.6rem;
        }

        .btn-action {
            padding: 1.2rem 0.8rem;
        }

        .btn-action i {
            font-size: 1.5rem;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">
    <div class="page-header mb-4">
        <h2><i class="fas fa-tachometer-alt me-2"></i>Dashboard Client</h2>
        <p class="text-muted mb-0">Selamat datang di dashboard manajemen tamu Anda</p>
    </div>

    {{-- Statistik Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="stats-card primary-border">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Tamu</p>
                            <h3 class="mb-0 fw-bold" style="color: var(--primary-pastel);">{{ $totalGuests }}</h3>
                        </div>
                        <div class="icon-box primary">
                            <i class="fas fa-users" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="stats-card success-border">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Check-in Hari Ini</p>
                            <h3 class="mb-0 fw-bold" style="color: var(--success-pastel);">{{ $todayCheckIns }}</h3>
                        </div>
                        <div class="icon-box success">
                            <i class="fas fa-check-circle" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="stats-card info-border">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Event</p>
                            <h3 class="mb-0 fw-bold" style="color: var(--info-pastel);">{{ $events->count() }}</h3>
                        </div>
                        <div class="icon-box info">
                            <i class="fas fa-calendar-alt" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="card-elegant mb-4">
        <div class="card-header bg-transparent border-0 py-3 px-4">
            <h5 class="mb-0">
                <i class="fas fa-bolt me-2"></i>Quick Actions
            </h5>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-6 col-md-3">
                    <a href="{{ route('client.guests.create') }}" class="btn btn-action w-100" style="background: var(--primary-pastel); color: white;">
                        <i class="fas fa-user-plus"></i>
                        <small>Tambah Tamu</small>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="{{ route('client.guests.index') }}" class="btn btn-action w-100" style="background: var(--info-pastel); color: white;">
                        <i class="fas fa-users"></i>
                        <small>Kelola Tamu</small>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="{{ route('client.monitoring') }}" class="btn btn-action w-100" style="background: var(--success-pastel); color: white;">
                        <i class="fas fa-chart-line"></i>
                        <small>Monitoring</small>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="{{ route('client.reports') }}" class="btn btn-action w-100" style="background: var(--warning-pastel); color: var(--text-dark);">
                        <i class="fas fa-file-alt"></i>
                        <small>Laporan</small>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        {{-- Event Terbaru --}}
        <div class="col-lg-6">
            <div class="card-elegant">
                <div class="card-header bg-transparent border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar me-2"></i>Event Terbaru
                    </h5>
                    <span class="badge badge-custom badge-primary-custom">{{ $recentEvents->count() }}</span>
                </div>
                <div class="card-body p-4">
                    @forelse($recentEvents as $event)
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div>
                            <h6 class="mb-1 fw-semibold" style="color: var(--text-dark);">{{ $event->nama_event }}</h6>
                            <small class="text-muted">
                                <i class="fas fa-calendar-day me-1"></i>
                                {{ $event->waktu_mulai ? $event->waktu_mulai->format('d M Y') : '-' }}
                            </small>
                        </div>
                        <span class="badge badge-custom {{ $event->status == 'aktif' ? 'badge-success-custom' : 'badge-secondary-custom' }}">
                            {{ ucfirst($event->status) }}
                        </span>
                    </div>
                    @empty
                    <div class="empty-state">
                        <i class="fas fa-calendar-times" style="font-size: 3rem; color: #E8E8E8;"></i>
                        <p class="mb-0 mt-2">Belum ada event</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Tamu Terbaru --}}
        <div class="col-lg-6">
            <div class="card-elegant">
                <div class="card-header bg-transparent border-0 py-3 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-users me-2"></i>Tamu Terbaru
                    </h5>
                    <span class="badge badge-custom badge-info-custom">{{ $recentGuests->count() }}</span>
                </div>
                <div class="card-body p-4">
                    @forelse($recentGuests as $guest)
                    <div class="d-flex justify-content-between align-items-center mb-3 pb-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <div>
                            <h6 class="mb-1 fw-semibold" style="color: var(--text-dark);">{{ $guest->nama }}</h6>
                            <small class="text-muted">
                                <i class="fas fa-calendar-check me-1"></i>
                                {{ $guest->event->nama_event ?? '-' }}
                            </small>
                        </div>
                        <span class="badge badge-custom {{ $guest->status_kehadiran == 'hadir' ? 'badge-success-custom' : 'badge-secondary-custom' }}">
                            {{ $guest->status_kehadiran == 'hadir' ? 'Hadir' : 'Belum' }}
                        </span>
                    </div>
                    @empty
                    <div class="empty-state">
                        <i class="fas fa-user-times" style="font-size: 3rem; color: #E8E8E8;"></i>
                        <p class="mb-0 mt-2">Belum ada tamu</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
