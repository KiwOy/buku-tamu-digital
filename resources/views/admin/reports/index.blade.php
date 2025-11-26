@extends('layouts.admin')

@section('title', 'Laporan Kehadiran')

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
        --danger-pastel: #FFB4B4;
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

    .btn-primary-custom {
        background: var(--primary-pastel);
        color: white;
    }

    .btn-primary-custom:hover {
        background: #6A5989;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(124, 106, 162, 0.25);
    }

    .btn-success-custom {
        background: var(--success-pastel);
        color: white;
    }

    .btn-success-custom:hover {
        background: #A0D8B0;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(184, 232, 192, 0.25);
    }

    .btn-danger-custom {
        background: var(--danger-pastel);
        color: white;
    }

    .btn-danger-custom:hover {
        background: #FF9A9A;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(255, 180, 180, 0.25);
    }

    .btn-secondary-custom {
        background: #E8E8E8;
        color: var(--text-dark);
    }

    .btn-secondary-custom:hover {
        background: #D0D0D0;
        transform: translateY(-2px);
    }

    .form-select, .form-control {
        border: 1px solid #E8E8E8;
        border-radius: 10px;
        padding: 0.7rem 1rem;
        transition: all 0.3s ease;
        background-color: white;
    }

    .form-select:focus, .form-control:focus {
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

    .badge-info-custom {
        background-color: var(--info-pastel);
        color: white;
    }

    .alert-elegant {
        border-radius: 12px;
        border: none;
        padding: 1rem 1.5rem;
    }

    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: #888;
    }

    .empty-state i {
        font-size: 5rem;
        color: #E8E8E8;
        margin-bottom: 1.5rem;
    }

    .empty-state h5 {
        margin-top: 1rem;
        margin-bottom: 0.5rem;
    }

    @media (max-width: 768px) {
        .page-header h2 {
            font-size: 1.6rem;
        }

        .btn-custom {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }

        .empty-state {
            padding: 3rem 1.5rem;
        }

        .empty-state i {
            font-size: 4rem;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">
    {{-- Alert Messages --}}
    @if(session('error'))
    <div class="alert alert-danger alert-elegant alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('success'))
    <div class="alert alert-success alert-elegant alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- Header --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">
                <div class="mb-3 mb-md-0">
                    <h2><i class="fas fa-chart-bar me-2"></i>Laporan Kehadiran</h2>
                    @if($event)
                    <p class="text-muted mb-0">
                        <strong>Event:</strong> {{ $event->nama_event }}
                        <span class="badge badge-custom ms-2" 
                              style="background-color: {{ $event->status == 'aktif' ? 'var(--success-pastel)' : '#E8E8E8' }}; color: white;">
                            {{ ucfirst($event->status) }}
                        </span>
                    </p>
                    @endif
                </div>
                
                @if($event)
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('admin.reports.export-pdf', ['event_id' => $selectedEventId]) }}" 
                       class="btn btn-custom btn-danger-custom" target="_blank">
                        <i class="fas fa-file-pdf me-2"></i>Export PDF
                    </a>
                    <a href="{{ route('admin.reports.export-excel', ['event_id' => $selectedEventId]) }}" 
                       class="btn btn-custom btn-success-custom" target="_blank">
                        <i class="fas fa-file-excel me-2"></i>Export Excel
                    </a>
                </div>
                @else
                <div class="d-flex gap-2 flex-wrap">
                    <button class="btn btn-custom btn-secondary-custom" disabled>
                        <i class="fas fa-file-pdf me-2"></i>Export PDF
                    </button>
                    <button class="btn btn-custom btn-secondary-custom" disabled>
                        <i class="fas fa-file-excel me-2"></i>Export Excel
                    </button>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ✅ CEK: Apakah ada event sama sekali? --}}
    @if($events->isEmpty())
        {{-- Empty State: Belum Ada Event --}}
        <div class="card-elegant">
            <div class="card-body">
                <div class="empty-state">
                    <i class="fas fa-calendar-times"></i>
                    <h5 style="color: var(--primary-pastel);">Belum Ada Event</h5>
                    <p class="text-muted mb-4">
                        Anda belum membuat event apapun.<br>
                        Silakan buat event terlebih dahulu untuk melihat laporan kehadiran.
                    </p>
                    <a href="{{ route('admin.events.create') }}" class="btn btn-custom btn-primary-custom">
                        <i class="fas fa-plus-circle me-2"></i>Buat Event Baru
                    </a>
                </div>
            </div>
        </div>
    @else
        {{-- Filter Event --}}
        <div class="card-elegant mb-4">
            <div class="card-body p-4">
                <form method="GET" action="{{ route('admin.reports.index') }}">
                    <div class="row g-3 align-items-end">
                        <div class="col-md-9 col-lg-10">
                            <label class="form-label fw-semibold" style="color: var(--primary-pastel);">
                                <i class="fas fa-filter me-2"></i>Pilih Event
                            </label>
                            <select name="event_id" class="form-select" onchange="this.form.submit()">
                                <option value="">-- Pilih Event --</option>
                                @foreach($events as $evt)
                                    <option value="{{ $evt->id }}" 
                                        {{ $selectedEventId == $evt->id ? 'selected' : '' }}>
                                        {{ $evt->nama_event }} ({{ ucfirst($evt->status) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 col-lg-2">
                            <button type="button" class="btn btn-custom btn-secondary-custom w-100" onclick="location.reload()">
                                <i class="fas fa-sync-alt me-2"></i>Refresh
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if($event)
        {{-- Statistik Cards --}}
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="stats-card primary-border">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Total Undangan</h6>
                                <h3 class="mb-0" style="color: var(--primary-pastel);">{{ $totalGuests }}</h3>
                            </div>
                            <div>
                                <i class="fas fa-users" style="font-size: 2.5rem; color: var(--info-pastel);"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card success-border">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Sudah Hadir</h6>
                                <h3 class="mb-0" style="color: var(--success-pastel);">{{ $totalHadir }}</h3>
                            </div>
                            <div>
                                <i class="fas fa-check-circle" style="font-size: 2.5rem; color: var(--success-pastel);"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stats-card warning-border">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted mb-2">Belum Hadir</h6>
                                <h3 class="mb-0" style="color: var(--warning-pastel);">{{ $totalBelumHadir }}</h3>
                            </div>
                            <div>
                                <i class="fas fa-clock" style="font-size: 2.5rem; color: var(--warning-pastel);"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabel Data Tamu Hadir --}}
        <div class="card-elegant">
            <div class="card-header bg-transparent border-0 py-3 px-4">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i>Daftar Tamu yang Hadir
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="25%">Nama Tamu</th>
                                <th width="30%">Alamat</th>
                                <th width="15%">Nomor Kontak</th>
                                <th width="25%">Waktu Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($guests as $index => $guest)
                            <tr>
                                <td class="text-center fw-semibold">{{ $index + 1 }}</td>
                                <td class="fw-semibold">{{ $guest->nama }}</td>
                                <td>{{ $guest->alamat ?? '-' }}</td>
                                <td>{{ $guest->nomor_kontak ?? '-' }}</td>
                                <td>
                                    @if($guest->waktu_scan)
                                        <span class="badge badge-custom badge-success-custom">
                                            <i class="fas fa-calendar-check me-1"></i>
                                            {{ $guest->waktu_scan->format('d/m/Y H:i') }}
                                        </span>
                                    @else
                                        <span class="badge badge-custom badge-secondary-custom">-</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state" style="padding: 2rem;">
                                        <i class="fas fa-inbox" style="font-size: 3rem;"></i>
                                        <p class="mb-0 mt-2">Belum ada tamu yang hadir untuk event ini</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @else
        {{-- Empty State: Belum Pilih Event --}}
        <div class="card-elegant">
            <div class="card-body">
                <div class="empty-state">
                    <i class="fas fa-hand-pointer"></i>
                    <h5 style="color: var(--primary-pastel);">Silakan Pilih Event</h5>
                    <p class="text-muted mb-0">Pilih event dari dropdown di atas untuk melihat laporan kehadiran tamu</p>
                </div>
            </div>
        </div>
        @endif
    @endif
</div>
@endsection
