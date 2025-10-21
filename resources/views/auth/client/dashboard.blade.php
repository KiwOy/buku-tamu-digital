@extends('layouts.client')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Client Dashboard</h2>
            <p class="text-muted">Selamat datang, {{ Auth::user()->name }}!</p>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0">{{ $totalEvents }}</h3>
                            <p class="text-muted mb-0">Total Event</p>
                        </div>
                        <i class="bi bi-calendar-event fs-1 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0">{{ $totalGuests }}</h3>
                            <p class="text-muted mb-0">Total Tamu</p>
                        </div>
                        <i class="bi bi-people fs-1 text-success"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0">{{ $attendedGuests }}</h3>
                            <p class="text-muted mb-0">Sudah Hadir</p>
                        </div>
                        <i class="bi bi-check-circle fs-1 text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Event Info -->
    @if($activeEvent)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-star me-2"></i>Event Aktif</h5>
            </div>
            <div class="card-body">
                <h4>{{ $activeEvent->nama_event }}</h4>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Tanggal:</strong> {{ $activeEvent->tanggal->format('d F Y') }}</p>
                        <p class="mb-1"><strong>Waktu:</strong> {{ $activeEvent->waktu_mulai->format('H:i') }} - {{ $activeEvent->waktu_selesai->format('H:i') }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Lokasi:</strong> {{ $activeEvent->lokasi }}</p>
                        <p class="mb-1"><strong>Status:</strong> <span class="badge bg-success">{{ ucfirst($activeEvent->status) }}</span></p>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('client.monitoring.index') }}" class="btn btn-primary">
                        <i class="bi bi-activity me-2"></i>Monitoring Real-time
                    </a>
                </div>
            </div>
        </div>
    @endif

    <!-- Events List -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">Semua Event Anda</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nama Event</th>
                            <th>Tanggal</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Total Tamu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($events as $event)
                            <tr>
                                <td>{{ $event->nama_event }}</td>
                                <td>{{ $event->tanggal->format('d M Y') }}</td>
                                <td>{{ $event->lokasi }}</td>
                                <td>
                                    <span class="badge bg-{{ $event->status == 'aktif' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($event->status) }}
                                    </span>
                                </td>
                                <td>{{ $event->guests->count() }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">Belum ada event</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
    