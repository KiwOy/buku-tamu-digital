@extends('layouts.client')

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

    .btn-custom {
        font-family: 'Montserrat', sans-serif;
        font-weight: 500;
        padding: 0.65rem 1.5rem;
        border-radius: 50px;
        border: none;
        transition: all 0.3s ease;
    }

    .btn-secondary-custom {
        background: #E8E8E8;
        color: var(--text-dark);
    }

    .btn-secondary-custom:hover {
        background: #D0D0D0;
        transform: translateY(-2px);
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

    .progress {
        height: 35px;
        border-radius: 50px;
        background-color: #F0F0F0;
    }

    .progress-bar {
        background: linear-gradient(90deg, var(--success-pastel) 0%, #A0D8B0 100%);
        font-weight: 600;
        font-size: 1rem;
        border-radius: 50px;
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

    .badge-secondary-custom {
        background-color: #E8E8E8;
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

        .btn-custom {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">
    <div class="page-header mb-4">
        <h2><i class="fas fa-chart-line me-2"></i>Monitoring Kehadiran Real-time</h2>
        <p class="text-muted mb-0">Pantau kehadiran tamu secara langsung</p>
    </div>

    {{-- Filter Event --}}
    <div class="card-elegant mb-4">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('client.monitoring') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-md-10">
                        <label class="form-label fw-semibold" style="color: var(--primary-pastel);">
                            <i class="fas fa-calendar-alt me-2"></i>Pilih Event
                        </label>
                        <select name="event_id" class="form-select" onchange="this.form.submit()">
                            @foreach($events as $event)
                                <option value="{{ $event->id }}" {{ $selectedEvent && $selectedEvent->id == $event->id ? 'selected' : '' }}>
                                    {{ $event->nama_event }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-custom btn-secondary-custom w-100" onclick="location.reload()">
                            <i class="fas fa-sync-alt me-2"></i>Refresh
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if($selectedEvent)
        {{-- Statistik --}}
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="stats-card primary-border">
                    <div class="card-body p-4 text-center">
                        <h2 class="mb-1 fw-bold" style="color: var(--primary-pastel);">{{ $totalGuests }}</h2>
                        <p class="text-muted mb-0">Total Tamu</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card success-border">
                    <div class="card-body p-4 text-center">
                        <h2 class="mb-1 fw-bold" style="color: var(--success-pastel);">{{ $attendedGuests }}</h2>
                        <p class="text-muted mb-0">Sudah Hadir</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card warning-border">
                    <div class="card-body p-4 text-center">
                        <h2 class="mb-1 fw-bold" style="color: var(--warning-pastel);">{{ $totalGuests - $attendedGuests }}</h2>
                        <p class="text-muted mb-0">Belum Hadir</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Progress Bar --}}
        <div class="card-elegant mb-4">
            <div class="card-body p-4">
                <h5 class="mb-3">
                    <i class="fas fa-chart-pie me-2"></i>Tingkat Kehadiran
                </h5>
                @php
                    $percentage = $totalGuests > 0 ? round(($attendedGuests / $totalGuests) * 100, 1) : 0;
                @endphp
                <div class="progress">
                    <div class="progress-bar" 
                         role="progressbar" 
                         style="width: {{ $percentage }}%;" 
                         aria-valuenow="{{ $percentage }}" 
                         aria-valuemin="0" 
                         aria-valuemax="100">
                        {{ $percentage }}%
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel Tamu --}}
        <div class="card-elegant">
            <div class="card-header bg-transparent border-0 py-3 px-4">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i>Daftar Tamu: {{ $selectedEvent->nama_event }}
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="20%">Nama</th>
                                <th width="15%">Kontak</th>
                                <th width="25%">Alamat</th>
                                <th width="15%">Status</th>
                                <th width="20%">Waktu Hadir</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($guests as $index => $guest)
                            <tr>
                                <td class="text-center fw-semibold">{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $guest->nama }}</td>
                                <td>{{ $guest->nomor_kontak }}</td>
                                <td><small>{{ Str::limit($guest->alamat, 30) }}</small></td>
                                <td>
                                    @if($guest->status_kehadiran == 'hadir')
                                        <span class="badge badge-custom badge-success-custom">
                                            <i class="fas fa-check me-1"></i>Hadir
                                        </span>
                                    @else
                                        <span class="badge badge-custom badge-secondary-custom">
                                            <i class="fas fa-clock me-1"></i>Belum
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($guest->waktu_scan)
                                        <small>
                                            <i class="fas fa-calendar-check me-1" style="color: var(--success-pastel);"></i>
                                            {{ $guest->waktu_scan->format('H:i, d M Y') }}
                                        </small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <p class="mb-0">Belum ada data tamu</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-elegant alert-info-custom text-center">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Tidak ada event aktif saat ini</strong>
        </div>
    @endif
</div>
@endsection
