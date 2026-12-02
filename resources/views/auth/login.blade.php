<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SYE_LAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --bg-canvas: #EAD0D3;
            --card-bg: #FBF4F5;
            --input-bg: #F3E4E6;
            --primary-terracotta: #9E4C52;
            --primary-hover: #833B40;
            --text-dark: #3B282A;
            --text-muted: #7C6568;
        }

        body {
            background-color: var(--bg-canvas);
            font-family: system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            margin: 0;
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            background-color: var(--card-bg);
            border-radius: 24px;
            padding: 32px 28px;
            box-shadow: 0 10px 30px rgba(131, 59, 64, 0.12);
        }

        .brand-logo {
            width: 92px;
            height: 92px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #E5C4C8;
            margin-bottom: 14px;
        }

        .login-title {
            color: var(--primary-terracotta);
            font-weight: 700;
            font-size: 26px;
            margin-bottom: 4px;
        }

        .login-subtitle {
            color: var(--text-muted);
            font-size: 13.5px;
            margin-bottom: 22px;
        }

        .role-switcher {
            background-color: var(--input-bg);
            border-radius: 14px;
            padding: 4px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px;
            margin-bottom: 20px;
        }

        .role-btn {
            border: none;
            background: transparent;
            color: var(--text-dark);
            padding: 10px 12px;
            border-radius: 11px;
            font-size: 13.5px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            transition: 0.2s;
        }

        .role-btn.active {
            background-color: var(--primary-terracotta);
            color: #ffffff;
            box-shadow: 0 3px 10px rgba(158, 76, 82, 0.28);
        }

        .form-control-custom {
            background-color: var(--input-bg) !important;
            border: 1px solid transparent;
            border-radius: 14px;
            padding: 12px 44px 12px 42px;
            font-size: 14px;
            color: var(--text-dark);
        }

        .form-control-custom:focus {
            background-color: #ffffff !important;
            border-color: var(--primary-terracotta);
            box-shadow: 0 0 0 3px rgba(158, 76, 82, 0.14);
            outline: none;
        }

        .input-wrapper {
            position: relative;
            margin-bottom: 14px;
        }

        .input-icon-left {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 15px;
            pointer-events: none;
        }

        .btn-toggle-pass {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--text-muted);
            cursor: pointer;
            padding: 4px;
        }

        .btn-submit-login {
            width: 100%;
            background-color: var(--primary-terracotta);
            color: #ffffff;
            border: none;
            border-radius: 14px;
            padding: 12px;
            font-size: 15px;
            font-weight: 600;
            margin-top: 6px;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-submit-login:hover {
            background-color: var(--primary-hover);
        }

        .register-link {
            color: var(--primary-terracotta);
            font-weight: 700;
            text-decoration: none;
        }

        .register-link:hover {
            text-decoration: underline;
            color: var(--primary-hover);
        }

        .splash-overlay {
            position: fixed;
            inset: 0;
            background-color: #EFE0E2;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 24px;
            z-index: 9999;
            cursor: pointer;
            transition: opacity 0.45s ease, visibility 0.45s ease;
        }

        .splash-overlay.hide {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
        }

        .splash-logo-card {
            width: 112px;
            height: 112px;
            background-color: #FFFFFF;
            border-radius: 22px;
            box-shadow: 0 8px 24px rgba(158, 76, 82, 0.12);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin-bottom: 18px;
        }

        .splash-logo-card img {
            width: 92px;
            height: 92px;
            object-fit: contain;
        }

        .splash-overlay-title {
            font-size: 22px;
            font-weight: 800;
            color: #9E4C52;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .splash-overlay-subtitle {
            font-size: 13px;
            color: #6E6668;
            margin-bottom: 18px;
        }

        .splash-loader-track {
            width: 120px;
            height: 3px;
            background-color: rgba(158, 76, 82, 0.2);
            border-radius: 999px;
            margin: 0 auto 12px;
            overflow: hidden;
        }

        .splash-loader-fill {
            height: 100%;
            width: 0%;
            background-color: #9E4C52;
            border-radius: 999px;
            transition: width 1.5s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .splash-hint {
            font-size: 11px;
            color: #8E8587;
        }
    </style>
</head>
<body>
    @php
        $showSplash = !session('skip_login_splash') && !$errors->any() && !session('error');
    @endphp
    @if($showSplash)
    <div id="splashScreen" class="splash-overlay" onclick="tutupSplashLogin()">
        <div class="splash-logo-card">
            <img src="{{ asset('images/logo.png') }}" onerror="this.src='https://placehold.co/92x92/9E4C52/ffffff?text=SYE_LAD'" alt="Logo SYE_LAD">
        </div>
        <div class="splash-overlay-title">SYE_LAD</div>
        <div class="splash-overlay-subtitle">Segar, Sehat &amp; Lezat</div>
        <div class="splash-loader-track">
            <div class="splash-loader-fill" id="loginSplashLoaderFill"></div>
        </div>
        <div class="splash-hint">Menyiapkan halaman... (klik untuk lewati)</div>
    </div>
    @endif
    <div class="login-card">
        <div class="text-center">
            <img src="{{ asset('images/logo.png') }}" onerror="this.src='https://placehold.co/92x92/9E4C52/ffffff?text=SYE_LAD'" alt="Logo SYE_LAD" class="brand-logo">
            <h1 class="login-title">Selamat Datang!</h1>
            <p class="login-subtitle">Silakan pilih peran dan masuk ke akun Anda</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success py-2 small rounded-3" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger py-2 small rounded-3" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger py-2 small rounded-3" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" id="loginForm" autocomplete="off">
            @csrf
            <input type="hidden" name="role" id="roleInput" value="{{ old('role', 'pembeli') }}">

            <!-- PILIHAN PERAN SEPERTI AWAL: USER (PEMBELI) & ADMIN -->
            <div class="role-switcher">
                <button type="button" class="role-btn {{ old('role', 'pembeli') === 'pembeli' ? 'active' : '' }}" id="btnRolePembeli" onclick="pilihPeran('pembeli')">
                    <i class="bi bi-person"></i>
                    <span>User (Pembeli)</span>
                </button>
                <button type="button" class="role-btn {{ old('role') === 'admin' ? 'active' : '' }}" id="btnRoleAdmin" onclick="pilihPeran('admin')">
                    <i class="bi bi-shield-check"></i>
                    <span>Admin</span>
                </button>
            </div>

            <div class="input-wrapper">
                <i class="bi bi-person-fill input-icon-left"></i>
                <input type="text" name="email" id="loginInput" class="form-control form-control-custom" placeholder="Username atau Email Pembeli" value="{{ old('email', old('login')) }}" autocomplete="username" required>
            </div>

            <div class="input-wrapper">
                <i class="bi bi-lock-fill input-icon-left"></i>
                <input type="password" name="password" id="passwordInput" class="form-control form-control-custom" placeholder="Kata Sandi Pembeli" autocomplete="current-password" required>
                <button type="button" class="btn-toggle-pass" onclick="togglePassword()" aria-label="Tampilkan atau sembunyikan kata sandi">
                    <i class="bi bi-eye-slash" id="eyeIcon"></i>
                </button>
            </div>

            <button type="submit" class="btn-submit-login" id="btnSubmitLogin">
                {{ old('role', 'pembeli') === 'admin' ? 'Masuk sebagai Admin' : 'Masuk sebagai User' }}
            </button>
        </form>

        <div class="text-center mt-4 small" style="color: var(--text-muted); {{ old('role', 'pembeli') === 'admin' ? 'display: none;' : '' }}" id="registerAreaUser">
            Belum punya akun?
            <a href="{{ route('register') }}" class="register-link">Daftar Sekarang</a>
        </div>

        <div class="text-center mt-4 small" style="color: var(--text-muted); {{ old('role', 'pembeli') === 'admin' ? '' : 'display: none;' }}" id="registerAreaAdmin">
            Belum punya akun Administrator?
            <a href="{{ route('admin.register') }}" class="register-link">Buat Akun Admin</a>
        </div>
    </div>

    <script>
        function pilihPeran(peran, isInitial = false) {
            document.getElementById('roleInput').value = peran;
            const btnPembeli = document.getElementById('btnRolePembeli');
            const btnAdmin = document.getElementById('btnRoleAdmin');
            const btnSubmit = document.getElementById('btnSubmitLogin');
            const registerAreaUser = document.getElementById('registerAreaUser');
            const registerAreaAdmin = document.getElementById('registerAreaAdmin');
            const loginInput = document.getElementById('loginInput');
            const passwordInput = document.getElementById('passwordInput');

            if (peran === 'admin') {
                btnAdmin.classList.add('active');
                btnPembeli.classList.remove('active');
                loginInput.placeholder = 'Username atau Email Admin';
                passwordInput.placeholder = 'Kata Sandi Admin';
                btnSubmit.innerText = 'Masuk sebagai Admin';
                if (registerAreaUser) registerAreaUser.style.display = 'none';
                if (registerAreaAdmin) registerAreaAdmin.style.display = 'block';
            } else {
                btnPembeli.classList.add('active');
                btnAdmin.classList.remove('active');
                loginInput.placeholder = 'Username atau Email Pembeli';
                passwordInput.placeholder = 'Kata Sandi Pembeli';
                btnSubmit.innerText = 'Masuk sebagai User';
                if (registerAreaUser) registerAreaUser.style.display = 'block';
                if (registerAreaAdmin) registerAreaAdmin.style.display = 'none';
            }

            if (!isInitial) {
                if (loginInput) loginInput.value = '';
                if (passwordInput) passwordInput.value = '';
            }
        }

        function togglePassword() {
            const input = document.getElementById('passwordInput');
            const icon = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            }
        }

        function tutupSplashLogin() {
            const splash = document.getElementById('splashScreen');
            if (splash) {
                splash.classList.add('hide');
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const currentRole = document.getElementById('roleInput').value || 'pembeli';
            pilihPeran(currentRole, true);

            const splash = document.getElementById('splashScreen');
            if (splash) {
                const fill = document.getElementById('loginSplashLoaderFill');
                requestAnimationFrame(function () {
                    setTimeout(function () {
                        if (fill) fill.style.width = '100%';
                    }, 60);
                });
                setTimeout(tutupSplashLogin, 1750);
            }
        });

        // Pastikan token CSRF selalu segar jika halaman dibuka kembali dari cache browser
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>
</body>
</html>
