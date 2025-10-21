@extends('layouts.client')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-file-earmark-text me-2"></i>Laporan Event</h2>
        @if($selectedEvent)
            <a href="{{ route('client.reports.export', $selectedEvent) }}" class="btn btn-success">
                <i class="bi bi-download me-2"></i>Export CSV
            </a>
        @endif
    </div>

    @if($selectedEvent)
        <!-- Event Selector -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <label class="form-label">Pilih Event:</label>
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
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <i class="bi bi-people fs-1 text-primary"></i>
                        <h3 class="mt-2">{{ $totalGuests }}</h3>
                        <p class="text-muted mb-0">Total Tamu</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <i class="bi bi-check-circle fs-1 text-success"></i>
                        <h3 class="mt-2">{{ $attendedGuests }}</h3>
                        <p class="text-muted mb-0">Sudah Hadir</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <i class="bi bi-x-circle fs-1 text-warning"></i>
                        <h3 class="mt-2">{{ $notAttendedGuests }}</h3>
                        <p class="text-muted mb-0">Belum Hadir</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card border-0 shadow-sm text-center">
                    <div class="card-body">
                        <i class="bi bi-graph-up fs-1 text-info"></i>
                        <h3 class="mt-2">{{ $attendanceRate }}%</h3>
                        <p class="text-muted mb-0">Tingkat Kehadiran</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Attendance -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">10 Tamu Terakhir yang Hadir</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Waktu Hadir</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentAttendance as $index => $guest)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $guest->nama }}</td>
                                    <td>{{ $guest->email }}</td>
                                    <td>{{ $guest->waktu_scan->format('d M Y H:i:s') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">Belum ada tamu yang hadir</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-warning">
            Belum ada event yang terdaftar.
        </div>
    @endif
</div>
@endsection
