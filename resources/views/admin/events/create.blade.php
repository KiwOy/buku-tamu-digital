@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">

  <div class="page-header mb-4">
    <h1 class="page-title text-center" style="font-family:'Playfair Display', serif; color:#7C6AA2; font-size:2.2rem;">Buat Acara Baru</h1>
    <p class="page-subtitle text-center" style="font-family:'Montserrat', sans-serif; color:#A895A8; font-size:1.1rem;">Isi informasi acara yang akan Anda selenggarakan</p>
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card shadow-sm" style="background-color: #FFF8E7; border-radius: 16px;">
        <div class="card-body p-4">
          <form action="{{ route('admin.events.store') }}" method="POST">
            @csrf

            <div class="mb-4">
              <label for="nama_event" class="form-label" style="color:#7C6AA2; font-weight:500;">
                <i class="fas fa-calendar-alt me-2"></i>Nama Acara
              </label>
              <input type="text" class="form-control @error('nama_event') is-invalid @enderror"
                id="nama_event" name="nama_event" value="{{ old('nama_event') }}"
                placeholder="Masukkan nama acara" required>
              @error('nama_event')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-4">
              <label for="deskripsi" class="form-label" style="color:#7C6AA2; font-weight:500;">
                <i class="fas fa-align-left me-2"></i>Deskripsi (Opsional)
              </label>
              <textarea class="form-control @error('deskripsi') is-invalid @enderror"
                id="deskripsi" name="deskripsi" rows="4"
                placeholder="Deskripsi singkat tentang acara">{{ old('deskripsi') }}</textarea>
              @error('deskripsi')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-4">
              <label for="lokasi" class="form-label" style="color:#7C6AA2; font-weight:500;">
                <i class="fas fa-map-marker-alt me-2"></i>Lokasi
              </label>
              <input type="text" class="form-control @error('lokasi') is-invalid @enderror"
                id="lokasi" name="lokasi" value="{{ old('lokasi') }}"
                placeholder="Masukkan lokasi acara" required>
              @error('lokasi')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="mb-4">
                  <label for="waktu_mulai" class="form-label" style="color:#7C6AA2; font-weight:500;">
                    <i class="fas fa-clock me-2"></i>Waktu Mulai
                  </label>
                  <input type="datetime-local" class="form-control @error('waktu_mulai') is-invalid @enderror"
                    id="waktu_mulai" name="waktu_mulai" value="{{ old('waktu_mulai') }}" required>
                  @error('waktu_mulai')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
              <div class="col-md-6">
                <div class="mb-4">
                  <label for="waktu_selesai" class="form-label" style="color:#7C6AA2; font-weight:500;">
                    <i class="fas fa-clock me-2"></i>Waktu Selesai (Opsional)
                  </label>
                  <input type="datetime-local" class="form-control @error('waktu_selesai') is-invalid @enderror"
                    id="waktu_selesai" name="waktu_selesai" value="{{ old('waktu_selesai') }}">
                  @error('waktu_selesai')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
            </div>

            <div class="mb-4">
              <label for="status" class="form-label" style="color:#7C6AA2; font-weight:500;">
                <i class="fas fa-toggle-on me-2"></i>Status Acara
              </label>
              <select class="form-control @error('status') is-invalid @enderror"
                      id="status" name="status" required>
                <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
              </select>
              <div class="form-text">
                <small>Draft: Belum dipublikasi | Aktif: Sedang berlangsung | Selesai: Sudah berakhir</small>
              </div>
              @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="d-flex justify-content-between mt-4">
              <a href="{{ route('admin.events.index') }}" class="btn btn-secondary btn-custom">
                <i class="fas fa-arrow-left me-2"></i>Kembali
              </a>
              <button type="submit" class="btn btn-custom">
                <i class="fas fa-save me-2"></i>Simpan Acara
              </button>
            </div>

          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
