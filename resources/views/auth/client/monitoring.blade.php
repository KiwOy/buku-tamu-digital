@extends('layouts.client')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-activity me-2"></i>Monitoring Real-time</h2>
        <button type="button" class="btn btn-primary" onclick="refreshData()">
            <i class="bi bi-arrow-clockwise me-2"></i>Refresh
        </button>
    </div>

    @if($selectedEvent)
        <!-- Event Info -->
        <div class="alert alert-info">
            <strong>Event: {{ $selectedEvent->nama_event }}</strong> - 
            {{ $selectedEvent->tanggal->format('d F Y') }}
        </div>

        <!-- Stats -->
        <div class="row g-4 mb-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="mb-0" id="totalGuests">{{ $totalGuests }}</h3>
                                <p class="text-muted mb-0">Total Tamu</p>
                            </div>
                            <i class="bi bi-people fs-1 text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="mb-0" id="attendedGuests">{{ $attendedGuests }}</h3>
                                <p class="text-muted mb-0">Sudah Hadir</p>
                            </div>
                            <i class="bi bi-check-circle fs-1 text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Guests Table -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Daftar Kehadiran</h5>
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
                                <th>Waktu Hadir</th>
                            </tr>
                        </thead>
                        <tbody id="guestsTable">
                            @forelse($guests as $index => $guest)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $guest->nama }}</td>
                                    <td>{{ $guest->email }}</td>
                                    <td>
                                        <span class="badge bg-{{ $guest->status_kehadiran == 'hadir' ? 'success' : 'warning' }}">
                                            {{ ucfirst($guest->status_kehadiran) }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ $guest->waktu_scan ? $guest->waktu_scan->format('d M Y H:i') : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Belum ada data tamu</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-warning">
            Tidak ada event aktif saat ini.
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
function refreshData() {
    fetch('{{ route("client.monitoring.realtime") }}')
        .then(response => response.json())
        .then(data => {
            document.getElementById('totalGuests').textContent = data.total;
            document.getElementById('attendedGuests').textContent = data.attended;
            
            // Update table
            const tbody = document.getElementById('guestsTable');
            tbody.innerHTML = '';
            
            if (data.guests.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center">Belum ada data tamu</td></tr>';
                return;
            }
            
            data.guests.forEach((guest, index) => {
                const row = `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${guest.nama}</td>
                        <td>${guest.email}</td>
                        <td>
                            <span class="badge bg-${guest.status_kehadiran === 'hadir' ? 'success' : 'warning'}">
                                ${guest.status_kehadiran}
                            </span>
                        </td>
                        <td>${guest.waktu_scan ? new Date(guest.waktu_scan).toLocaleString('id-ID') : '-'}</td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
        })
        .catch(error => console.error('Error:', error));
}

// Auto refresh every 10 seconds
setInterval(refreshData, 10000);
</script>
@endsection
