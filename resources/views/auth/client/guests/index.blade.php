@extends('layouts.client')

@section('title', 'Daftar Tamu')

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
            <h2><i class="fas fa-users me-2"></i>Daftar Tamu</h2>
            <p class="text-muted mb-0">Kelola dan pantau daftar tamu Anda</p>
        </div>
    </div>

    <div class="card-elegant">
        <div class="card-header bg-transparent border-0 py-3 px-4">
            <h5 class="mb-0">
                <i class="fas fa-list me-2"></i>Data Tamu
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">Event</th>
                            <th width="20%">Nama Tamu</th>
                            <th width="20%">Email</th>
                            <th width="12%">No. Kontak</th>
                            <th width="10%">Status</th>
                            <th width="18%">Waktu Hadir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($guests as $index => $guest)
                            <tr>
                                <td class="text-center fw-semibold">{{ $guests->firstItem() + $index }}</td>
                                <td>
                                    <span class="badge badge-custom" style="background-color: var(--info-pastel); color: white;">
                                        {{ $guest->event->nama_event }}
                                    </span>
                                </td>
                                <td class="fw-semibold">{{ $guest->nama }}</td>
                                <td>{{ $guest->email }}</td>
                                <td>{{ $guest->nomor_kontak ?? '-' }}</td>
                                <td>
                                    @if($guest->status_kehadiran == 'hadir')
                                        <span class="badge badge-custom badge-success-custom">
                                            <i class="fas fa-check me-1"></i>Hadir
                                        </span>
                                    @else
                                        <span class="badge badge-custom badge-warning-custom">
                                            <i class="fas fa-clock me-1"></i>Belum
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($guest->waktu_scan)
                                        <small>
                                            <i class="fas fa-calendar-check me-1" style="color: var(--success-pastel);"></i>
                                            {{ $guest->waktu_scan->format('d M Y H:i') }}
                                        </small>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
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

            @if($guests->hasPages())
            <div class="p-4 border-top">
                {{ $guests->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
