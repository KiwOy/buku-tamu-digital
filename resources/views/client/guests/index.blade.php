@extends('layouts.client')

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

    .btn-primary-custom {
        background: var(--primary-pastel);
        color: white;
    }

    .btn-primary-custom:hover {
        background: #6A5989;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(124, 106, 162, 0.25);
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

    .btn-action {
        padding: 0.4rem 0.6rem;
        border-radius: 8px;
        border: none;
        transition: all 0.3s ease;
    }

    .btn-action:hover {
        transform: scale(1.1);
    }

    .btn-action.btn-info-action {
        background-color: var(--info-pastel);
        color: white;
    }

    .btn-action.btn-edit {
        background-color: var(--warning-pastel);
        color: var(--text-dark);
    }

    .btn-action.btn-delete {
        background-color: #FFB4B4;
        color: white;
    }

    .alert-elegant {
        border-radius: 12px;
        border: none;
        padding: 1rem 1.5rem;
    }

    .alert-success-custom {
        background: linear-gradient(135deg, var(--success-pastel) 0%, #C8F0D0 100%);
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
    {{-- Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="mb-3 mb-md-0">
            <h2><i class="fas fa-users me-2"></i>Kelola Data Tamu</h2>
            <p class="text-muted mb-0">Manajemen data tamu untuk event Anda</p>
        </div>
        <a href="{{ route('client.guests.create') }}" class="btn btn-custom btn-primary-custom">
            <i class="fas fa-user-plus me-2"></i>Tambah Tamu
        </a>
    </div>

    {{-- Alert Messages --}}
    @if(session('success'))
    <div class="alert alert-elegant alert-success-custom alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- Filter Event --}}
    <div class="card-elegant mb-4">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('client.guests.index') }}" class="row g-3 align-items-end">
                <div class="col-md-8">
                    <label class="form-label fw-semibold" style="color: var(--primary-pastel);">
                        <i class="fas fa-filter me-2"></i>Pilih Event
                    </label>
                    <select name="event_id" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Event</option>
                        @foreach($events as $event)
                            <option value="{{ $event->id }}" {{ request('event_id') == $event->id ? 'selected' : '' }}>
                                {{ $event->nama_event }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="button" class="btn btn-custom btn-secondary-custom w-100" onclick="window.location='{{ route('client.guests.index') }}'">
                        <i class="fas fa-times-circle me-2"></i>Reset Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Statistik --}}
    @if(request('event_id'))
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stats-card primary-border">
                <div class="card-body p-3 text-center">
                    <h3 class="mb-1 fw-bold" style="color: var(--primary-pastel);">{{ $stats['total'] }}</h3>
                    <p class="text-muted mb-0 small">Total Tamu</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stats-card success-border">
                <div class="card-body p-3 text-center">
                    <h3 class="mb-1 fw-bold" style="color: var(--success-pastel);">{{ $stats['hadir'] }}</h3>
                    <p class="text-muted mb-0 small">Hadir</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stats-card warning-border">
                <div class="card-body p-3 text-center">
                    <h3 class="mb-1 fw-bold" style="color: var(--warning-pastel);">{{ $stats['belum_hadir'] }}</h3>
                    <p class="text-muted mb-0 small">Belum Hadir</p>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stats-card info-border">
                <div class="card-body p-3 text-center">
                    <h3 class="mb-1 fw-bold" style="color: var(--info-pastel);">{{ $stats['percentage'] }}%</h3>
                    <p class="text-muted mb-0 small">Tingkat Kehadiran</p>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Tabel Data Tamu --}}
    <div class="card-elegant">
        <div class="card-header bg-transparent border-0 py-3 px-4">
            <h5 class="mb-0">
                <i class="fas fa-list me-2"></i>
                @if(request('event_id'))
                    Daftar tamu untuk event: <strong>{{ $events->find(request('event_id'))->nama_event }}</strong>
                @else
                    Daftar semua tamu dari semua event
                @endif
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="18%">Nama</th>
                            <th width="13%">Kontak</th>
                            <th width="20%">Alamat</th>
                            <th width="15%">Event</th>
                            <th width="12%">Status</th>
                            <th width="17%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($guests as $index => $guest)
                        <tr>
                            <td class="text-center fw-semibold">{{ $guests->firstItem() + $index }}</td>
                            <td class="fw-semibold">{{ $guest->nama }}</td>
                            <td>{{ $guest->nomor_kontak }}</td>
                            <td><small>{{ Str::limit($guest->alamat, 30) }}</small></td>
                            <td>
                                <span class="badge badge-custom badge-primary-custom">
                                    {{ $guest->event->nama_event }}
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
                                <div class="d-flex gap-1">
                                    <a href="{{ route('client.guests.show', $guest) }}" 
                                       class="btn btn-action btn-info-action"
                                       title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('client.guests.edit', $guest) }}" 
                                       class="btn btn-action btn-edit"
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('client.guests.destroy', $guest) }}" 
                                          method="POST" class="d-inline" 
                                          onsubmit="return confirm('Yakin hapus tamu ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-action btn-delete"
                                                title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <p class="mb-0">Belum ada data tamu</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($guests->hasPages())
            <div class="p-4 border-top">
                {{ $guests->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
