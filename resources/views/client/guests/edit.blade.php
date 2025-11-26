@extends('layouts.client')

@section('title', 'Edit Tamu')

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

    .form-label {
        font-weight: 600;
        color: var(--primary-pastel);
        margin-bottom: 0.6rem;
        font-size: 0.95rem;
    }

    .form-label .text-danger {
        color: #FFB4B4 !important;
    }

    .form-control, .form-select {
        border: 1px solid #E8E8E8;
        border-radius: 10px;
        padding: 0.7rem 1rem;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background-color: white;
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
        color: white;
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
        .page-header h2 {
            font-size: 1.6rem;
        }

        .btn-custom {
            padding: 0.6rem 1.5rem;
            font-size: 0.9rem;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="mb-3 mb-md-0">
            <h2><i class="fas fa-user-edit me-2"></i>Edit Data Tamu</h2>
            <p class="text-muted mb-0">Perbarui informasi tamu: <strong>{{ $guest->nama }}</strong></p>
        </div>
        <a href="{{ route('client.guests.index') }}" class="btn btn-custom btn-secondary-custom">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card-elegant">
                <div class="card-header bg-transparent border-0 py-3 px-4">
                    <h5 class="mb-0">
                        <i class="fas fa-id-card me-2"></i>Informasi Tamu
                    </h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('client.guests.update', $guest) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="event_id" class="form-label">
                                <i class="fas fa-calendar-alt me-2" style="color: var(--warning-pastel);"></i>
                                Pilih Event <span class="text-danger">*</span>
                            </label>
                            <select name="event_id" id="event_id" class="form-select @error('event_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Event --</option>
                                @foreach($events as $event)
                                    <option value="{{ $event->id }}" {{ old('event_id', $guest->event_id) == $event->id ? 'selected' : '' }}>
                                        {{ $event->nama_event }}
                                    </option>
                                @endforeach
                            </select>
                            @error('event_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="nama" class="form-label">
                                <i class="fas fa-user me-2" style="color: var(--warning-pastel);"></i>
                                Nama Lengkap <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   name="nama" 
                                   id="nama" 
                                   class="form-control @error('nama') is-invalid @enderror" 
                                   value="{{ old('nama', $guest->nama) }}" 
                                   placeholder="Masukkan nama lengkap"
                                   required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="nomor_kontak" class="form-label">
                                <i class="fas fa-phone me-2" style="color: var(--warning-pastel);"></i>
                                Nomor Kontak <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   name="nomor_kontak" 
                                   id="nomor_kontak" 
                                   class="form-control @error('nomor_kontak') is-invalid @enderror" 
                                   value="{{ old('nomor_kontak', $guest->nomor_kontak) }}" 
                                   placeholder="Contoh: 08123456789"
                                   required>
                            @error('nomor_kontak')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>Format: 08xxxxxxxxxx
                            </small>
                        </div>

                        <div class="mb-4">
                            <label for="alamat" class="form-label">
                                <i class="fas fa-map-marker-alt me-2" style="color: var(--warning-pastel);"></i>
                                Alamat Lengkap <span class="text-danger">*</span>
                            </label>
                            <textarea name="alamat" 
                                      id="alamat" 
                                      class="form-control @error('alamat') is-invalid @enderror" 
                                      rows="3" 
                                      placeholder="Masukkan alamat lengkap"
                                      required>{{ old('alamat', $guest->alamat) }}</textarea>
                            @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex flex-column flex-sm-row justify-content-end gap-3">
                            <a href="{{ route('client.guests.index') }}" class="btn btn-custom btn-secondary-custom">
                                <i class="fas fa-times me-2"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-custom btn-primary-custom">
                                <i class="fas fa-save me-2"></i>Update Tamu
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
