<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register Admin - Buku Tamu Digital</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body, html {
            min-height: 100%;
            width: 100%;
        }

        body {
            background: linear-gradient(135deg, var(--bg-warm) 0%, #E8DFD0 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Montserrat', sans-serif;
            color: var(--text-dark);
            position: relative;
            padding: 2rem 0;
        }

        body::before {
            content: '';
            position: fixed;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(124, 106, 162, 0.1) 0%, transparent 70%);
            animation: float 20s infinite ease-in-out;
            z-index: 0;
        }

        body::after {
            content: '';
            position: fixed;
            bottom: -50%;
            left: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(247, 202, 201, 0.15) 0%, transparent 70%);
            animation: float 25s infinite ease-in-out reverse;
            z-index: 0;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(5deg); }
            66% { transform: translate(-20px, 20px) rotate(-5deg); }
        }

        .register-container {
            width: 100%;
            max-width: 680px;
            padding: 20px;
            position: relative;
            z-index: 10;
        }

        .register-card {
            background: #FFF8E7;
            border-radius: 24px;
            padding: 3rem 2.5rem;
            box-shadow: 0 8px 32px rgba(124, 106, 162, 0.2);
            animation: fadeInUp 0.6s ease-out;
            position: relative;
            overflow: hidden;
        }

        .register-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, var(--primary-pastel) 0%, var(--secondary-pastel) 100%);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .register-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .register-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-pastel) 0%, #9B89C0 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 4px 16px rgba(124, 106, 162, 0.3);
        }

        .register-icon i {
            font-size: 2.5rem;
            color: white;
        }

        .register-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 1.9rem;
            font-weight: 700;
            color: var(--primary-pastel);
            margin-bottom: 0.5rem;
            letter-spacing: 0.5px;
        }

        .register-header p {
            color: #888;
            font-size: 0.95rem;
            font-weight: 400;
        }

        .form-label {
            font-weight: 600;
            color: var(--primary-pastel);
            margin-bottom: 0.6rem;
            font-size: 0.95rem;
        }

        .form-label i {
            color: var(--accent-pastel);
            margin-right: 0.5rem;
        }

        .form-control, .form-select {
            padding: 12px 16px;
            border: 1px solid #E8E8E8;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s;
            background-color: white;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-pastel);
            box-shadow: 0 0 0 0.15rem rgba(124, 106, 162, 0.15);
            background-color: white;
        }

        .btn-register {
            width: 100%;
            padding: 14px;
            background: var(--primary-pastel);
            border: none;
            border-radius: 50px;
            color: white;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'Montserrat', sans-serif;
        }

        .btn-register:hover {
            background: #6A5989;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(124, 106, 162, 0.3);
        }

        .login-link {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #E8E8E8;
        }

        .login-link a {
            color: var(--primary-pastel);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .login-link a:hover {
            color: #6A5989;
        }

        .alert {
            border-radius: 12px;
            padding: 12px 16px;
            margin-bottom: 1.5rem;
            border: none;
        }

        .alert-danger {
            background: linear-gradient(135deg, #FFB4B4 0%, #FFC8C8 100%);
            color: white;
        }

        @media (max-width: 576px) {
            .register-card {
                padding: 2rem 1.5rem;
            }

            .register-header h1 {
                font-size: 1.6rem;
            }

            .register-icon {
                width: 70px;
                height: 70px;
            }

            .register-icon i {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="register-card">
            <div class="register-header">
                <div class="register-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h1>Daftar Admin Baru</h1>
                <p>Buat akun untuk mengelola acara Anda</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Terjadi kesalahan:</strong>
                    <ul class="mb-0 mt-2 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.register') }}">
                @csrf
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label for="nama" class="form-label">
                                <i class="fas fa-id-card"></i>Nama Lengkap
                            </label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                   id="nama" name="nama" value="{{ old('nama') }}" 
                                   placeholder="Masukkan nama lengkap" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-4">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope"></i>Email
                            </label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email') }}" 
                                   placeholder="contoh@email.com" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="nama_event_organizer" class="form-label">
                        <i class="fas fa-building"></i>Nama Event Organizer
                    </label>
                    <input type="text" class="form-control @error('nama_event_organizer') is-invalid @enderror" 
                           id="nama_event_organizer" name="nama_event_organizer" 
                           value="{{ old('nama_event_organizer') }}" 
                           placeholder="Masukkan nama event organizer" required>
                    @error('nama_event_organizer')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="alamat" class="form-label">
                        <i class="fas fa-map-marker-alt"></i>Alamat
                    </label>
                    <textarea class="form-control @error('alamat') is-invalid @enderror" 
                              id="alamat" name="alamat" rows="3" 
                              placeholder="Masukkan alamat lengkap" required>{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label for="username" class="form-label">
                                <i class="fas fa-user"></i>Username
                            </label>
                            <input type="text" class="form-control @error('username') is-invalid @enderror" 
                                   id="username" name="username" value="{{ old('username') }}" 
                                   placeholder="Pilih username unik" required>
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-4">
                            <label for="password" class="form-label">
                                <i class="fas fa-lock"></i>Password
                            </label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                   id="password" name="password" placeholder="Minimal 6 karakter" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">
                        <i class="fas fa-lock"></i>Konfirmasi Password
                    </label>
                    <input type="password" class="form-control" 
                           id="password_confirmation" name="password_confirmation" 
                           placeholder="Ulangi password" required>
                </div>

                <button type="submit" class="btn btn-register">
                    <i class="fas fa-user-plus me-2"></i>Buat Akun Admin
                </button>
            </form>
            
            <div class="login-link">
                <p class="text-muted mb-2">Sudah memiliki akun?</p>
                <a href="{{ route('admin.login') }}">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Masuk di Sini</span>
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
