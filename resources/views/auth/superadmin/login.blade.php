@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card login-card">
                <div class="login-header">
                    <div class="icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <h4>Super Admin Login</h4>
                    <p class="mb-0 opacity-75">Sistem Manajemen Buku Tamu Digital</p>
                </div>

                <div class="login-body">
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            @foreach($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('superadmin.login') }}">
                        @csrf
                        <div class="mb-4">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope me-2"></i>Email
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email') }}" 
                                       placeholder="superadmin@example.com" required autofocus>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">
                                <i class="fas fa-lock me-2"></i>Password
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       id="password" name="password" placeholder="Minimal 6 karakter" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-login w-100 mb-3">
                            <i class="fas fa-sign-in-alt me-2"></i>Login as Super Admin
                        </button>
                    </form>

                    <div class="text-center">
                        <p class="text-muted mb-2">Login sebagai:</p>
                        <a href="{{ route('admin.login') }}" class="register-link">
                            <i class="fas fa-user me-2"></i>Event Organizer
                        </a>
                        <span class="mx-2">|</span>
                        <a href="{{ route('client.login') }}" class="register-link">
                            <i class="fas fa-users me-2"></i>Client
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
