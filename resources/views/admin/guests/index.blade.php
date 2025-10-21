@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Kelola Data Tamu</h2>
        <a href="{{ route('admin.guests.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Tambah Tamu
        </a>
    </div>

    <p class="text-muted">Daftar semua tamu yang terdaftar</p>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Table Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th width="20%">Nama</th>
                            <th width="25%">Alamat</th>
                            <th width="15%">Nomor Kontak</th>
                            <th width="10%">Status</th>
                            <th width="25%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($guests ?? [] as $index => $guest)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $guest->nama }}</strong></td>
                            <td>{{ Str::limit($guest->alamat, 40) }}</td>
                            <td>{{ $guest->nomor_kontak }}</td>
                            <td>
                                @if(isset($guest->status) && $guest->status == 'hadir')
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle me-1"></i>Hadir
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark">
                                        <i class="bi bi-clock me-1"></i>Belum Hadir
                                    </span>
                                @endif
                            </td>
                            <td>
                                <!-- Generate/View QR Code -->
                                <button type="button" 
                                        class="btn btn-sm btn-info text-white" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#qrModal{{ $guest->id }}"
                                        title="Lihat QR Code">
                                    <i class="bi bi-qr-code"></i>
                                </button>
                                
                                <!-- Share via WhatsApp -->
                                <form action="{{ route('admin.guests.share-whatsapp', $guest->id) }}" 
                                      method="POST" 
                                      class="d-inline">
                                    @csrf
                                    <button type="submit" 
                                            class="btn btn-sm btn-success" 
                                            title="Share via WhatsApp">
                                        <i class="bi bi-whatsapp"></i>
                                    </button>
                                </form>
                                
                                <!-- Edit -->
                                <a href="{{ route('admin.guests.edit', $guest->id) }}" 
                                   class="btn btn-sm btn-warning"
                                   title="Edit Data">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                
                                <!-- Delete -->
                                <form action="{{ route('admin.guests.destroy', $guest->id) }}" 
                                      method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data tamu {{ addslashes($guest->nama) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="btn btn-sm btn-danger"
                                            title="Hapus Data">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <!-- Modal QR Code -->
                        <div class="modal fade" id="qrModal{{ $guest->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title">
                                            <i class="bi bi-qr-code me-2"></i>QR Code - {{ $guest->nama }}
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body text-center p-4">
                                        <div class="mb-4">
                                            <p class="mb-2">
                                                <i class="bi bi-geo-alt text-primary me-1"></i>
                                                <small class="text-muted">{{ Str::limit($guest->alamat, 50) }}</small>
                                            </p>
                                            <p class="mb-0">
                                                <i class="bi bi-phone text-primary me-1"></i>
                                                <small class="text-muted">{{ $guest->nomor_kontak }}</small>
                                            </p>
                                        </div>
                                        
                                        @php
                                            $qrFilePath = public_path('qrcodes/' . $guest->id . '.png');
                                            $qrAssetPath = asset('qrcodes/' . $guest->id . '.png');
                                        @endphp
                                        
                                        @if(file_exists($qrFilePath))
                                            <div class="qr-code-container mb-4 p-4 bg-light rounded" id="qrPrintArea{{ $guest->id }}">
                                                <h6 class="text-center mb-3 text-primary">{{ $guest->nama }}</h6>
                                                <img src="{{ $qrAssetPath }}?v={{ time() }}" 
                                                     alt="QR Code {{ $guest->nama }}" 
                                                     class="img-fluid border rounded p-3 bg-white shadow-sm" 
                                                     style="max-width: 280px; display: block; margin: 0 auto;">
                                                <p class="text-muted small mt-3 mb-0">
                                                    <i class="bi bi-upc-scan me-1"></i>Scan QR Code untuk check-in
                                                </p>
                                            </div>
                                            
                                            <div class="d-grid gap-2">
                                                <button type="button" 
                                                        class="btn btn-primary print-qr-btn"
                                                        data-guest-id="{{ $guest->id }}">
                                                    <i class="bi bi-printer me-2"></i> Print QR Code (Fisik)
                                                </button>
                                                <a href="{{ $qrAssetPath }}" 
                                                   download="QR-{{ Str::slug($guest->nama) }}.png" 
                                                   class="btn btn-success">
                                                    <i class="bi bi-download me-2"></i> Download QR Code
                                                </a>
                                                <button type="button" 
                                                        class="btn btn-outline-info"
                                                        onclick="location.reload()">
                                                    <i class="bi bi-arrow-clockwise me-2"></i> Refresh
                                                </button>
                                            </div>
                                        @else
                                            <div class="alert alert-warning border-0">
                                                <i class="bi bi-exclamation-triangle me-2"></i>
                                                <strong>QR Code belum tersedia.</strong>
                                            </div>
                                            
                                            <div class="d-grid gap-2 mt-3">
                                                <form action="{{ route('admin.guests.generate-qr-manual', $guest->id) }}" 
                                                      method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-primary w-100">
                                                        <i class="bi bi-qr-code me-2"></i> Generate QR Code Sekarang
                                                    </button>
                                                </form>
                                                <button type="button" 
                                                        class="btn btn-outline-secondary"
                                                        onclick="location.reload()">
                                                    <i class="bi bi-arrow-clockwise me-2"></i> Refresh Halaman
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="py-4">
                                    <i class="bi bi-people fs-1 text-muted mb-3 d-block"></i>
                                    <h5 class="text-muted">Belum ada data tamu</h5>
                                    <p class="text-muted">Tambahkan tamu pertama untuk mulai mengelola undangan.</p>
                                    <a href="{{ route('admin.guests.create') }}" class="btn btn-primary mt-3">
                                        <i class="bi bi-plus-circle me-1"></i> Tambah Tamu Sekarang
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

<!-- Scripts untuk Print QR Code -->
@push('scripts')
<script>
    // Print QR Code function
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.print-qr-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                window.print();
            });
        });
    });
</script>
@endpush

<!-- Styles untuk Print QR Code -->
@push('styles')
<style>
    @media print {
        body * {
            visibility: hidden;
        }
        [id^="qrPrintArea"], 
        [id^="qrPrintArea"] * {
            visibility: visible;
        }
        [id^="qrPrintArea"] {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            background: white !important;
        }
    }
</style>
@endpush
