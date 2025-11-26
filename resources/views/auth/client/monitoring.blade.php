@extends('layouts.client')

@section('title', 'Monitoring Real-time')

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

    .alert-elegant {
        border-radius: 12px;
        border: none;
        padding: 1rem 1.5rem;
    }

    .alert-info-custom {
        background: linear-gradient(135deg, var(--info-pastel) 0%, #C8E8F0 100%);
        color: white;
        border-left: 4px solid var(--primary-pastel);
    }

    .alert-warning-custom {
        background: linear-gradient(135deg, var(--warning-pastel) 0%, #FFEDC0 100%);
        color: var(--text-dark);
        border-left: 4px solid var(--primary-pastel);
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

    .refresh-spin {
        animation: spin 0.5s linear;
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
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
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="mb-3 mb-md-0">
            <h2><i class="fas fa-chart-line me-2"></i>Monitoring Real-time</h2>
            <p class="text-muted mb-0">Pantau kehadiran tamu secara langsung</p>
        </div>
        <button type="button" class="btn btn-custom btn-primary-custom" onclick="refreshData()">
            <i class="fas fa-sync-alt me-2" id="refreshIcon"></i>Refresh
        </button>
    </div>

    @if($selectedEvent)
        <!-- Event Info -->
        <div class="alert alert-elegant alert-info-custom mb-4">
            <div class="d-flex align-items-center">
                <i class="fas fa-calendar-check me-3 fs-4"></i>
                <div>
                    <strong>Event:</strong> {{ $selectedEvent->nama_event }}
                    <span class="opacity-75"> | {{ $selectedEvent->tanggal->format('d F Y') }}</span>
                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <div class="stats-card primary-border">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="mb-1 fw-bold" style="color: var(--primary-pastel);" id="totalGuests">{{ $totalGuests }}</h3>
                                <p class="text-muted mb-0 small">Total Tamu</p>
                            </div>
                            <i class="fas fa-users" style="font-size: 2.5rem; color: var(--info-pastel);"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="stats-card success-border">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="mb-1 fw-bold" style="color: var(--success-pastel);" id="attendedGuests">{{ $attendedGuests }}</h3>
                                <p class="text-muted mb-0 small">Sudah Hadir</p>
                            </div>
                            <i class="fas fa-check-circle" style="font-size: 2.5rem; color: var(--success-pastel);"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Guests Table -->
        <div class="card-elegant">
            <div class="card-header bg-transparent border-0 py-3 px-4">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i>Daftar Kehadiran
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th width="8%">No</th>
                                <th width="25%">Nama Tamu</th>
                                <th width="30%">Email</th>
                                <th width="15%">Status</th>
                                <th width="22%">Waktu Hadir</th>
                            </tr>
                        </thead>
                        <tbody id="guestsTable">
                            @forelse($guests as $index => $guest)
                                <tr>
                                    <td class="text-center fw-semibold">{{ $index + 1 }}</td>
                                    <td class="fw-semibold">{{ $guest->nama }}</td>
                                    <td>{{ $guest->email }}</td>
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
                                    <td colspan="5" class="empty-state">
                                        <i class="fas fa-inbox"></i>
                                        <p class="mb-0">Belum ada data tamu</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-elegant alert-warning-custom">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>Tidak ada event aktif saat ini.</strong> Silakan buat dan aktifkan event terlebih dahulu.
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
function refreshData() {
    const refreshIcon = document.getElementById('refreshIcon');
    refreshIcon.classList.add('refresh-spin');
    
    fetch('{{ route("client.monitoring.realtime") }}')
        .then(response => response.json())
        .then(data => {
            document.getElementById('totalGuests').textContent = data.total;
            document.getElementById('attendedGuests').textContent = data.attended;
            
            // Update table
            const tbody = document.getElementById('guestsTable');
            tbody.innerHTML = '';
            
            if (data.guests.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <p class="mb-0">Belum ada data tamu</p>
                        </td>
                    </tr>
                `;
                return;
            }
            
            data.guests.forEach((guest, index) => {
                const statusBadge = guest.status_kehadiran === 'hadir' 
                    ? '<span class="badge badge-custom badge-success-custom"><i class="fas fa-check me-1"></i>Hadir</span>'
                    : '<span class="badge badge-custom badge-warning-custom"><i class="fas fa-clock me-1"></i>Belum</span>';
                
                const waktuHadir = guest.waktu_scan 
                    ? `<small><i class="fas fa-calendar-check me-1" style="color: var(--success-pastel);"></i>${new Date(guest.waktu_scan).toLocaleString('id-ID', {day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit'})}</small>`
                    : '<span class="text-muted">-</span>';
                
                const row = `
                    <tr>
                        <td class="text-center fw-semibold">${index + 1}</td>
                        <td class="fw-semibold">${guest.nama}</td>
                        <td>${guest.email}</td>
                        <td>${statusBadge}</td>
                        <td>${waktuHadir}</td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
            
            refreshIcon.classList.remove('refresh-spin');
        })
        .catch(error => {
            console.error('Error:', error);
            refreshIcon.classList.remove('refresh-spin');
        });
}

// Auto refresh every 10 seconds
setInterval(refreshData, 10000);
</script>
@endsection
