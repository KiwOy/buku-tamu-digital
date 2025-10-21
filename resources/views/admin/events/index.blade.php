@extends('layouts.admin')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Kelola Acara</h1>
            <p class="page-subtitle">Kelola semua acara dan event Anda</p>
        </div>
        <a href="{{ route('admin.events.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Buat Acara Baru
        </a>
    </div>
</div>

<div class="row">
    @forelse($events as $event)
    <div class="col-lg-4 col-md-6 mb-4">
        <div class="card card-modern h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h5 class="card-title mb-0">{{ $event->nama_event }}</h5>
                    <span class="badge {{ $event->status === 'aktif' ? 'bg-success' : ($event->status === 'selesai' ? 'bg-secondary' : 'bg-warning') }}">
                        {{ ucfirst($event->status) }}
                    </span>
                </div>
                
                <div class="mb-3">
                    <p class="text-muted small mb-2">
                        <i class="fas fa-map-marker-alt me-2"></i>{{ $event->lokasi }}
                    </p>
                    <p class="text-muted small mb-2">
                        <i class="fas fa-calendar me-2"></i>{{ $event->waktu_mulai->format('d M Y, H:i') }}
                    </p>
                    @if($event->deskripsi)
                    <p class="text-muted small">{{ Str::limit($event->deskripsi, 100) }}</p>
                    @endif
                </div>

                <div class="row text-center mb-3">
                    <div class="col-6">
                        <div class="border-end">
                            <h6 class="mb-0">{{ $event->total_guests }}</h6>
                            <small class="text-muted">Total Tamu</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <h6 class="mb-0">{{ $event->attended_guests }}</h6>
                        <small class="text-muted">Hadir</small>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    @if($event->status !== 'aktif')
                    <form action="{{ route('admin.events.set-active', $event) }}" method="POST" class="flex-fill">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success btn-sm w-100">
                            <i class="fas fa-play me-1"></i>Aktifkan
                        </button>
                    </form>
                    @endif
                    
                    <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit"></i>
                    </a>
                    
                    <form action="{{ route('admin.events.destroy', $event) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" 
                                onclick="return confirm('Yakin hapus event ini?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="text-center py-5">
            <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
            <h5>Belum Ada Acara</h5>
            <p class="text-muted">Buat acara pertama Anda untuk mulai mengelola tamu</p>
            <a href="{{ route('admin.events.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Buat Acara Baru
            </a>
        </div>
    </div>
    @endforelse
</div>
@endsection
