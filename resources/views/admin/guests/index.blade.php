@extends('layouts.admin')

@section('title', 'Kelola Data Tamu')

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

    .btn-secondary-custom {
        background: #E8E8E8;
        color: var(--text-dark);
    }

    .btn-secondary-custom:hover {
        background: #D0D0D0;
        transform: translateY(-2px);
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

    .btn-action {
        padding: 0.4rem 0.6rem;
        border-radius: 8px;
        border: none;
        transition: all 0.3s ease;
    }

    .btn-action:hover {
        transform: scale(1.1);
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

    .alert-elegant {
        border-radius: 12px;
        border: none;
        padding: 1rem 1.5rem;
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
    {{-- Header dengan Tombol --}}
    <div class="page-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="mb-3 mb-md-0">
            <h2><i class="fas fa-users me-2"></i>Kelola Data Tamu</h2>
            <p class="text-muted mb-0">Manajemen undangan dan kehadiran tamu acara</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('admin.guests.import.form') }}" class="btn btn-custom btn-success-custom">
                <i class="fas fa-file-excel me-2"></i>Import Excel
            </a>
            <a href="{{ route('admin.guests.create') }}" class="btn btn-custom btn-primary-custom">
                <i class="fas fa-user-plus me-2"></i>Tambah Tamu
            </a>
        </div>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
        <div class="alert alert-success alert-elegant alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Alert Error --}}
    @if(session('error'))
        <div class="alert alert-danger alert-elegant alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Filter Event --}}
    <div class="card-elegant mb-4">
        <div class="card-body p-4">
            <form action="{{ route('admin.guests.index') }}" method="GET">
                <div class="row align-items-end g-3">
                    <div class="col-md-9 col-lg-10">
                        <label for="event_id" class="form-label fw-semibold" style="color: var(--primary-pastel);">
                            <i class="fas fa-filter me-2"></i>Filter by Event
                        </label>
                        <select name="event_id" id="event_id" class="form-select" onchange="this.form.submit()">
                            <option value="">Semua Event</option>
                            @foreach($events as $event)
                                <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                    {{ $event->nama_event }} ({{ ucfirst($event->status) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 col-lg-2">
                        <button type="submit" class="btn btn-custom btn-secondary-custom w-100">
                            <i class="fas fa-sync-alt me-2"></i>Refresh
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Statistik Kehadiran --}}
    @if(request('event_id'))
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="stats-card">
                    <div class="card-body text-center p-4">
                        <div class="mb-2">
                            <i class="fas fa-users" style="font-size: 2rem; color: var(--info-pastel);"></i>
                        </div>
                        <h3 class="mb-1" style="color: var(--info-pastel);">{{ $stats['total'] }}</h3>
                        <small class="text-muted">Total Tamu</small>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stats-card">
                    <div class="card-body text-center p-4">
                        <div class="mb-2">
                            <i class="fas fa-check-circle" style="font-size: 2rem; color: var(--success-pastel);"></i>
                        </div>
                        <h3 class="mb-1" style="color: var(--success-pastel);">{{ $stats['hadir'] }}</h3>
                        <small class="text-muted">Hadir</small>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stats-card">
                    <div class="card-body text-center p-4">
                        <div class="mb-2">
                            <i class="fas fa-clock" style="font-size: 2rem; color: var(--warning-pastel);"></i>
                        </div>
                        <h3 class="mb-1" style="color: var(--warning-pastel);">{{ $stats['belum_hadir'] }}</h3>
                        <small class="text-muted">Belum Hadir</small>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stats-card">
                    <div class="card-body text-center p-4">
                        <div class="mb-2">
                            <i class="fas fa-chart-line" style="font-size: 2rem; color: var(--secondary-pastel);"></i>
                        </div>
                        <h3 class="mb-1" style="color: var(--secondary-pastel);">{{ $stats['percentage'] }}%</h3>
                        <small class="text-muted">Kehadiran</small>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Tabel Tamu --}}
    <div class="card-elegant">
        <div class="card-header bg-transparent border-0 py-3 px-4">
            <h5 class="mb-0">
                @if(request('event_id'))
                    Daftar Tamu: <span style="color: var(--secondary-pastel);">{{ $events->find(request('event_id'))->nama_event ?? 'N/A' }}</span>
                @else
                    Daftar Semua Tamu
                @endif
            </h5>
        </div>
        <div class="card-body p-0">
            @if($guests->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-inbox" style="font-size: 4rem; color: #E8E8E8;"></i>
                    <p class="text-muted mt-3 mb-0">
                        @if(request('event_id'))
                            Belum ada tamu untuk event ini. Klik "Tambah Tamu" atau "Import Excel" untuk memulai.
                        @else
                            Belum ada tamu. Klik "Tambah Tamu" atau "Import Excel" untuk memulai.
                        @endif
                    </p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="20%">Nama</th>
                                <th width="15%">Kontak</th>
                                <th width="25%">Alamat</th>
                                <th width="15%">Event</th>
                                <th width="10%">Status</th>
                                <th width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($guests as $index => $guest)
                                <tr>
                                    <td class="text-center">{{ $guests->firstItem() + $index }}</td>
                                    <td><strong>{{ $guest->nama }}</strong></td>
                                    <td>{{ $guest->nomor_kontak ?? '-' }}</td>
                                    <td><small>{{ Str::limit($guest->alamat, 30) }}</small></td>
                                    <td>
                                        <span class="badge badge-custom badge-info-custom">
                                            {{ $guest->event->nama_event ?? 'N/A' }}
                                        </span>
                                    </td>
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
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('admin.guests.show', $guest->id) }}" 
                                               class="btn btn-action" 
                                               title="QR Code"
                                               style="background-color: var(--info-pastel); color: white;">
                                                <i class="fas fa-qrcode"></i>
                                            </a>
                                            <a href="{{ route('admin.guests.edit', $guest->id) }}" 
                                               class="btn btn-action"
                                               title="Edit"
                                               style="background-color: var(--warning-pastel); color: var(--text-dark);">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.guests.destroy', $guest->id) }}" 
                                                  method="POST" 
                                                  onsubmit="return confirm('Yakin ingin menghapus tamu ini?')"
                                                  class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="btn btn-action" 
                                                        title="Hapus"
                                                        style="background-color: #FFB4B4; color: white;">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if($guests->hasPages())
                <div class="p-4 border-top">
                    {{ $guests->appends(['event_id' => request('event_id')])->links() }}
                </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
