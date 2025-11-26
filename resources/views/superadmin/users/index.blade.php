@extends('layouts.superadmin')

@section('title', 'Kelola User')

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

    .btn-custom {
        font-family: 'Montserrat', sans-serif;
        font-weight: 500;
        padding: 0.65rem 1.5rem;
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

    .table {
        font-size: 0.95rem;
    }

    .table thead th {
        background-color: #F8F9FA;
        color: var(--primary-pastel);
        font-weight: 600;
        border-bottom: 2px solid var(--secondary-pastel);
        padding: 1rem;
    }

    .table tbody td {
        padding: 1rem;
        vertical-align: middle;
        background-color: white;
    }

    .badge-custom {
        font-family: 'Montserrat', sans-serif;
        font-weight: 500;
        padding: 0.4rem 0.8rem;
        border-radius: 20px;
    }

    .badge-primary-custom {
        background-color: var(--primary-pastel);
        color: white;
    }

    .badge-info-custom {
        background-color: var(--info-pastel);
        color: white;
    }

    .btn-action {
        padding: 0.4rem 0.6rem;
        border-radius: 8px;
        border: none;
        transition: all 0.3s ease;
    }

    .btn-action:hover {
        transform: scale(1.1);
    }

    .btn-action.btn-edit {
        background-color: var(--warning-pastel);
        color: var(--text-dark);
    }

    .btn-action.btn-delete {
        background-color: #FFB4B4;
        color: white;
    }

    .btn-status {
        padding: 0.35rem 0.8rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 500;
        border: none;
        transition: all 0.3s ease;
    }

    .btn-status.active {
        background-color: var(--success-pastel);
        color: white;
    }

    .btn-status.inactive {
        background-color: #FFB4B4;
        color: white;
    }

    .btn-status:hover {
        transform: scale(1.05);
    }

    .alert-elegant {
        border-radius: 12px;
        border: none;
        padding: 1rem 1.5rem;
    }

    .alert-success-custom {
        background: linear-gradient(135deg, var(--success-pastel) 0%, #C8F0D0 100%);
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 3rem 2rem;
        color: #888;
    }

    .empty-state i {
        font-size: 4rem;
        color: #E8E8E8;
        margin-bottom: 1rem;
    }

    @media (max-width: 768px) {
        .page-header h2 {
            font-size: 1.6rem;
        }

        .btn-custom {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4">
        <div class="mb-3 mb-md-0">
            <h2><i class="fas fa-users-cog me-2"></i>Kelola User</h2>
            <p class="text-muted mb-0">Manajemen akun admin dan client</p>
        </div>
        <a href="{{ route('superadmin.users.create') }}" class="btn btn-custom btn-primary-custom">
            <i class="fas fa-user-plus me-2"></i>Tambah User Baru
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-elegant alert-success-custom alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card-elegant">
        <div class="card-header bg-transparent border-0 py-3 px-4">
            <h5 class="mb-0">
                <i class="fas fa-list me-2"></i>Daftar User
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="20%">Nama</th>
                            <th width="20%">Email</th>
                            <th width="15%">Role</th>
                            <th width="15%">Perusahaan</th>
                            <th width="10%">Status</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $index => $user)
                            <tr>
                                <td class="text-center fw-semibold">{{ $users->firstItem() + $index }}</td>
                                <td class="fw-semibold">{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge badge-custom {{ $user->type == 'admin' ? 'badge-primary-custom' : 'badge-info-custom' }}">
                                        {{ $user->type == 'admin' ? 'Event Organizer' : 'Client' }}
                                    </span>
                                </td>
                                <td>{{ $user->company ?? '-' }}</td>
                                <td>
                                    <form action="{{ route('superadmin.users.toggle-status', ['user' => $user->id, 'type' => $user->type]) }}" 
                                          method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" 
                                                class="btn btn-status {{ $user->is_active ? 'active' : 'inactive' }}">
                                            <i class="fas fa-{{ $user->is_active ? 'check' : 'times' }} me-1"></i>
                                            {{ $user->is_active ? 'Active' : 'Inactive' }}
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('superadmin.users.edit', ['user' => $user->id, 'type' => $user->type]) }}" 
                                           class="btn btn-action btn-edit"
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        
                                        <form action="{{ route('superadmin.users.destroy', ['user' => $user->id, 'type' => $user->type]) }}" 
                                              method="POST" 
                                              class="d-inline"
                                              onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-action btn-delete" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="empty-state">
                                    <i class="fas fa-inbox"></i>
                                    <p class="mb-0">Belum ada user</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($users->hasPages())
            <div class="p-4 border-top">
                {{ $users->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
