@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1">Dashboard</h2>
            <p class="text-muted mb-0">Selamat datang, {{ Auth::user()->name }}!</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <!-- Total Events -->
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-uppercase text-muted small mb-2" style="font-size: 0.75rem; font-weight: 600;">Total Events</p>
                            <h3 class="mb-0 fw-bold">{{ $totalEvents ?? 0 }}</h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded">
                            <i class="fas fa-calendar text-primary" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Active Events -->
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-uppercase text-muted small mb-2" style="font-size: 0.75rem; font-weight: 600;">Event Aktif</p>
                            <h3 class="mb-0 fw-bold">{{ $activeEvents ?? 0 }}</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <i class="fas fa-check-circle text-success" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Guests -->
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-uppercase text-muted small mb-2" style="font-size: 0.75rem; font-weight: 600;">Total Tamu</p>
                            <h3 class="mb-0 fw-bold">{{ $totalGuests ?? 0 }}</h3>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded">
                            <i class="fas fa-users text-info" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Check-ins Today -->
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="text-uppercase text-muted small mb-2" style="font-size: 0.75rem; font-weight: 600;">Check-ins Hari Ini</p>
                            <h3 class="mb-0 fw-bold">{{ $todayCheckIns ?? 0 }}</h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded">
                            <i class="fas fa-user-check text-warning" style="font-size: 1.5rem;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Events & Recent Guests -->
    <div class="row g-3 mb-4">
        <!-- Recent Events -->
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 fw-semibold">Event Terbaru</h5>
                    <a href="{{ route('admin.events.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    @if(($recentEvents ?? collect())->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-calendar-times fa-3x mb-3 opacity-25"></i>
                            <p class="mb-0">Belum ada event</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0 px-3">Nama Event</th>
                                        <th class="border-0">Tanggal</th>
                                        <th class="border-0">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentEvents as $event)
                                        <tr>
                                            <td class="px-3">{{ $event->nama_event }}</td>
                                            <td>{{ $event->waktu_mulai->format('d M Y') }}</td>
                                            <td>
                                                <span class="badge 
                                                    @if($event->status == 'aktif') bg-success
                                                    @elseif($event->status == 'draft') bg-warning text-dark
                                                    @else bg-secondary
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

        <!-- Recent Guests -->
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center py-3">
                    <h5 class="mb-0 fw-semibold">Tamu Terbaru</h5>
                    <a href="{{ route('admin.guests.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body p-0">
                    @if(($recentGuests ?? collect())->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-user-times fa-3x mb-3 opacity-25"></i>
                            <p class="mb-0">Belum ada tamu</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0 px-3">Nama</th>
                                        <th class="border-0">Event</th>
                                        <th class="border-0">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentGuests as $guest)
                                        <tr>
                                            <td class="px-3">{{ $guest->nama }}</td>
                                            <td>{{ Str::limit($guest->event->nama_event ?? 'N/A', 20) }}</td>
                                            <td>
                                                <span class="badge {{ $guest->status_kehadiran == 'hadir' ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ ucfirst($guest->status_kehadiran) }}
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

    <!-- Quick Actions -->
    <div class="row g-3">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-semibold">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-12 col-sm-6 col-lg-3">
                            <a href="{{ route('admin.events.create') }}" class="btn btn-primary w-100 py-3">
                                <i class="fas fa-plus me-2"></i> Buat Event Baru
                            </a>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <a href="{{ route('admin.guests.create') }}" class="btn btn-success w-100 py-3">
                                <i class="fas fa-user-plus me-2"></i> Tambah Tamu
                            </a>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <a href="{{ route('admin.events.index') }}" class="btn btn-info w-100 py-3">
                                <i class="fas fa-list me-2"></i> Kelola Event
                            </a>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <a href="{{ route('admin.guests.index') }}" class="btn btn-secondary w-100 py-3">
                                <i class="fas fa-users me-2"></i> Kelola Tamu
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
