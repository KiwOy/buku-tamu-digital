@extends('layouts.admin')

@section('title', 'Import Data Tamu')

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

    h1, h2, h5 {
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
    }

    .card-elegant {
        background: #FFF8E7;
        border: none;
        border-radius: 16px;
        box-shadow: var(--shadow-soft);
    }

    .card-header-custom {
        border: none;
        border-radius: 16px 16px 0 0;
        padding: 1.25rem;
        color: white;
    }

    .card-header-primary {
        background: linear-gradient(135deg, var(--primary-pastel) 0%, #9B89C0 100%);
    }

    .card-header-success {
        background: linear-gradient(135deg, var(--success-pastel) 0%, #C8F0D0 100%);
    }

    .card-header-info {
        background: linear-gradient(135deg, var(--info-pastel) 0%, #C8E8F0 100%);
    }

    .card-header-warning {
        background: linear-gradient(135deg, var(--warning-pastel) 0%, #FFEDC0 100%);
    }

    .card-header-custom h5 {
        margin-bottom: 0;
        color: white;
        font-size: 1.1rem;
    }

    .form-label {
        font-weight: 500;
        color: var(--primary-pastel);
        margin-bottom: 0.6rem;
        font-size: 0.95rem;
    }

    .form-label i {
        color: var(--warning-pastel);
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

    .btn-success-custom {
        background: var(--success-pastel);
        color: white;
    }

    .btn-success-custom:hover {
        background: #A0D8B0;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(184, 232, 192, 0.25);
    }

    .btn-secondary-custom {
        background: #E8E8E8;
        color: var(--text-dark);
    }

    .btn-secondary-custom:hover {
        background: #D0D0D0;
        transform: translateY(-2px);
    }

    .alert-elegant {
        border-radius: 12px;
        border: none;
        padding: 1rem 1.5rem;
    }

    code {
        background-color: #F0E9DF;
        padding: 3px 8px;
        border-radius: 6px;
        font-size: 0.88em;
        color: var(--primary-pastel);
        font-weight: 500;
    }

    ol li, ul li {
        margin-bottom: 0.5rem;
        line-height: 1.6;
    }

    .info-box {
        background: white;
        border-left: 4px solid var(--warning-pastel);
        border-radius: 10px;
        padding: 1rem;
    }

    @media (max-width: 768px) {
        .page-title {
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
    <div class="page-header d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <h2 class="page-title">
            <i class="fas fa-file-excel me-2"></i>Import Data Tamu
        </h2>
        <a href="{{ route('admin.guests.index') }}" class="btn btn-custom btn-secondary-custom mt-3 mt-md-0">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    {{-- Alert Success --}}
    @if(session('success'))
        <div class="alert alert-success alert-elegant alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Alert Error --}}
    @if(session('error'))
        <div class="alert alert-danger alert-elegant alert-dismissible fade show">
            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            {{-- Form Import --}}
            <div class="card-elegant mb-4">
                <div class="card-header-custom card-header-primary">
                    <h5><i class="fas fa-upload me-2"></i>Upload File Excel/CSV</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('admin.guests.import') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        {{-- Pilih Event --}}
                        <div class="mb-4">
                            <label for="event_id" class="form-label">
                                <i class="fas fa-calendar-alt me-2"></i>Pilih Event <span class="text-danger">*</span>
                            </label>
                            <select name="event_id" id="event_id" class="form-select @error('event_id') is-invalid @enderror" required>
                                <option value="">Pilih Event</option>
                                @foreach($events as $event)
                                    <option value="{{ $event->id }}" {{ old('event_id') == $event->id ? 'selected' : '' }}>
                                        {{ $event->nama_event }} ({{ ucfirst($event->status) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('event_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Upload File --}}
                        <div class="mb-4">
                            <label for="file" class="form-label">
                                <i class="fas fa-file-import me-2"></i>File Excel/CSV <span class="text-danger">*</span>
                            </label>
                            <input type="file" 
                                   class="form-control @error('file') is-invalid @enderror" 
                                   id="file" 
                                   name="file" 
                                   accept=".xlsx,.xls,.csv"
                                   required>
                            <small class="text-muted">Format: .xlsx, .xls, atau .csv (Max: 2MB)</small>
                            @error('file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Buttons --}}
                        <div class="d-flex flex-column flex-sm-row justify-content-end gap-3">
                            <a href="{{ route('admin.guests.index') }}" class="btn btn-custom btn-secondary-custom">
                                <i class="fas fa-times me-2"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-custom btn-primary-custom">
                                <i class="fas fa-upload me-2"></i>Upload & Import
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Sidebar Info --}}
        <div class="col-lg-4">
            {{-- Download Template --}}
            <div class="card-elegant mb-4">
                <div class="card-header-custom card-header-success">
                    <h5><i class="fas fa-download me-2"></i>Download Template</h5>
                </div>
                <div class="card-body p-4">
                    <p class="mb-3">Download template Excel untuk memudahkan import data tamu.</p>
                    <a href="{{ route('admin.guests.import.template') }}" class="btn btn-custom btn-success-custom w-100">
                        <i class="fas fa-file-excel me-2"></i>Download Template Excel
                    </a>
                    <small class="text-muted d-block mt-3">
                        <i class="fas fa-lightbulb me-1" style="color: var(--warning-pastel);"></i>
                        File akan didownload dalam format .xlsx yang bisa langsung dibuka di Excel
                    </small>
                </div>
            </div>

            {{-- Panduan --}}
            <div class="card-elegant mb-4">
                <div class="card-header-custom card-header-info">
                    <h5><i class="fas fa-info-circle me-2"></i>Panduan Import</h5>
                </div>
                <div class="card-body p-4">
                    <ol class="mb-0 ps-3">
                        <li class="mb-2">
                            <strong>Download template Excel</strong> terlebih dahulu
                        </li>
                        <li class="mb-2">
                            Isi data tamu sesuai kolom yang ada:
                            <ul class="mt-1">
                                <li><code>nama</code> - Nama lengkap tamu</li>
                                <li><code>nomor_kontak</code> - Nomor HP/WA</li>
                                <li><code>alamat</code> - Alamat lengkap</li>
                            </ul>
                        </li>
                        <li class="mb-2">
                            <strong>Save file</strong> dalam format:
                            <ul class="mt-1">
                                <li><strong>Excel (.xlsx/.xls)</strong> - Langsung upload</li>
                                <li>CSV UTF-8 - Untuk kompatibilitas</li>
                            </ul>
                        </li>
                        <li class="mb-2">
                            Pilih <strong>event tujuan</strong>
                        </li>
                        <li class="mb-2">
                            Upload file yang sudah diisi
                        </li>
                        <li class="mb-2">
                            Klik <strong>"Upload & Import"</strong>
                        </li>
                        <li>
                            QR Code akan <strong>digenerate otomatis</strong> ✨
                        </li>
                    </ol>
                </div>
            </div>

            {{-- Tips Box --}}
            <div class="info-box">
                <h6 style="color: var(--warning-pastel); margin-bottom: 0.75rem;">
                    <i class="fas fa-exclamation-triangle me-1"></i>Perhatian
                </h6>
                <ul class="small mb-0 ps-3">
                    <li>Pastikan format kolom sesuai template</li>
                    <li>Jangan ubah nama kolom header</li>
                    <li>Maksimal 2MB per file</li>
                    <li>Hapus baris contoh sebelum upload</li>
                    <li>Gunakan format .xlsx untuk hasil terbaik</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
