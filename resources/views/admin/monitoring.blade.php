@extends('layouts.admin')

@section('title', 'Monitoring Kehadiran')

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

    .stats-card.warning-border {
        border-left: 4px solid var(--warning-pastel);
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
        background-color: white;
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

    .alert-elegant {
        border-radius: 12px;
        border: none;
        padding: 1rem 1.5rem;
    }

    .alert-info-custom {
        background: linear-gradient(135deg, var(--info-pastel) 0%, #C8E8F0 100%);
        color: white;
        border-left: 4px solid var(--primary-pastel);
    }

    .alert-warning-custom {
        background: linear-gradient(135deg, var(--warning-pastel) 0%, #FFEDC0 100%);
        color: var(--text-dark);
        border-left: 4px solid var(--primary-pastel);
    }

    .empty-state {
        text-align: center;
        padding: 3rem 2rem;
        color: #888;
    }

    .empty-state i {
        font-size: 4rem;
        color: #E8E8E8;
        margin-bottom: 1rem;
    }

    @media (max-width: 768px) {
        .page-header h2 {
            font-size: 1.6rem;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div>
            <h2><i class="fas fa-chart-line me-2"></i>Monitoring Kehadiran</h2>
            <p class="text-muted mb-0">Pantau kehadiran tamu secara real-time</p>
        </div>
    </div>

    @if($activeEvent)
        <div class="alert alert-elegant alert-info-custom mb-4">
            <div class="d-flex align-items-center">
                <i class="fas fa-calendar-check me-3 fs-4"></i>
                <div>
                    <strong>Event Aktif:</strong> {{ $activeEvent->nama_event }}
                    @if($activeEvent->tanggal)
                        <span class="opacity-75"> | {{ $activeEvent->tanggal }}</span>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Statistics Cards -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="stats-card primary-border">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="mb-1 fw-bold" style="color: var(--primary-pastel);">{{ $totalGuests }}</h3>
                                <p class="text-muted mb-0 small">Total Tamu</p>
                            </div>
                            <i class="fas fa-users" style="font-size: 2.5rem; color: var(--info-pastel);"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="stats-card success-border">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="mb-1 fw-bold" style="color: var(--success-pastel);">{{ $attendedGuests }}</h3>
                                <p class="text-muted mb-0 small">Sudah Hadir</p>
                            </div>
                            <i class="fas fa-user-check" style="font-size: 2.5rem; color: var(--success-pastel);"></i>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
