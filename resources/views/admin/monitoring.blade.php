@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Monitoring Kehadiran</h2>
</div>

@if($activeEvent)
    <div class="alert alert-info">
        <strong>Event Aktif:</strong> {{ $activeEvent->nama_event }} 
        <span class="text-muted">| {{ $activeEvent->tanggal }}</span>
    </div>
    
    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0">{{ $totalGuests }}</h3>
                            <p class="text-muted mb-0">Total Tamu</p>
                        </div>
                        <i class="bi bi-people fs-1 text-primary"></i>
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
                        <i class="bi bi-person-check fs-1 text-success"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="mb-0">{{ $notAttendedGuests }}</h3>
                            <p class="text-muted mb-0">Belum Hadir</p>
                        </div>
                        <i class="bi bi-person-x fs-1 text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Table Data Tamu -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">Daftar Kehadiran Tamu</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Tamu</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Waktu Kehadiran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($guests as $index => $guest)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $guest->nama }}</td>
                            <td>{{ $guest->email }}</td>
                            <td>
                                @if($guest->status == 'hadir')
                                    <span class="badge bg-success">Hadir</span>
                                @else
                                    <span class="badge bg-warning">Belum Hadir</span>
                                @endif
                            </td>
                            <td>
                                @if($guest->status == 'hadir' && $guest->updated_at)
                                    {{ $guest->updated_at->format('d/m/Y H:i') }}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada data tamu</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@else
    <div class="alert alert-warning">
        <i class="bi bi-exclamation-triangle"></i>
        Tidak ada event aktif saat ini. Silakan buat dan aktifkan event terlebih dahulu.
    </div>
@endif
@endsection
