@extends('layouts.admin')

@section('title', 'Kelola Event')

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

    .event-card {
        background: white;
        border: none;
        border-radius: 16px;
        box-shadow: var(--shadow-soft);
        transition: all 0.3s ease;
        height: 100%;
    }

    .event-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(124, 106, 162, 0.2);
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

    .stats-box {
        background: linear-gradient(135deg, var(--info-pastel) 0%, #C8E8F0 100%);
        border-radius: 12px;
        padding: 1rem;
    }

    .btn-action-small {
        padding: 0.4rem 1rem;
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 500;
        border: none;
        transition: all 0.3s ease;
    }

    .btn-edit {
        background-color: var(--warning-pastel);
        color: var(--text-dark);
    }

    .btn-edit:hover {
        background-color: #FFD890;
        transform: translateY(-2px);
    }

    .btn-delete {
        background-color: #FFB4B4;
        color: white;
    }

    .btn-delete:hover {
        background-color: #FF9494;
        transform: translateY(-2px);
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
    <div class="page-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="mb-3 mb-md-0">
            <h2><i class="fas fa-calendar-alt me-2"></i>Kelola Event</h2>
            <p class="text-muted mb-0">Manajemen acara dan event Anda</p>
        </div>
        <a href="{{ route('admin.events.create') }}" class="btn btn-custom btn-primary-custom">
            <i class="fas fa-plus-circle me-2"></i>Buat Event Baru
        </a>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px; border: none;">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- Events Container --}}
    <div class="card-elegant">
        <div class="card-header bg-transparent border-0 py-3 px-4">
            <h5 class="mb-0">
                <i class="fas fa-list me-2"></i>Daftar Event
            </h5>
        </div>
        <div class="card-body p-4">
            @if(isset($events) && $events->isEmpty())
            <div class="empty-state">
                <i class="fas fa-calendar-times"></i>
                <p class="mb-0">Belum ada event. Klik "Buat Event Baru" untuk memulai.</p>
            </div>
            @else
            <div class="row g-3">
                @foreach($events as $event)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="event-card">
                        <div class="card-body p-4">
                            {{-- Header with Title & Status --}}
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h5 class="card-title mb-0 fw-bold" style="color: var(--primary-pastel);">
                                    {{ $event->nama_event }}
                                </h5>
                                {{-- Status Badge --}}
                                @if($event->status == 'aktif')
                                    <span class="badge badge-custom badge-success-custom">
                                        <i class="fas fa-check-circle me-1"></i>Aktif
                                    </span>
                                @elseif($event->status == 'draft')
                                    <span class="badge badge-custom badge-warning-custom">
                                        <i class="fas fa-edit me-1"></i>Draft
                                    </span>
                                @else
                                    <span class="badge badge-custom badge-secondary-custom">
                                        <i class="fas fa-check me-1"></i>Selesai
                                    </span>
                                @endif
                            </div>

                            {{-- Event Details --}}
                            <div class="mb-3">
                                <p class="text-muted mb-2">
                                    <i class="fas fa-map-marker-alt me-2" style="color: var(--secondary-pastel);"></i>
                                    {{ $event->lokasi }}
                                </p>
                                <p class="text-muted mb-2">
                                    <i class="fas fa-clock me-2" style="color: var(--warning-pastel);"></i>
                                    {{ $event->waktu_mulai->format('d M Y, H:i') }} WIB
                                </p>
                                @if($event->deskripsi)
                                <p class="text-muted small mb-0">
                                    <i class="fas fa-align-left me-2" style="color: var(--info-pastel);"></i>
                                    {{ Str::limit($event->deskripsi, 60) }}
                                </p>
                                @endif
                            </div>

                            {{-- Guest Statistics --}}
                            <div class="stats-box mb-3">
                                <div class="row text-center">
                                    <div class="col-6">
                                        <div class="fw-bold" style="font-size: 1.5rem; color: white;">
                                            {{ $event->total_guests ?? 0 }}
                                        </div>
                                        <small style="color: rgba(255,255,255,0.9);">Total Tamu</small>
                                    </div>
                                    <div class="col-6">
                                        <div class="fw-bold" style="font-size: 1.5rem; color: white;">
                                            {{ $event->attended_guests ?? 0 }}
                                        </div>
                                        <small style="color: rgba(255,255,255,0.9);">Hadir</small>
                                    </div>
                                </div>
                            </div>

                            {{-- Action Buttons --}}
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.events.edit', $event->id) }}" 
                                   class="btn btn-action-small btn-edit flex-fill">
                                    <i class="fas fa-edit me-1"></i>Edit
                                </a>
                                <form action="{{ route('admin.events.destroy', $event->id) }}" 
                                      method="POST" 
                                      onsubmit="return confirm('Yakin ingin menghapus event ini?')"
                                      class="flex-fill">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-action-small btn-delete w-100">
                                        <i class="fas fa-trash me-1"></i>Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if(isset($events) && $events->hasPages())
            <div class="mt-4">
                {{ $events->links() }}
            </div>
            @endif
            @endif
        </div>
    </div>
</div>
@endsection
