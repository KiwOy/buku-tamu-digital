@extends('layouts.client')

@section('title', 'Laporan Event')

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

    .stats-card.info-border {
        border-left: 4px solid var(--info-pastel);
    }

    .btn-custom {
        font-family: 'Montserrat', sans-serif;
        font-weight: 500;
        padding: 0.65rem 1.5rem;
        border-radius: 50px;
        border: none;
        transition: all 0.3s ease;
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

    .form-select {
        border: 1px solid #E8E8E8;
        border-radius: 10px;
        padding: 0.7rem 1rem;
        transition: all 0.3s;
        background-color: white;
    }

    .form-select:focus {
        border-color: var(--primary-pastel);
        box-shadow: 0 0 0 0.15rem rgba(124, 106, 162, 0.15);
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

    .alert-elegant {
        border-radius: 12px;
        border: none;
        padding: 1rem 1.5rem;
    }

    .alert-warning-custom {
        background: linear-gradient(135deg, var(--warning-pastel) 0%, #FFEDC0 100%);
        color: var(--text-dark);
        border-left: 4px solid var(--primary-pastel);
    }

    @media (max-width: 768px) {
        .page-header h2 {
            font-size: 1.6rem;
        }

        .btn-custom {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="mb-3 mb-md-0">
            <h2><i class="fas fa-chart-pie me-2"></i>Laporan Event</h2>
            <p class="text-muted mb-0">Statistik dan analisis kehadiran tamu</p>
        </div>
        @if($selectedEvent)
            <a href="{{ route('client.reports.export', $selectedEvent) }}" class="btn btn-custom btn-success-custom">
                <i class="fas fa-download me-2"></i>Export CSV
            </a>
        @endif
    </div>

    @if($selectedEvent)
        <!-- Event Selector -->
        <div class="card-elegant mb-4">
            <div class="card-body p-4">
                <label class="form-label fw-semibold" style="color: var(--primary-pastel);">
                    <i class="fas fa-calendar-alt me-2"></i>Pilih Event
                </label>
                <select class="form-select" onchange="window.location.href = '?event_id=' + this.value">
                    @foreach($events as $event)
                        <option value="{{ $event->id }}" {{ $selectedEvent->id == $event->id ? 'selected' : '' }}>
                            {{ $event->nama_event }} - {{ $event->tanggal->format('d M Y') }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- Statistics -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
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

            <div class="col-6 col-md-3">
                <div class="stats-card success-border">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="mb-1 fw-bold" style="color: var(--success-pastel);">{{ $attendedGuests }}</h3>
                                <p class="text-muted mb-0 small">Sudah Hadir</p>
                            </div>
                            <i class="fas fa-check-circle" style="font-size: 2.5rem; color: var(--success-pastel);"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="stats-card warning-border">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="mb-1 fw-bold" style="color: var(--warning-pastel);">{{ $notAttendedGuests }}</h3>
                                <p class="text-muted mb-0 small">Belum Hadir</p>
                            </div>
                            <i class="fas fa-clock" style="font-size: 2.5rem; color: var(--warning-pastel);"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="stats-card info-border">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="mb-1 fw-bold" style="color: var(--info-pastel);">{{ $attendanceRate }}%</h3>
                                <p class="text-muted mb-0 small">Kehadiran</p>
                            </div>
                            <i class="fas fa-chart-line" style="font-size: 2.5rem; color: var(--secondary-pastel);"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Attendance -->
        <div class="card-elegant">
            <div class="card-header bg-transparent border-0 py-3 px-4">
                <h5 class="mb-0">
                    <i class="fas fa-clock-rotate-left me-2"></i>10 Tamu Terakhir yang Hadir
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th width="8%">No</th>
                                <th width="30%">Nama</th>
                                <th width="35%">Email</th>
                                <th width="27%">Waktu Hadir</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentAttendance as $index => $guest)
                                <tr>
                                    <td class="text-center fw-semibold">{{ $index + 1 }}</td>
                                    <td class="fw-semibold">{{ $guest->nama }}</td>
                                    <td>{{ $guest->email }}</td>
                                    <td>
                                        <small>
                                            <i class="fas fa-calendar-check me-1" style="color: var(--success-pastel);"></i>
                                            {{ $guest->waktu_scan->format('d M Y H:i:s') }}
                                        </small>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="empty-state">
                                        <i class="fas fa-inbox"></i>
                                        <p class="mb-0">Belum ada tamu yang hadir</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-elegant alert-warning-custom">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Belum ada event yang terdaftar.</strong> Silakan buat event terlebih dahulu.
        </div>
    @endif
</div>
@endsection
