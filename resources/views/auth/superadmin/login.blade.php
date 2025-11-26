<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Super Admin - Buku Tamu Digital</title>
    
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
            --info-pastel: #B0E0E6;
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
            height: 100%;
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
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(124, 106, 162, 0.1) 0%, transparent 70%);
            animation: float 20s infinite ease-in-out;
        }

        body::after {
            content: '';
            position: absolute;
            bottom: -50%;
            left: -50%;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, rgba(247, 202, 201, 0.15) 0%, transparent 70%);
            animation: float 25s infinite ease-in-out reverse;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(5deg); }
            66% { transform: translate(-20px, 20px) rotate(-5deg); }
        }

        .login-container {
            width: 100%;
            max-width: 480px;
            padding: 20px;
            position: relative;
            z-index: 10;
        }

        .login-card {
            background: #FFF8E7;
            border-radius: 24px;
            padding: 3rem 2.5rem;
            box-shadow: 0 8px 32px rgba(124, 106, 162, 0.2);
            animation: fadeInUp 0.6s ease-out;
            position: relative;
            overflow: hidden;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, var(--primary-pastel) 0%, var(--info-pastel) 100%);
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

        .login-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .login-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-pastel) 0%, var(--info-pastel) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 4px 16px rgba(124, 106, 162, 0.3);
            position: relative;
        }

        .login-icon::after {
            content: '👑';
            position: absolute;
            top: -10px;
            right: -5px;
            font-size: 1.5rem;
        }

        .login-icon i {
            font-size: 2.5rem;
            color: white;
        }

        .login-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 1.9rem;
            font-weight: 700;
            color: var(--primary-pastel);
            margin-bottom: 0.5rem;
            letter-spacing: 0.5px;
        }

        .login-header p {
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

        .form-control {
            padding: 12px 16px;
            border: 1px solid #E8E8E8;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s;
            background-color: white;
        }

        .form-control:focus {
            border-color: var(--primary-pastel);
            box-shadow: 0 0 0 0.15rem rgba(124, 106, 162, 0.15);
            background-color: white;
        }

        .input-icon {
            position: relative;
        }

        .input-icon i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--accent-pastel);
            font-size: 1rem;
        }

        .input-icon .form-control {
            padding-left: 45px;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--primary-pastel) 0%, var(--info-pastel) 100%);
            border: none;
            border-radius: 50px;
            color: white;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 1rem;
            font-family: 'Montserrat', sans-serif;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #6A5989 0%, #9AC0CA 100%);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(124, 106, 162, 0.3);
        }

        .login-links {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #E8E8E8;
        }

        .login-links a {
            color: var(--primary-pastel);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
        }

        .login-links a:hover {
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
            .login-card {
                padding: 2rem 1.5rem;
            }

            .login-header h1 {
                font-size: 1.6rem;
            }

            .login-icon {
                width: 70px;
                height: 70px;
            }

            .login-icon i {
                font-size: 2rem;
            }

            .login-icon::after {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-icon">
                    <i class="fas fa-user-shield"></i>
                </div>
                <h1>Super Admin Login</h1>
                <p>Sistem Manajemen Buku Tamu Digital</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Error!</strong>
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('superadmin.login') }}">
                @csrf
                
                <div class="mb-4">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope"></i>Email
                    </label>
                    <div class="input-icon">
                        <i class="fas fa-at"></i>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email') }}" 
                               placeholder="superadmin@example.com" required autofocus>
                    </div>
                    @error('email')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock"></i>Password
                    </label>
                    <div class="input-icon">
                        <i class="fas fa-key"></i>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                               id="password" name="password" placeholder="••••••••" required>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i>Login as Super Admin
                </button>
            </form>

            <div class="login-links">
                <p class="text-muted mb-2">Login sebagai:</p>
                <a href="{{ route('admin.login') }}">
                    <i class="fas fa-calendar-check"></i>
                    <span>Event Organizer</span>
                </a>
                <span class="mx-2 text-muted">|</span>
                <a href="{{ route('client.login') }}">
                    <i class="fas fa-users"></i>
                    <span>Client</span>
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
