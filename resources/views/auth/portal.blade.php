<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Peran - SYE_LAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
        .card-portal {
            background: #ffffff;
            border: 8px solid #B85C5C;
            border-radius: 28px;
            width: 100%;
            max-width: 380px;
            padding: 36px 30px;
            text-align: center;
            box-shadow: 0 8px 24px rgba(0,0,0,0.06);
        }
        .portal-title {
            color: #C0392B;
            font-weight: 700;
            font-size: 16px;
            margin-bottom: 16px;
        }
        .portal-logo {
            max-width: 85px;
            height: auto;
            margin-bottom: 14px;
        }
        .portal-subtitle {
            font-size: 11px;
            color: #555555;
            margin-bottom: 24px;
            font-weight: 500;
        }
        .btn-role {
            background-color: #B85C5C;
            color: #ffffff;
            font-size: 13px;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            padding: 9px 0;
            width: 100%;
            display: block;
            text-decoration: none;
            margin-bottom: 12px;
            transition: 0.2s;
        }
        .btn-role:hover {
            background-color: #9E4B4B;
            color: #ffffff;
        }
    </style>
</head>
<body>

    <div class="card-portal">
        <div class="portal-title">Sye_lad Salad buah</div>
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="portal-logo">
        <div class="portal-subtitle">Segarkan Harimu bareng SYE_LAD!</div>

        <a href="{{ route('login') }}" class="btn-role">Saya Admin</a>
        <a href="{{ route('login') }}" class="btn-role mb-0">Saya Pembeli</a>
    </div>

</body>
</html>