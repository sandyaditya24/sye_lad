<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SYE_LAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #fceeee; font-family: sans-serif; }
        .sidebar { background-color: #ffffff; min-height: 100vh; border-right: 1px solid #ebd0d0; }
        .nav-link { color: #555; font-weight: 500; border-radius: 8px; margin-bottom: 6px; }
        .nav-link.active, .nav-link:hover { background-color: #B85C5C; color: #fff; }
        .card-stat { border: none; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 p-3 sidebar">
                <div class="text-center mb-4">
                    <h5 class="fw-bold" style="color: #B85C5C;">SYE_LAD ADMIN</h5>
                    <small class="text-muted">Halo, {{ auth()->user()->name }}</small>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.menu.index') }}"><i class="bi bi-egg-fried me-2"></i> Kelola Menu</a>
                    </li>
                    <li class="nav-item mt-4">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger w-100 text-start border-0">
                                <i class="bi bi-box-arrow-right me-2"></i> Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </div>

            <!-- Konten Utama -->
            <div class="col-md-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="fw-bold" style="color: #B85C5C;">Panel Kontrol Utama</h4>
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="card card-stat p-3 bg-white">
                            <h6 class="text-muted">Total Menu Salad</h6>
                            <h2 class="fw-bold text-success">{{ \App\Models\Menu::count() }}</h2>
                            <a href="{{ route('admin.menu.index') }}" class="small text-decoration-none" style="color:#B85C5C;">Lihat daftar menu &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>