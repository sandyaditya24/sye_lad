<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - SYE_LAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #E8B4B8;
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: system-ui, -apple-system, sans-serif;
            padding: 20px;
        }
        .card-register {
            background: #ffffff;
            border: 8px solid #B85C5C;
            border-radius: 28px;
            width: 100%;
            max-width: 400px;
            padding: 30px 28px;
            text-align: center;
            box-shadow: 0 8px 24px rgba(0,0,0,0.06);
        }
        .register-title {
            color: #C0392B;
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 20px;
        }
        .form-label-custom {
            display: block;
            text-align: left;
            font-size: 12px;
            font-weight: 500;
            color: #333;
            margin-bottom: 4px;
        }
        .input-group-custom {
            display: flex;
            align-items: center;
            border: 1.5px solid #666666;
            border-radius: 2px;
            background: #ffffff;
            margin-bottom: 12px;
            padding: 0 10px;
        }
        .input-group-custom i {
            color: #222;
            font-size: 15px;
        }
        .input-custom {
            border: none;
            outline: none;
            width: 100%;
            padding: 7px 10px;
            font-size: 12px;
        }
        .btn-daftar {
            background-color: #B85C5C;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            padding: 7px 0;
            width: 130px;
            margin: 12px auto 14px auto;
            display: block;
            cursor: pointer;
        }
        .btn-daftar:hover {
            background-color: #9E4B4B;
        }
        .login-back-text {
            font-size: 11px;
            color: #444;
        }
        .login-back-text a {
            color: #C0392B;
            font-weight: 600;
            text-decoration: none;
        }
    </style>
</head>
<body>

    <div class="card-register">
        <div class="register-title">Daftar Akun</div>

        <form action="{{ route('register.post') }}" method="POST">
            @csrf

            <label class="form-label-custom">Nama Lengkap</label>
            <div class="input-group-custom">
                <i class="bi bi-person"></i>
                <input type="text" name="name" class="input-custom" required>
            </div>

            <label class="form-label-custom">Email</label>
            <div class="input-group-custom">
                <i class="bi bi-envelope"></i>
                <input type="email" name="email" class="input-custom" required>
            </div>

            <label class="form-label-custom">Nomor Hp</label>
            <div class="input-group-custom">
                <i class="bi bi-telephone"></i>
                <input type="tel" name="phone" class="input-custom" required>
            </div>

            <label class="form-label-custom">Kata sandi</label>
            <div class="input-group-custom">
                <i class="bi bi-lock"></i>
                <input type="password" name="password" class="input-custom" required>
            </div>

            <label class="form-label-custom">Konfirmasi Katasa Sandi</label>
            <div class="input-group-custom">
                <i class="bi bi-lock"></i>
                <input type="password" name="password_confirmation" class="input-custom" required>
            </div>

            <button type="submit" class="btn-daftar">Daftar</button>
        </form>

        <div class="login-back-text">
            Sudah punya akun ? <a href="{{ route('login') }}">Login disini</a>
        </div>
    </div>

</body>
</html>