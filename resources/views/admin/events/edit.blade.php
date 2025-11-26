@extends('layouts.admin')

@section('title', 'Edit Acara')

@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">

<style>
    :root {
        --primary-pastel: #7C6AA2;
        --secondary-pastel: #F7CAC9;
        --accent-pastel: #FFE5B4;
        --bg-warm: #F0E9DF;
        --text-dark: #4A4A4A;
        --shadow-soft: 0 2px 8px rgba(140, 131, 177, 0.12);
    }

    body {
        background-color: var(--bg-warm);
        font-family: 'Montserrat', sans-serif;
        color: var(--text-dark);
    }

    h1, h2, h3 {
        font-family: 'Playfair Display', serif;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .page-header {
        margin-bottom: 2rem;
        padding-bottom: 1rem;
    }

    .page-title {
        font-size: 2.2rem;
        color: var(--primary-pastel);
        margin-bottom: 0.5rem;
    }

    .page-subtitle {
        font-size: 1.05rem;
        color: #888;
        font-weight: 400;
    }

    .card-elegant {
        background: #FFF8E7;
        border: none;
        border-radius: 16px;
        box-shadow: var(--shadow-soft);
    }

    .form-label {
        font-weight: 500;
        color: var(--primary-pastel);
        margin-bottom: 0.6rem;
        font-size: 0.95rem;
    }

    .form-label i {
        color: var(--accent-pastel);
    }

    .form-control, .form-select {
        border: 1px solid #E8E8E8;
        border-radius: 10px;
        padding: 0.7rem 1rem;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background-color: #FEFEFE;
    }

    .form-control:focus, .form-select:focus {
        border-color: var(--primary-pastel);
        box-shadow: 0 0 0 0.15rem rgba(124, 106, 162, 0.15);
        background-color: white;
    }

    .btn-custom {
        font-family: 'Montserrat', sans-serif;
        font-weight: 500;
        padding: 0.7rem 2rem;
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

    .btn-secondary-custom {
        background: #E8E8E8;
        color: var(--text-dark);
    }

    .btn-secondary-custom:hover {
        background: #D0D0D0;
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .page-title {
            font-size: 1.6rem;
        }
        .page-subtitle {
            font-size: 0.95rem;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">
    <div class="page-header text-center">
        <h1 class="page-title">Edit Acara</h1>
        <p class="page-subtitle">Perbarui informasi acara: <strong>{{ $event->nama_event }}</strong></p>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-lg-10 col-xl-8">
            <div class="card-elegant">
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('admin.events.update', $event) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label for="nama_event" class="form-label">
                                <i class="fas fa-calendar-event me-2"></i>Nama Acara
                            </label>
                            <input type="text" 
                                   class="form-control @error('nama_event') is-invalid @enderror" 
                                   id="nama_event" 
                                   name="nama_event" 
                                   value="{{ old('nama_event', $event->nama_event) }}" 
                                   placeholder="Masukkan nama acara" 
                                   required>
                            @error('nama_event')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="deskripsi" class="form-label">
                                <i class="fas fa-align-left me-2"></i>Deskripsi <span class="text-muted">(Opsional)</span>
                            </label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                      id="deskripsi" 
                                      name="deskripsi" 
                                      rows="4" 
                                      placeholder="Deskripsi singkat tentang acara">{{ old('deskripsi', $event->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="lokasi" class="form-label">
                                <i class="fas fa-map-marker-alt me-2"></i>Lokasi Acara
                            </label>
                            <input type="text" 
                                   class="form-control @error('lokasi') is-invalid @enderror" 
                                   id="lokasi" 
                                   name="lokasi" 
                                   value="{{ old('lokasi', $event->lokasi) }}" 
                                   placeholder="Masukkan lokasi acara" 
                                   required>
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
                                    <input type="datetime-local" 
                                           class="form-control @error('waktu_mulai') is-invalid @enderror" 
                                           id="waktu_mulai" 
                                           name="waktu_mulai" 
                                           value="{{ old('waktu_mulai', $event->waktu_mulai->format('Y-m-d\TH:i')) }}" 
                                           required>
                                    @error('waktu_mulai')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-4">
                                    <label for="waktu_selesai" class="form-label">
                                        <i class="fas fa-clock me-2"></i>Waktu Selesai <span class="text-muted">(Opsional)</span>
                                    </label>
                                    <input type="datetime-local" 
                                           class="form-control @error('waktu_selesai') is-invalid @enderror" 
                                           id="waktu_selesai" 
                                           name="waktu_selesai" 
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
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" 
                                    name="status" 
                                    required>
                                <option value="draft" {{ old('status', $event->status) == 'draft' ? 'selected' : '' }}>📝 Draft</option>
                                <option value="aktif" {{ old('status', $event->status) == 'aktif' ? 'selected' : '' }}>✅ Aktif</option>
                                <option value="selesai" {{ old('status', $event->status) == 'selesai' ? 'selected' : '' }}>🏁 Selesai</option>
                            </select>
                            <div class="form-text">
                                <small>Draft: Belum dipublikasi | Aktif: Sedang berlangsung | Selesai: Sudah berakhir</small>
                            </div>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4" style="border-color: var(--accent-pastel); opacity: 0.3;">

                        <div class="d-flex flex-column flex-sm-row justify-content-between gap-3">
                            <a href="{{ route('admin.events.index') }}" class="btn btn-custom btn-secondary-custom">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-custom btn-primary-custom">
                                <i class="fas fa-check-circle me-2"></i>Update Acara
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
