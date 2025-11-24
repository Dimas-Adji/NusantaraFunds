<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>NusantaraFunds - Login</title>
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

        .nav-pills {
            background: #f8f2ef;
            border-radius: 18px;
            padding: 6px;
            margin-bottom: 30px;
        }

        .nav-pills .nav-link {
            border-radius: 14px;
            font-weight: 600;
            color: var(--muted-color);
            transition: all 0.3s ease;
        }

        .nav-pills .nav-link.active {
            background: var(--primary-color);
            color: #fff;
            box-shadow: 0 10px 20px rgba(255, 107, 53, 0.35);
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

        .input-with-icon input,
        .input-with-icon select,
        .input-with-icon textarea {
            border-radius: 14px;
            border: 1px solid rgba(31, 42, 55, 0.12);
            padding: 12px 16px 12px 52px;
            width: 100%;
            font-size: 0.95rem;
            transition: border 0.3s ease, box-shadow 0.3s ease;
            background-color: #fff;
        }

        .input-with-icon textarea {
            min-height: 110px;
            resize: vertical;
        }

        .input-with-icon select {
            appearance: none;
        }

        .input-with-icon input:focus,
        .input-with-icon select:focus,
        .input-with-icon textarea:focus {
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
            transition: color 0.3s ease;
        }

        .password-toggle:hover {
            color: var(--primary-color);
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

        .form-check-input:checked {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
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

        .modal-message {
            font-size: 1rem;
            font-weight: 500;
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
    @php
        $hasRegisterErrors = $errors->has('nama_depan') || $errors->has('email') || $errors->has('no_hp') || $errors->has('alamat') || $errors->has('role');
        $hasLoginErrors = $errors->has('username') || $errors->has('password');
        $resolvedTab = $activeTab ?? ($hasRegisterErrors ? 'register' : 'login');
        $loginErrorMessages = collect($errors->get('username'))
            ->merge($errors->get('password'))
            ->filter();
    @endphp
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
                <ul class="nav nav-pills nav-justified" id="authTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ $resolvedTab === 'login' ? 'active' : '' }}" id="login-tab" data-bs-toggle="pill" data-bs-target="#login" type="button" role="tab" aria-controls="login" aria-selected="{{ $resolvedTab === 'login' ? 'true' : 'false' }}">
                            <i class="fas fa-arrow-right-to-bracket me-2"></i>Login
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link {{ $resolvedTab === 'register' ? 'active' : '' }}" id="register-tab" data-bs-toggle="pill" data-bs-target="#register" type="button" role="tab" aria-controls="register" aria-selected="{{ $resolvedTab === 'register' ? 'true' : 'false' }}">
                            <i class="fas fa-user-plus me-2"></i>Register
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="authTabContent">
                    <div class="tab-pane fade {{ $resolvedTab === 'login' ? 'show active' : '' }}" id="login" role="tabpanel" aria-labelledby="login-tab">
                        <form method="POST" id="loginForm" action="{{ route('login', absolute: false) }}">
                            @csrf
                            <div class="form-group">
                                <label class="form-label" for="loginUsername">Username</label>
                                <div class="input-with-icon">
                                    <span class="form-icon"><i class="fas fa-user"></i></span>
                                    <input type="text" id="loginUsername" name="username" value="{{ old('username') }}" placeholder="Masukkan username Anda" required autofocus>
                                </div>
                            </div>
                            

                            <div class="form-group">
                                <label class="form-label" for="loginPassword">Password</label>
                                <div class="input-with-icon">
                                    <span class="form-icon"><i class="fas fa-lock"></i></span>
                                    <input type="password" id="loginPassword" name="password" placeholder="Masukkan password" required>
                                    <button type="button" class="password-toggle" onclick="togglePassword('loginPassword')">
                                        <i class="fas fa-eye" id="loginPasswordToggle"></i>
                                    </button>
                                </div>
                            </div>
                            

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="rememberMe" name="remember">
                                    <label class="form-check-label" for="rememberMe">Ingat Saya</label>
                                </div>
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}" class="text-decoration-none fw-semibold" style="color: var(--primary-color);">Lupa Password?</a>
                                @endif
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-shield"></i>
                                <span class="ms-2">Masuk Sekarang</span>
                            </button>
                        </form>
                    </div>

                    <div class="tab-pane fade {{ $resolvedTab === 'register' ? 'show active' : '' }}" id="register" role="tabpanel" aria-labelledby="register-tab">
                        <form method="POST" id="registerForm" action="{{ route('register', absolute: false) }}">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6 form-group">
                                    <label class="form-label" for="registerFirstName">Nama Depan</label>
                                    <div class="input-with-icon">
                                        <span class="form-icon"><i class="fas fa-id-card"></i></span>
                                        <input type="text" id="registerFirstName" name="nama_depan" value="{{ old('nama_depan') }}" placeholder="Nama depan" required>
                                    </div>
                                    @error('nama_depan')
                                        <div class="text-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 form-group">
                                    <label class="form-label" for="registerLastName">Nama Belakang</label>
                                    <div class="input-with-icon">
                                        <span class="form-icon"><i class="fas fa-id-badge"></i></span>
                                        <input type="text" id="registerLastName" name="nama_belakang" value="{{ old('nama_belakang') }}" placeholder="Nama belakang">
                                    </div>
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-7 form-group">
                                    <label class="form-label" for="registerEmail">Email</label>
                                    <div class="input-with-icon">
                                        <span class="form-icon"><i class="fas fa-envelope"></i></span>
                                        <input type="email" id="registerEmail" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>
                                    </div>
                                    @error('email')
                                        <div class="text-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-5 form-group">
                                    <label class="form-label" for="registerPhone">No HP</label>
                                    <div class="input-with-icon">
                                        <span class="form-icon"><i class="fas fa-phone"></i></span>
                                        <input type="tel" id="registerPhone" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxx" required>
                                    </div>
                                    @error('no_hp')
                                        <div class="text-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-7 form-group">
                                    <label class="form-label" for="registerUsername">Username</label>
                                    <div class="input-with-icon">
                                        <span class="form-icon"><i class="fas fa-user-circle"></i></span>
                                        <input type="text" id="registerUsername" name="username" value="{{ old('username') }}" placeholder="Username" required>
                                    </div>
                                    @error('username')
                                        <div class="text-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-5 form-group">
                                    <label class="form-label" for="registerRole">Role</label>
                                    <div class="input-with-icon">
                                        <span class="form-icon"><i class="fas fa-layer-group"></i></span>
                                        <select id="registerRole" name="role" required>
                                            <option value="" disabled {{ old('role') ? '' : 'selected' }}>Pilih Role</option>
                                            <option value="admin" {{ old('role')==='admin' ? 'selected' : '' }}>Admin</option>
                                            <option value="owner" {{ old('role')==='owner' ? 'selected' : '' }}>Owner</option>
                                            <option value="manajer" {{ old('role')==='manajer' ? 'selected' : '' }}>Manajer</option>
                                            <option value="kasir" {{ old('role')==='kasir' ? 'selected' : '' }}>Kasir</option>
                                        </select>
                                    </div>
                                    @error('role')
                                        <div class="text-error">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6 form-group">
                                    <label class="form-label" for="registerPassword">Password</label>
                                    <div class="input-with-icon">
                                        <span class="form-icon"><i class="fas fa-lock"></i></span>
                                        <input type="password" id="registerPassword" name="password" placeholder="Password" required>
                                        <button type="button" class="password-toggle" onclick="togglePassword('registerPassword')">
                                            <i class="fas fa-eye" id="registerPasswordToggle"></i>
                                        </button>
                                    </div>
                                    @error('password')
                                        <div class="text-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6 form-group">
                                    <label class="form-label" for="confirmPassword">Konfirmasi Password</label>
                                    <div class="input-with-icon">
                                        <span class="form-icon"><i class="fas fa-check"></i></span>
                                        <input type="password" id="confirmPassword" name="password_confirmation" placeholder="Ulangi password" required>
                                        <button type="button" class="password-toggle" onclick="togglePassword('confirmPassword')">
                                            <i class="fas fa-eye" id="confirmPasswordToggle"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="registerAddress">Alamat Lengkap</label>
                                <div class="input-with-icon">
                                    <span class="form-icon" style="top: 20px;"><i class="fas fa-location-dot"></i></span>
                                    <textarea id="registerAddress" name="alamat" placeholder="Alamat lengkap" required>{{ old('alamat') }}</textarea>
                                </div>
                            </div>
                            @error('alamat')
                                <div class="text-error">{{ $message }}</div>
                            @enderror

                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="agreeTerms" required>
                                <label class="form-check-label" for="agreeTerms">
                                    Saya setuju dengan <strong>Syarat & Ketentuan</strong>
                                </label>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-user-plus"></i>
                                <span class="ms-2">Registrasi Sekarang</span>
                            </button>
                        </form>
                    </div>
                </div>

                <div class="auth-footer">
                    <p class="mb-0">&copy; {{ date('Y') }} NusantaraFunds. All rights reserved.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Login Error Modal -->
    <div class="modal fade" id="loginErrorModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="fas fa-circle-exclamation me-2"></i>Login Gagal</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <i class="fas fa-lock fa-3x text-danger mb-3"></i>
                    <p class="modal-message mb-0" id="loginErrorMessage"></p>
                </div>
                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="btn btn-danger px-4" data-bs-dismiss="modal">Coba Lagi</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Registration Success Modal -->
    <div class="modal fade" id="registerStatusModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title"><i class="fas fa-user-clock me-2"></i>Registrasi Berhasil</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <p class="modal-message mb-0">
                        Pendaftaran Anda berhasil!<br>
                        ID Akun: <strong id="registeredUserId"></strong><br>
                        Menunggu persetujuan admin.
                    </p>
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

        document.addEventListener('DOMContentLoaded', () => {
            const registration = @json(session('registration_success'));
            if (registration) {
                const modal = new bootstrap.Modal(document.getElementById('registerStatusModal'));
                document.getElementById('registeredUserId').textContent = registration.id;
                modal.show();
            }

            const loginErrors = @json($loginErrorMessages->values());
            if (loginErrors.length) {
                const errorModal = new bootstrap.Modal(document.getElementById('loginErrorModal'));
                document.getElementById('loginErrorMessage').textContent = loginErrors[0];
                errorModal.show();
            }
        });
    </script>
</body>
</html>
