<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Buku Tamu Digital - Sistem Manajemen Kehadiran Event Modern</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            --superadmin-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --bg-warm: #F0E9DF;
            --text-dark: #4A4A4A;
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

        .welcome-container {
            width: 100%;
            max-width: 550px;
            padding: 20px;
            position: relative;
            z-index: 10;
        }

        .welcome-card {
            background: #FFF8E7;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(124, 106, 162, 0.2);
            animation: fadeInUp 0.6s ease-out;
            position: relative;
        }

        .welcome-card::before {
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

        .welcome-header {
            text-align: center;
            padding: 3rem 2rem 2rem;
        }

        .logo-icon {
            width: 100px;
            height: 100px;
            margin: 0 auto 1.5rem;
            background: linear-gradient(135deg, var(--primary-pastel) 0%, #9B89C0 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: white;
            box-shadow: 0 4px 16px rgba(124, 106, 162, 0.3);
        }

        .welcome-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-pastel);
            margin-bottom: 0.5rem;
            letter-spacing: 0.5px;
        }

        .welcome-header p {
            color: #888;
            font-size: 1rem;
            font-weight: 400;
        }

        .button-group {
            padding: 0 2rem 2rem;
        }

        .btn-login {
            width: 100%;
            padding: 1rem;
            border: none;
            border-radius: 15px;
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 1rem;
            cursor: pointer;
            text-decoration: none;
            font-family: 'Montserrat', sans-serif;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .btn-superadmin {
            background: var(--superadmin-gradient);
            color: white;
        }

        .btn-eo {
            background: linear-gradient(135deg, var(--primary-pastel) 0%, #9B89C0 100%);
            color: white;
        }

        .btn-client {
            background: linear-gradient(135deg, var(--secondary-pastel) 0%, #FFD8D8 100%);
            color: white;
        }

        .icon {
            font-size: 1.5rem;
        }

        .alert-session {
            background: linear-gradient(135deg, var(--warning-pastel) 0%, #FFEDC0 100%);
            border: none;
            border-radius: 12px;
            padding: 1rem 1.5rem;
            margin: 0 2rem 1.5rem;
            color: white;
        }

        .alert-session strong {
            font-weight: 700;
        }

        .btn-logout {
            background: linear-gradient(135deg, #FFB4B4 0%, #FF9494 100%);
            color: white;
            padding: 0.5rem 1.5rem;
            border: none;
            border-radius: 50px;
            font-weight: 600;
            margin-top: 0.75rem;
            cursor: pointer;
            transition: all 0.3s ease;
            font-family: 'Montserrat', sans-serif;
        }

        .btn-logout:hover {
            background: linear-gradient(135deg, #FF9494 0%, #FF7474 100%);
            transform: translateY(-2px);
        }

        .footer-text {
            text-align: center;
            padding: 1.5rem 2rem 2rem;
            border-top: 1px solid #E8E8E8;
        }

        .footer-text p {
            color: #a0aec0;
            font-size: 0.875rem;
            margin: 0;
        }

        @media (max-width: 576px) {
            .welcome-header {
                padding: 2.5rem 1.5rem 1.5rem;
            }

            .welcome-header h1 {
                font-size: 1.6rem;
            }

            .logo-icon {
                width: 80px;
                height: 80px;
                font-size: 2.5rem;
            }

            .button-group {
                padding: 0 1.5rem 1.5rem;
            }

            .btn-login {
                padding: 0.9rem;
                font-size: 0.95rem;
            }

            .alert-session {
                margin: 0 1.5rem 1.5rem;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <div class="welcome-container">
        <div class="welcome-card">
            <div class="welcome-header">
                <div class="logo-icon">
                    <i class="fas fa-book-open"></i>
                </div>
                <h1>Buku Tamu Digital</h1>
                <p>Sistem Manajemen Kehadiran Event Modern</p>
            </div>

            {{-- Check Active Session --}}
            @if(Auth::guard('superadmin')->check() || Auth::guard('admin')->check() || Auth::guard('client')->check())
                <div class="alert-session">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Sesi Login Aktif</strong>
                    <div class="mt-2">
                        @if(Auth::guard('superadmin')->check())
                            Anda login sebagai <strong>Super Admin</strong>
                            <form action="{{ route('superadmin.logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn-logout">
                                    <i class="fas fa-sign-out-alt me-1"></i>Logout
                                </button>
                            </form>
                        @elseif(Auth::guard('admin')->check())
                            Anda login sebagai <strong>Event Organizer</strong>
                            <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn-logout">
                                    <i class="fas fa-sign-out-alt me-1"></i>Logout
                                </button>
                            </form>
                        @elseif(Auth::guard('client')->check())
                            Anda login sebagai <strong>Client</strong>
                            <form action="{{ route('client.logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn-logout">
                                    <i class="fas fa-sign-out-alt me-1"></i>Logout
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endif

            <div class="button-group">
                <a href="{{ route('superadmin.login') }}" class="btn-login btn-superadmin">
                    <span class="icon"><i class="fas fa-crown"></i></span>
                    <span>Login Super Admin</span>
                </a>

                <a href="{{ route('admin.login') }}" class="btn-login btn-eo">
                    <span class="icon"><i class="fas fa-user-tie"></i></span>
                    <span>Login Event Organizer</span>
                </a>

                <a href="{{ route('client.login') }}" class="btn-login btn-client">
                    <span class="icon"><i class="fas fa-users"></i></span>
                    <span>Login Client</span>
                </a>
            </div>

            <div class="footer-text">
                <p><i class="fas fa-copyright me-1"></i>2025 Buku Tamu Digital. All rights reserved.</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
