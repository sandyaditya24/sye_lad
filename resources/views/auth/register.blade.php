<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - SYE_LAD</title>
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

        .register-card {
            width: 100%;
            max-width: 480px;
            background-color: var(--card-bg);
            border-radius: 24px;
            padding: 32px 28px;
            box-shadow: 0 10px 30px rgba(131, 59, 64, 0.12);
        }

        .brand-logo {
            width: 88px;
            height: 88px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #E5C4C8;
            margin-bottom: 12px;
        }

        .register-title {
            color: var(--primary-terracotta);
            font-weight: 700;
            font-size: 23px;
            margin-bottom: 4px;
        }

        .register-subtitle {
            color: var(--text-muted);
            font-size: 13px;
            margin-bottom: 20px;
        }

        .form-label-custom {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 5px;
        }

        .form-control-custom {
            background-color: var(--input-bg);
            border: 1px solid transparent;
            border-radius: 12px;
            padding: 10px 14px;
            font-size: 13.5px;
            color: var(--text-dark);
        }

        .form-control-custom:focus {
            background-color: #ffffff;
            border-color: var(--primary-terracotta);
            box-shadow: 0 0 0 3px rgba(158, 76, 82, 0.14);
            outline: none;
        }

        .input-wrapper {
            position: relative;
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

        .btn-submit-register {
            width: 100%;
            background-color: var(--primary-terracotta);
            color: #ffffff;
            border: none;
            border-radius: 14px;
            padding: 12px;
            font-size: 14.5px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-submit-register:hover {
            background-color: var(--primary-hover);
        }

        .login-link {
            color: var(--primary-terracotta);
            font-weight: 700;
            text-decoration: none;
        }

        .login-link:hover {
            text-decoration: underline;
            color: var(--primary-hover);
        }
    </style>
</head>
<body>
    <div class="register-card">
        <div class="text-center">
            <img src="{{ asset('images/logo.png') }}" onerror="this.src='https://placehold.co/88x88/9E4C52/ffffff?text=SYE_LAD'" alt="Logo SYE_LAD" class="brand-logo">
            <h1 class="register-title">Pendaftaran Akun Baru</h1>
            <p class="register-subtitle">Lengkapi data diri untuk memesan produk SYE_LAD</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 small rounded-3" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('register.proses') }}">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label form-label-custom">Nama Lengkap</label>
                <input type="text" id="name" name="name" class="form-control form-control-custom" placeholder="Contoh: Siti Rahma" value="{{ old('name') }}" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label form-label-custom">Alamat Surel (Email)</label>
                <input type="email" id="email" name="email" class="form-control form-control-custom" placeholder="contoh: siti.rahma@email.com" value="{{ old('email') }}" required>
            </div>

            <div class="mb-3">
                <label for="no_hp" class="form-label form-label-custom">Nomor WhatsApp / HP Aktif</label>
                <input type="text" id="no_hp" name="no_hp" class="form-control form-control-custom" placeholder="0812-3456-7890" value="{{ old('no_hp') }}" required>
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label form-label-custom">Alamat Pengiriman (Domisili)</label>
                <input type="text" id="alamat" name="alamat" class="form-control form-control-custom" placeholder="Contoh: Jl. Merdeka No. 45, Pontianak" value="{{ old('alamat') }}">
            </div>

            <div class="row g-2 mb-3">
                <div class="col-12 col-sm-6">
                    <label for="password" class="form-label form-label-custom">Kata Sandi</label>
                    <div class="input-wrapper">
                        <input type="password" id="password" name="password" class="form-control form-control-custom" placeholder="Minimal 6 karakter" minlength="6" required>
                        <button type="button" class="btn-toggle-pass" onclick="togglePass('password', 'eye1')">
                            <i class="bi bi-eye-slash" id="eye1"></i>
                        </button>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <label for="password_confirmation" class="form-label form-label-custom">Konfirmasi Sandi</label>
                    <div class="input-wrapper">
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control form-control-custom" placeholder="Ulangi kata sandi" minlength="6" required>
                        <button type="button" class="btn-toggle-pass" onclick="togglePass('password_confirmation', 'eye2')">
                            <i class="bi bi-eye-slash" id="eye2"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="setuju" required checked>
                <label class="form-check-label small text-muted" for="setuju">
                    Saya menyetujui syarat &amp; ketentuan pemesanan UMKM SYE_LAD
                </label>
            </div>

            <button type="submit" class="btn-submit-register">DAFTAR AKUN SEKARANG</button>
        </form>

        <div class="text-center mt-4 small" style="color: var(--text-muted);">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="login-link">Masuk di sini</a>
        </div>
    </div>

    <script>
        function togglePass(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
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
    </script>
</body>
</html>
