@extends('layouts.client')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="bi bi-people me-2"></i>Daftar Tamu</h2>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Event</th>
                            <th>Nama Tamu</th>
                            <th>Email</th>
                            <th>No. Kontak</th>
                            <th>Status</th>
                            <th>Waktu Hadir</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($guests as $index => $guest)
                            <tr>
                                <td>{{ $guests->firstItem() + $index }}</td>
                                <td>{{ $guest->event->nama_event }}</td>
                                <td>{{ $guest->nama }}</td>
                                <td>{{ $guest->email }}</td>
                                <td>{{ $guest->nomor_kontak ?? '-' }}</td>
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
                                <td colspan="7" class="text-center">Belum ada data tamu</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $guests->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
