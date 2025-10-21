@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Dashboard</h2>
    <span class="text-muted">Selamat datang kembali, {{ Auth::user()->name }}!</span>
</div>

<p class="text-muted">Berikut adalah ringkasan aktivitas tamu hari ini.</p>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-0">0</h3>
                        <p class="text-muted mb-0">TOTAL TAMU</p>
                    </div>
                    <i class="bi bi-people fs-1 text-primary"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-0">0</h3>
                        <p class="text-muted mb-0">TAMU HADIR</p>
                    </div>
                    <i class="bi bi-person-check fs-1 text-success"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-0">0</h3>
                        <p class="text-muted mb-0">BELUM HADIR</p>
                    </div>
                    <i class="bi bi-person-x fs-1 text-warning"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-0">1</h3>
                        <p class="text-muted mb-0">EVENT AKTIF</p>
                    </div>
                    <i class="bi bi-calendar-event fs-1 text-info"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Rest of your dashboard content -->
@endsection
