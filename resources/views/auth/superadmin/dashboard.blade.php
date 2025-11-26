@extends('layouts.superadmin')

@section('title', 'Super Admin Dashboard')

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

    .icon-box.warning {
        background: linear-gradient(135deg, rgba(255, 229, 180, 0.15) 0%, rgba(255, 237, 192, 0.15) 100%);
        color: var(--warning-pastel);
    }

    .icon-box.info {
        background: linear-gradient(135deg, rgba(176, 224, 230, 0.15) 0%, rgba(200, 232, 240, 0.15) 100%);
        color: var(--info-pastel);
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

    .badge-primary-custom {
        background-color: var(--primary-pastel);
        color: white;
    }

    .badge-info-custom {
        background-color: var(--info-pastel);
        color: white;
    }

    .badge-success-custom {
        background-color: var(--success-pastel);
        color: white;
    }

    .badge-danger-custom {
        background-color: #FFB4B4;
        color: white;
    }

    .badge-secondary-custom {
        background-color: #E8E8E8;
        color: var(--text-dark);
    }

    .empty-state {
        text-align: center;
        padding: 2rem;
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
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">
    <div class="page-header mb-4">
        <h2><i class="fas fa-crown me-2"></i>Super Admin Dashboard</h2>
        <p class="text-muted mb-0">Monitoring seluruh sistem dan pengguna</p>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stats-card primary-border">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-1 fw-bold" style="color: var(--primary-pastel);">{{ $totalUsers }}</h3>
                            <p class="text-muted mb-0 small">Total Users</p>
                        </div>
                        <div class="icon-box primary">
                            <i class="fas fa-users" style="font-size: 1.5rem;"></i>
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
                            <h3 class="mb-1 fw-bold" style="color: var(--success-pastel);">{{ $totalEO }}</h3>
                            <p class="text-muted mb-0 small">Event Organizers</p>
                        </div>
                        <div class="icon-box success">
                            <i class="fas fa-calendar-check" style="font-size: 1.5rem;"></i>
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
                            <h3 class="mb-1 fw-bold" style="color: var(--warning-pastel);">{{ $totalClients }}</h3>
                            <p class="text-muted mb-0 small">Clients</p>
                        </div>
                        <div class="icon-box warning">
                            <i class="fas fa-briefcase" style="font-size: 1.5rem;"></i>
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
                            <h3 class="mb-1 fw-bold" style="color: var(--info-pastel);">{{ $totalEvents }}</h3>
                            <p class="text-muted mb-0 small">Total Events</p>
                        </div>
                        <div class="icon-box info">
                            <i class="fas fa-calendar-alt" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Users & Events -->
    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card-elegant">
                <div class="card-header bg-transparent border-0 py-3 px-4">
                    <h5 class="mb-0">
                        <i class="fas fa-user-clock me-2"></i>Recent Users
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th width="45%">Name</th>
                                    <th width="30%">Role</th>
                                    <th width="25%">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentUsers as $user)
                                    <tr>
                                        <td class="fw-semibold">{{ $user->name }}</td>
                                        <td>
                                            @if($user->role == 'event_organizer')
                                                <span class="badge badge-custom badge-primary-custom">
                                                    <i class="fas fa-calendar-check me-1"></i>
                                                    Event Organizer
                                                </span>
                                            @else
                                                <span class="badge badge-custom badge-info-custom">
                                                    <i class="fas fa-user me-1"></i>
                                                    Client
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($user->is_active)
                                                <span class="badge badge-custom badge-success-custom">
                                                    <i class="fas fa-check-circle me-1"></i>Active
                                                </span>
                                            @else
                                                <span class="badge badge-custom badge-danger-custom">
                                                    <i class="fas fa-times-circle me-1"></i>Inactive
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="empty-state">
                                            <i class="fas fa-inbox"></i>
                                            <p class="mb-0">No users yet</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card-elegant">
                <div class="card-header bg-transparent border-0 py-3 px-4">
                    <h5 class="mb-0">
                        <i class="fas fa-calendar-plus me-2"></i>Recent Events
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th width="40%">Event</th>
                                    <th width="35%">Organizer</th>
                                    <th width="25%">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentEvents as $event)
                                    <tr>
                                        <td class="fw-semibold">{{ $event->nama_event }}</td>
                                        <td>{{ $event->organizer->name ?? 'N/A' }}</td>
                                        <td>
                                            @if($event->status == 'aktif')
                                                <span class="badge badge-custom badge-success-custom">
                                                    <i class="fas fa-play-circle me-1"></i>Aktif
                                                </span>
                                            @else
                                                <span class="badge badge-custom badge-secondary-custom">
                                                    <i class="fas fa-pause-circle me-1"></i>{{ ucfirst($event->status) }}
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="empty-state">
                                            <i class="fas fa-inbox"></i>
                                            <p class="mb-0">No events yet</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
