<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NusantaraFunds - Menunggu Persetujuan</title>
    <link rel="icon" type="image/png" href="{{ asset('storage/logo/logo.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #ff6b35;
            --primary-dark: #cc4f1f;
            --secondary-color: #1f2a37;
            --surface-color: #ffffff;
            --muted-color: #8892a0;
            --border-color: rgba(255, 107, 53, 0.2);
        }

        body {
            min-height: 100vh;
            background: radial-gradient(circle at top, rgba(255, 187, 153, 0.35), transparent 55%),
                        linear-gradient(135deg, #fff5ef 0%, #ffe0cc 30%, #fff8f3 70%, #ffffff 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--secondary-color);
            position: relative;
            overflow-x: hidden;
        }

        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 15px;
        }

        .auth-card {
            width: 100%;
            max-width: 980px;
            border-radius: 30px;
            background: var(--surface-color);
            box-shadow: 0 30px 60px rgba(21, 14, 37, 0.15);
            overflow: hidden;
        }

        .brand-panel {
            background: linear-gradient(150deg, var(--primary-color), var(--primary-dark));
            padding: 45px;
            color: #fff;
            position: relative;
            min-height: 100%;
        }

        .brand-panel::after {
            content: "";
            position: absolute;
            inset: 30px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 24px;
            pointer-events: none;
        }

        .brand-logo {
            width: 110px;
            height: 110px;
            border-radius: 32px;
            background: #ffffff;
            padding: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.15);
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
        }

        .brand-panel h2 {
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .brand-panel p {
            color: rgba(255, 255, 255, 0.9);
        }

        .feature-list {
            list-style: none;
            padding: 0;
            margin: 20px 0 0;
        }

        .feature-list li {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
            font-weight: 500;
        }

        .feature-list i {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-panel {
            padding: 45px;
        }

        .pending-card {
            background: linear-gradient(135deg, #fff8f3, #ffffff);
            border: 2px solid rgba(255, 107, 53, 0.15);
            border-radius: 20px;
            padding: 35px;
            text-align: center;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(255, 107, 53, 0.1);
        }

        .pending-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            box-shadow: 0 15px 35px rgba(255, 107, 53, 0.3);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .pending-icon i {
            font-size: 2rem;
            color: #fff;
        }

        .pending-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .pending-description {
            color: var(--muted-color);
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 107, 53, 0.1);
            color: var(--primary-color);
            padding: 8px 16px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }

        .status-badge i {
            animation: spin 3s linear infinite;
        }

        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .btn-primary {
            background: linear-gradient(120deg, var(--primary-color), #ff824f);
            border: none;
            border-radius: 16px;
            padding: 12px 20px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 0 18px 35px rgba(255, 107, 53, 0.35);
            color: #fff;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 25px 45px rgba(255, 107, 53, 0.4);
        }

        .btn-secondary {
            background: #f8f2ef;
            color: var(--primary-color);
            border: 1px solid rgba(255, 107, 53, 0.2);
            border-radius: 16px;
            padding: 12px 20px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: var(--primary-color);
            color: #fff;
            transform: translateY(-2px);
        }

        .auth-footer {
            text-align: center;
            color: #7a7f88;
            margin-top: 30px;
            font-size: 0.9rem;
        }

        @media (max-width: 991.98px) {
            .auth-card {
                border-radius: 24px;
            }

            .brand-panel {
                text-align: center;
            }

            .brand-panel::after {
                inset: 18px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-card row g-0">
            <div class="col-lg-5 brand-panel">
                <div class="brand-logo mb-4 mx-auto mx-lg-0">
                    <img src="{{ asset('storage/logo/logo.png') }}" alt="Logo NusantaraFunds" class="img-fluid">
                </div>
                <p class="text-uppercase small mb-2">Selamat datang di</p>
                <h2 class="mb-2">NusantaraFunds</h2>
                <p class="mb-4">Platform keuangan profesional untuk mengelola bisnis Anda dengan lebih cepat dan akurat.</p>
                <ul class="feature-list">
                    <li><i class="fas fa-chart-line"></i>Monitoring laporan real-time</li>
                    <li><i class="fas fa-shield-halved"></i>Keamanan data berlapis</li>
                    <li><i class="fas fa-users"></i>Multi level akses pengguna</li>
                </ul>
            </div>
            <div class="col-lg-7 form-panel">
                <div class="pending-card">
                    <div class="pending-icon">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h3 class="pending-title">Akun Sedang Ditinjau</h3>
                    
                    <div class="status-badge">
                        <i class="fas fa-spinner"></i>
                        <span>Menunggu Persetujuan Admin</span>
                    </div>

                    <div class="pending-description">
                        <strong>Selamat!</strong> Akun Anda berhasil terdaftar dan email Anda sudah terverifikasi.<br><br>
                        Saat ini akun Anda masih menunggu persetujuan dari admin. Kami akan memberitahukan Anda melalui email setelah akun disetujui.
                    </div>

                    <div class="text-center">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-sign-out-alt me-2"></i>
                                Keluar
                            </button>
                        </form>
                        
                        <div class="mt-3">
                            <a href="#" class="text-decoration-none" style="color: var(--primary-color); font-weight: 600;" onclick="logoutAndRedirect()">
                                <i class="fas fa-arrow-left me-1"></i>
                                Kembali ke Login
                            </a>
                        </div>
                    </div>
                </div>

                <div class="auth-footer">
                    <p class="mb-0">&copy; {{ date('Y') }} NusantaraFunds. All rights reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        function logoutAndRedirect() {
            // Create form to logout
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route('logout') }}';
            
            // Add CSRF token
            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = '{{ csrf_token() }}';
            form.appendChild(csrfInput);
            
            // Submit form and redirect after logout
            document.body.appendChild(form);
            form.submit();
            
            // Redirect to login after a short delay
            setTimeout(() => {
                window.location.href = '{{ route('login') }}';
            }, 100);
        }
    </script>
</body>
</html>
