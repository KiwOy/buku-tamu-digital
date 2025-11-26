@extends('layouts.admin')

@section('title', 'Tambah Tamu')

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

    h1, h2 {
        font-family: 'Playfair Display', serif;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .page-header {
        margin-bottom: 2rem;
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
        <h1 class="page-title">Tambah Tamu Baru</h1>
        <p class="page-subtitle">Isi informasi tamu yang akan diundang ke acara</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card-elegant">
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('admin.guests.store') }}" method="POST">
                        @csrf
                        
                        {{-- Pilih Event --}}
                        <div class="mb-4">
                            <label for="event_id" class="form-label">
                                <i class="fas fa-calendar-alt me-2"></i>Event <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('event_id') is-invalid @enderror" 
                                    id="event_id" 
                                    name="event_id" 
                                    required>
                                <option value="">Pilih Event</option>
                                @foreach($events as $event)
                                    <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>
                                        {{ $event->nama_event }}
                                    </option>
                                @endforeach
                            </select>
                            @error('event_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <!-- Nama Lengkap -->
                        <div class="mb-4">
                            <label for="nama" class="form-label">
                                <i class="fas fa-user me-2"></i>Nama Lengkap <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('nama') is-invalid @enderror" 
                                   id="nama" 
                                   name="nama" 
                                   value="{{ old('nama') }}" 
                                   placeholder="Masukkan nama lengkap" 
                                   required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Nomor Kontak -->
                        <div class="mb-4">
                            <label for="nomor_kontak" class="form-label">
                                <i class="fas fa-phone me-2"></i>Nomor Kontak <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('nomor_kontak') is-invalid @enderror" 
                                   id="nomor_kontak" 
                                   name="nomor_kontak" 
                                   value="{{ old('nomor_kontak') }}" 
                                   placeholder="Contoh: 08123456789" 
                                   required>
                            @error('nomor_kontak')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Alamat -->
                        <div class="mb-4">
                            <label for="alamat" class="form-label">
                                <i class="fas fa-map-marker-alt me-2"></i>Alamat <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                      id="alamat" 
                                      name="alamat" 
                                      rows="4" 
                                      placeholder="Masukkan alamat lengkap" 
                                      required>{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4" style="border-color: var(--accent-pastel); opacity: 0.3;">

                        <!-- Buttons -->
                        <div class="d-flex flex-column flex-sm-row justify-content-between gap-3">
                            <a href="{{ route('admin.guests.index') }}" class="btn btn-custom btn-secondary-custom">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-custom btn-primary-custom">
                                <i class="fas fa-save me-2"></i>Simpan Tamu
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
