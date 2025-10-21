@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card login-card">
                <div class="login-header">
                    <div class="icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4>Buku Tamu Digital</h4>
                    <p class="mb-0 opacity-75">Sistem Manajemen Tamu Modern</p>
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

                    <form method="POST" action="{{ route('admin.login') }}">
                        @csrf
                        <div class="mb-4">
                            <label for="username" class="form-label">
                                <i class="fas fa-user me-2"></i>Username
                            </label>
                            <div class="input-group">
                                <i class="fas fa-user input-icon"></i>
                                <input type="text" class="form-control with-icon @error('username') is-invalid @enderror" 
                                       id="username" name="username" value="{{ old('username') }}" 
                                       placeholder="Masukkan username Anda" required>
                                @error('username')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="password" class="form-label">
                                <i class="fas fa-lock me-2"></i>Password
                            </label>
                            <div class="input-group">
                                <i class="fas fa-lock input-icon"></i>
                                <input type="password" class="form-control with-icon @error('password') is-invalid @enderror" 
                                       id="password" name="password" placeholder="Masukkan password Anda" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-login w-100 mb-3">
                            <i class="fas fa-sign-in-alt me-2"></i>Masuk ke Dashboard
                        </button>
                    </form>
                    
                    <div class="text-center">
                        <p class="text-muted mb-2">Belum memiliki akun?</p>
                        <a href="{{ route('admin.register') }}" class="register-link">
                            <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Footer Info -->
            <div class="text-center mt-4">
                <p class="text-white-50 small">
                    <i class="fas fa-shield-alt me-2"></i>
                    Sistem Keamanan Terjamin
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
