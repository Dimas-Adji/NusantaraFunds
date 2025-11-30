<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NusantaraFunds - Reset Password</title>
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

        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 6px;
            color: var(--secondary-color);
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon input {
            border-radius: 14px;
            border: 1px solid rgba(31, 42, 55, 0.12);
            padding: 12px 16px 12px 52px;
            width: 100%;
            font-size: 0.95rem;
            transition: border 0.3s ease, box-shadow 0.3s ease;
            background-color: #fff;
        }

        .input-with-icon input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(255, 107, 53, 0.15);
        }

        .form-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-color);
            font-size: 1rem;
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

        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--muted-color);
            padding: 6px;
            border-radius: 50%;
        }

        .text-error {
            color: #e63946;
            font-size: 0.82rem;
            margin-top: 6px;
        }

        .auth-footer {
            text-align: center;
            color: #7a7f88;
            margin-top: 30px;
            font-size: 0.9rem;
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
                <h3 class="mb-2">Reset Password</h3>
                <p class="mb-4" style="color: var(--muted-color);">
                    Masukkan email dan password baru Anda untuk menyelesaikan proses reset.
                </p>

                <form method="POST" action="{{ route('password.store') }}">
                    @csrf

                    <input type="hidden" name="token" value="{{ $request->route('token') }}">

                    <div class="form-group">
                        <label class="form-label" for="email">Email</label>
                        <div class="input-with-icon">
                            <span class="form-icon"><i class="fas fa-envelope"></i></span>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email', $request->email) }}"
                                required
                                autofocus
                                autocomplete="username"
                            >
                        </div>
                        @error('email')
                            <div class="text-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password">Password Baru</label>
                        <div class="input-with-icon">
                            <span class="form-icon"><i class="fas fa-lock"></i></span>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                autocomplete="new-password"
                            >
                            <button type="button" class="password-toggle" onclick="togglePassword('password')">
                                <i class="fas fa-eye" id="passwordToggle"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="text-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                        <div class="input-with-icon">
                            <span class="form-icon"><i class="fas fa-check"></i></span>
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                required
                                autocomplete="new-password"
                            >
                            <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation')">
                                <i class="fas fa-eye" id="password_confirmationToggle"></i>
                            </button>
                        </div>
                        @error('password_confirmation')
                            <div class="text-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <a href="{{ route('login') }}" class="text-decoration-none fw-semibold" style="color: var(--primary-color);">
                            <i class="fas fa-arrow-left me-1"></i>
                            Kembali ke Login
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-key"></i>
                            <span class="ms-2">Reset Password</span>
                        </button>
                    </div>
                </form>

                <div class="auth-footer">
                    <p class="mb-0">&copy; {{ date('Y') }} NusantaraFunds. All rights reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(inputId + 'Toggle');
            if (!input || !icon) return;

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
</body>
</html>
