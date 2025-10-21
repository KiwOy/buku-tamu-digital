@extends('layouts.admin')

@section('content')
<div class="page-header">
    <h1 class="page-title">Edit Acara</h1>
    <p class="page-subtitle">Update informasi acara {{ $event->nama_event }}</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card card-modern">
            <div class="card-body">
                <form action="{{ route('admin.events.update', $event) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label for="nama_event" class="form-label">
                            <i class="fas fa-calendar-alt me-2"></i>Nama Acara
                        </label>
                        <input type="text" class="form-control @error('nama_event') is-invalid @enderror" 
                               id="nama_event" name="nama_event" value="{{ old('nama_event', $event->nama_event) }}" 
                               placeholder="Masukkan nama acara" required>
                        @error('nama_event')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="deskripsi" class="form-label">
                            <i class="fas fa-align-left me-2"></i>Deskripsi (Opsional)
                        </label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  id="deskripsi" name="deskripsi" rows="4" 
                                  placeholder="Deskripsi singkat tentang acara">{{ old('deskripsi', $event->deskripsi) }}</textarea>
                        @error('deskripsi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="lokasi" class="form-label">
                            <i class="fas fa-map-marker-alt me-2"></i>Lokasi
                        </label>
                        <input type="text" class="form-control @error('lokasi') is-invalid @enderror" 
                               id="lokasi" name="lokasi" value="{{ old('lokasi', $event->lokasi) }}" 
                               placeholder="Masukkan lokasi acara" required>
                        @error('lokasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label for="waktu_mulai" class="form-label">
                                    <i class="fas fa-clock me-2"></i>Waktu Mulai
                                </label>
                                <input type="datetime-local" class="form-control @error('waktu_mulai') is-invalid @enderror" 
                                       id="waktu_mulai" name="waktu_mulai" 
                                       value="{{ old('waktu_mulai', $event->waktu_mulai->format('Y-m-d\TH:i')) }}" required>
                                @error('waktu_mulai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label for="waktu_selesai" class="form-label">
                                    <i class="fas fa-clock me-2"></i>Waktu Selesai (Opsional)
                                </label>
                                <input type="datetime-local" class="form-control @error('waktu_selesai') is-invalid @enderror" 
                                       id="waktu_selesai" name="waktu_selesai" 
                                       value="{{ old('waktu_selesai', $event->waktu_selesai ? $event->waktu_selesai->format('Y-m-d\TH:i') : '') }}">
                                @error('waktu_selesai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="status" class="form-label">
                            <i class="fas fa-toggle-on me-2"></i>Status Acara
                        </label>
                        <select class="form-control @error('status') is-invalid @enderror" 
                                id="status" name="status" required>
                            <option value="draft" {{ old('status', $event->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="aktif" {{ old('status', $event->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="selesai" {{ old('status', $event->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update Acara
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
