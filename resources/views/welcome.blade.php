<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body, html {
            height: 100%;
            width: 100%;
            overflow: hidden;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .welcome-container {
            width: 100%;
            max-width: 550px;
            padding: 20px;
        }

        .welcome-card {
            background: white;
            border-radius: 24px;
            padding: 2.5rem 2rem;
            box-shadow: 0 25px 70px rgba(0,0,0,0.3);
            animation: fadeInUp 0.6s ease-out;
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
            margin-bottom: 2rem;
        }

        .welcome-header h1 {
            font-size: 2rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }

        .welcome-header p {
            color: #718096;
            font-size: 1rem;
        }

        .btn-login {
            width: 100%;
            padding: 16px;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 1rem;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.15);
        }

        .btn-superadmin {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-eo {
            background: linear-gradient(135deg, #38b2ac 0%, #2c7a7b 100%);
            color: white;
        }

        .btn-client {
            background: linear-gradient(135deg, #4299e1 0%, #3182ce 100%);
            color: white;
        }

        .footer-text {
            text-align: center;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e2e8f0;
        }

        .footer-text p {
            color: #a0aec0;
            font-size: 0.875rem;
            margin: 0;
        }

        .icon {
            font-size: 1.5rem;
        }

        /* Responsive */
        @media (max-width: 576px) {
            .welcome-card {
                padding: 2rem 1.5rem;
            }
            
            .welcome-header h1 {
                font-size: 1.75rem;
            }

            .btn-login {
                padding: 14px;
                font-size: 0.95rem;
            }
        }
    </style>
</head>
<body>
    <div class="welcome-container">
        <div class="welcome-card">
            <div class="welcome-header">
                <h1>📖 Buku Tamu Digital</h1>
                <p>Sistem Manajemen Kehadiran Event Modern</p>
            </div>
            
            <div class="button-group">
                <a href="{{ route('superadmin.login') }}" class="btn-login btn-superadmin">
                    <span class="icon">🛡️</span>
                    <span>Login Super Admin</span>
                </a>
                
                <a href="{{ route('admin.login') }}" class="btn-login btn-eo">
                    <span class="icon">👔</span>
                    <span>Login Event Organizer</span>
                </a>
                
                <a href="{{ route('client.login') }}" class="btn-login btn-client">
                    <span class="icon">👥</span>
                    <span>Login Client</span>
                </a>
            </div>

            <div class="footer-text">
                <p>© 2025 Buku Tamu Digital. All rights reserved.</p>
            </div>
        </div>
    </div>
</body>
</html>
