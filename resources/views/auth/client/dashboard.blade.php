@extends('layouts.client')

@section('title', 'Dashboard Event Organizer')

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

    h2, h5 {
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

    .stats-card.warning-border {
        border-left: 4px solid var(--warning-pastel);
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

    .icon-box.warning {
        background: linear-gradient(135deg, rgba(255, 229, 180, 0.15) 0%, rgba(255, 237, 192, 0.15) 100%);
        color: var(--warning-pastel);
    }

    .btn-action {
        font-family: 'Montserrat', sans-serif;
        font-weight: 500;
        padding: 1rem 1.5rem;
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

    .btn-outline-custom {
        border: 2px solid var(--primary-pastel);
        color: var(--primary-pastel);
        background: transparent;
        font-weight: 500;
        padding: 0.4rem 1rem;
        border-radius: 20px;
        transition: all 0.3s ease;
    }

    .btn-outline-custom:hover {
        background: var(--primary-pastel);
        color: white;
    }

    .table {
        font-size: 0.95rem;
    }

    .table thead th {
        background-color: #F8F9FA;
        color: var(--primary-pastel);
        font-weight: 600;
        border-bottom: 2px solid var(--secondary-pastel);
        padding: 1rem;
    }

    .table tbody td {
        padding: 1rem;
        vertical-align: middle;
    }

    .badge-custom {
        font-family: 'Montserrat', sans-serif;
        font-weight: 500;
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
    }

    .badge-success-custom {
        background-color: var(--success-pastel);
        color: white;
    }

    .badge-warning-custom {
        background-color: var(--warning-pastel);
        color: var(--text-dark);
    }

    .badge-secondary-custom {
        background-color: #E8E8E8;
        color: var(--text-dark);
    }

    .empty-state {
        text-align: center;
        padding: 3rem 2rem;
        color: #888;
    }

    .empty-state i {
        font-size: 3rem;
        color: #E8E8E8;
        margin-bottom: 1rem;
    }

    @media (max-width: 768px) {
        .page-header h2 {
            font-size: 1.6rem;
        }

        .btn-action {
            padding: 0.8rem 1rem;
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
        <h2 class="mb-1">Dashboard Event Organizer</h2>
        <p class="text-muted mb-0">Selamat datang, <strong>{{ Auth::guard('admin')->user()->name ?? 'Admin' }}</strong>! 👋</p>
    </div>

    {{-- Stats Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stats-card primary-border">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-uppercase text-muted small mb-2" style="font-size: 0.75rem; font-weight: 600;">Total Events</p>
                            <h3 class="mb-0 fw-bold" style="color: var(--primary-pastel);">{{ $totalEvents ?? 0 }}</h3>
                        </div>
                        <div class="icon-box primary">
                            <i class="fas fa-calendar-alt" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stats-card success-border">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-uppercase text-muted small mb-2" style="font-size: 0.75rem; font-weight: 600;">Event Aktif</p>
                            <h3 class="mb-0 fw-bold" style="color: var(--success-pastel);">{{ $activeEvents ?? 0 }}</h3>
                        </div>
                        <div class="icon-box success">
                            <i class="fas fa-check-circle" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stats-card info-border">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-uppercase text-muted small mb-2" style="font-size: 0.75rem; font-weight: 600;">Total Tamu</p>
                            <h3 class="mb-0 fw-bold" style="color: var(--info-pastel);">{{ $totalGuests ?? 0 }}</h3>
                        </div>
                        <div class="icon-box info">
                            <i class="fas fa-users" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stats-card warning-border">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-uppercase text-muted small mb-2" style="font-size: 0.75rem; font-weight: 600;">Check-ins Hari Ini</p>
                            <h3 class="mb-0 fw-bold" style="color: var(--warning-pastel);">{{ $todayCheckIns ?? 0 }}</h3>
                        </div>
                        <div class="icon-box warning">
                            <i class="fas fa-user-check" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="card-elegant mb-4">
        <div class="card-body p-4">
            <h5 class="mb-4">
                <i class="fas fa-bolt me-2"></i>Quick Actions
            </h5>
            <div class="row g-3">
                <div class="col-6 col-md-3">
                    <a href="{{ route('admin.events.create') }}" class="btn btn-action w-100 text-white" style="background: var(--primary-pastel);">
                        <i class="fas fa-plus-circle"></i>
                        <small>Buat Event Baru</small>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="{{ route('admin.guests.create') }}" class="btn btn-action w-100 text-white" style="background: var(--success-pastel);">
                        <i class="fas fa-user-plus"></i>
                        <small>Tambah Tamu</small>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="{{ route('admin.events.index') }}" class="btn btn-action w-100 text-white" style="background: var(--info-pastel);">
                        <i class="fas fa-list-ul"></i>
                        <small>Kelola Event</small>
                    </a>
                </div>
                <div class="col-6 col-md-3">
                    <a href="{{ route('admin.guests.index') }}" class="btn btn-action w-100" style="background: #E8E8E8; color: var(--text-dark);">
                        <i class="fas fa-users"></i>
                        <small>Kelola Tamu</small>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Events & Guests --}}
    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card-elegant">
                <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center py-3 px-4">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar me-2"></i>Event Terbaru
                    </h5>
                    <a href="{{ route('admin.events.index') }}" class="btn btn-sm btn-outline-custom">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    @if(($recentEvents ?? collect())->isEmpty())
                        <div class="empty-state">
                            <i class="fas fa-calendar-times"></i>
                            <p class="mb-0">Belum ada event</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Nama Event</th>
                                        <th>Tanggal</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentEvents as $event)
                                        <tr>
                                            <td class="fw-semibold">{{ $event->nama_event }}</td>
                                            <td>{{ $event->waktu_mulai->format('d M Y') }}</td>
                                            <td>
                                                <span class="badge badge-custom 
                                                    @if($event->status == 'aktif') badge-success-custom
                                                    @elseif($event->status == 'draft') badge-warning-custom
                                                    @else badge-secondary-custom
                                                    @endif">
                                                    {{ ucfirst($event->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card-elegant">
                <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center py-3 px-4">
                    <h5 class="mb-0">
                        <i class="fas fa-users me-2"></i>Tamu Terbaru
                    </h5>
                    <a href="{{ route('admin.guests.index') }}" class="btn btn-sm btn-outline-custom">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    @if(($recentGuests ?? collect())->isEmpty())
                        <div class="empty-state">
                            <i class="fas fa-user-times"></i>
                            <p class="mb-0">Belum ada tamu</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Event</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentGuests as $guest)
                                        <tr>
                                            <td class="fw-semibold">{{ $guest->nama }}</td>
                                            <td><small>{{ Str::limit($guest->event->nama_event ?? 'N/A', 20) }}</small></td>
                                            <td>
                                                <span class="badge badge-custom {{ $guest->status_kehadiran == 'hadir' ? 'badge-success-custom' : 'badge-secondary-custom' }}">
                                                    {{ $guest->status_kehadiran == 'hadir' ? 'Hadir' : 'Belum' }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
