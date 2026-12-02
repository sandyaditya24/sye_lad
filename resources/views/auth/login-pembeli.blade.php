<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pembeli - SYE_LAD</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #E8B4B8; /* Nuansa pink pastel */
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: system-ui, -apple-system, sans-serif;
            margin: 0;
            padding: 24px;
        }

        .card-auth {
            background: #ffffff;
            border: 8px solid #B85C5C; /* Border tebal terakota sesuai wireframe */
            border-radius: 32px;
            width: 100%;
            max-width: 400px;
            padding: 36px 30px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.08);
            text-align: center;
        }

        .auth-title {
            color: #9E4B4B;
            font-weight: 700;
            font-size: 22px;
            margin-bottom: 8px;
        }

        .auth-subtitle {
            color: #7a7a7a;
            font-size: 13px;
            margin-bottom: 24px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #555555;
            text-align: left;
            display: block;
            margin-bottom: 6px;
        }

        .form-control {
            border-radius: 10px;
            border: 1.5px solid #dcdcdc;
            padding: 10px 14px;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: #B85C5C;
            box-shadow: 0 0 0 0.2rem rgba(184, 92, 92, 0.2);
        }

        .btn-auth {
            background-color: #9E4B4B;
            color: #ffffff;
            font-weight: 600;
            font-size: 15px;
            border: none;
            border-radius: 10px;
            padding: 11px 0;
            width: 100%;
            transition: background-color 0.2s ease;
            margin-top: 10px;
        }

        .btn-auth:hover {
            background-color: #823a3a;
            color: #ffffff;
        }

        .auth-footer {
            margin-top: 20px;
            font-size: 13px;
            color: #666666;
        }

        .auth-footer a {
            color: #9E4B4B;
            font-weight: 600;
            text-decoration: none;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="card-auth">
        <h1 class="auth-title">Login Pembeli</h1>
        <p class="auth-subtitle">Masuk untuk menikmati kesegaran SYE_LAD</p>

        <form action="{{ route('pembeli.login.post') }}" method="POST">
            @csrf
            
            <div class="mb-3 text-start">
                <label for="email" class="form-label">Alamat Email / Nomor HP</label>
                <input type="text" class="form-control" id="email" name="email" placeholder="Contoh: pembeli@gmail.com" required>
            </div>

            <div class="mb-3 text-start">
                <label for="password" class="form-label">Kata Sandi</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan kata sandi" required>
            </div>

            <button type="submit" class="btn-auth">Masuk</button>
        </form>

        <div class="auth-footer">
            Belum punya akun? <a href="{{ route('register.pembeli') }}">Daftar sekarang</a>
            <div class="mt-2">
                <a href="{{ route('portal') }}" class="text-secondary small">&larr; Kembali ke pilihan peran</a>
            </div>
        </div>
    </div>

</body>
</html>