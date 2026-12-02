<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - SYE_LAD</title>
    <!-- Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --bg-canvas: #EAD0D3;
            --bg-sidebar: #F7EBEB;
            --primary-terracotta: #A34E54;
            --primary-hover: #8B3E43;
            --accent-pink: #EAD0D3;
        }

        body {
            background-color: var(--bg-canvas);
            font-family: system-ui, -apple-system, sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .sidebar {
            width: 240px;
            min-height: 100vh;
            background-color: var(--bg-sidebar);
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            z-index: 100;
            border-right: 1px solid rgba(0,0,0,0.06);
        }

        .sidebar-logo-area {
            text-align: center;
            margin-bottom: 24px;
        }

        .sidebar-logo {
            max-width: 85px;
            height: auto;
            object-fit: contain;
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex-grow: 1;
        }

        .nav-item-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            color: #444;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .nav-item-link:hover {
            background-color: #EAD0D3;
            color: var(--primary-terracotta);
        }

        .nav-item-link.active {
            background-color: var(--primary-terracotta);
            color: #ffffff;
            font-weight: 600;
        }

        .badge-cart-pill {
            background-color: #d9534f;
            color: white;
            font-size: 11px;
            padding: 2px 8px;
            border-radius: 12px;
            margin-left: auto;
        }

        .main-wrapper {
            margin-left: 240px;
            min-height: 100vh;
            padding: 24px 30px 60px 30px;
        }

        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-wrapper { margin-left: 0; padding: 16px 14px 90px 14px; }
        }

        .cart-card {
            background-color: #ffffff;
            border-radius: 16px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.04);
            border: none;
            padding: 18px;
            margin-bottom: 14px;
        }

        .item-img {
            width: 80px;
            height: 80px;
            border-radius: 12px;
            object-fit: cover;
            background-color: #f7ebeb;
        }

        .btn-stepper {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            border: 1px solid #ddd;
            background: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: bold;
            color: #555;
            transition: 0.2s;
        }

        .btn-stepper:hover {
            background-color: var(--primary-terracotta);
            color: #fff;
            border-color: var(--primary-terracotta);
        }

        .summary-card {
            background-color: #ffffff;
            border-radius: 20px;
            border: none;
            box-shadow: 0 6px 20px rgba(0,0,0,0.05);
            padding: 24px;
            position: sticky;
            top: 24px;
        }

        .btn-checkout {
            background-color: var(--primary-terracotta);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-size: 15px;
            font-weight: 600;
            width: 100%;
            transition: 0.2s;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .btn-checkout:hover {
            background-color: var(--primary-hover);
            color: #ffffff;
        }

        /* Mobile Bottom Nav */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background-color: #ffffff;
            display: none;
            justify-content: space-around;
            padding: 10px 0 8px 0;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.05);
            z-index: 1000;
        }

        @media (max-width: 768px) {
            .bottom-nav { display: flex; }
        }

        .bottom-nav-item {
            text-align: center;
            color: #888;
            text-decoration: none;
            font-size: 11px;
            font-weight: 500;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
        }

        .bottom-nav-item i { font-size: 20px; }
        .bottom-nav-item.active { color: var(--primary-terracotta); font-weight: 700; }
    </style>
</head>
<body>

    <!-- SIDEBAR KIRI -->
    <aside class="sidebar">
        <div class="sidebar-logo-area">
            <img src="{{ asset('images/logo.png') }}" onerror="this.src='https://placehold.co/100x100/A34E54/ffffff?text=SYE_LAD'" alt="Logo SYE_LAD" class="sidebar-logo">
            <h5 class="fw-bold mt-2 mb-0" style="color: var(--primary-terracotta); font-size: 16px;">SYE_LAD</h5>
            <small class="text-muted" style="font-size: 11px;">Salad Buah Segar</small>
        </div>

        @php
            $sidebarCartCount = isset($cartCount) ? $cartCount : (isset($keranjangs) ? $keranjangs->sum('jumlah') : 0);
        @endphp
        <nav class="nav-menu">
            <a href="{{ route('beranda') }}" class="nav-item-link">
                <i class="bi bi-house-door"></i>
                <span>Beranda</span>
            </a>
            <a href="{{ route('produk') }}" class="nav-item-link">
                <i class="bi bi-grid"></i>
                <span>Menu Produk</span>
            </a>
            <a href="{{ route('keranjang') }}" class="nav-item-link active">
                <i class="bi bi-bag"></i>
                <span>Keranjang</span>
                @if($sidebarCartCount > 0)
                    <span class="badge-cart-pill">{{ $sidebarCartCount }}</span>
                @endif
            </a>
            <a href="{{ route('pesanan') }}" class="nav-item-link">
                <i class="bi bi-receipt"></i>
                <span>Pesanan Saya</span>
            </a>
            <a href="{{ route('profil') }}" class="nav-item-link">
                <i class="bi bi-person"></i>
                <span>Profil Akun</span>
            </a>
        </nav>

        <div class="mt-auto">
            <button type="button" class="btn btn-outline-danger w-100 btn-sm rounded-pill py-2" data-bs-toggle="modal" data-bs-target="#logoutModal">
                <i class="bi bi-box-arrow-right me-1"></i> Keluar
            </button>
        </div>
    </aside>

    <!-- KONTEN UTAMA KERANJANG -->
    <div class="main-wrapper">
        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
            <div>
                <h4 class="fw-bold mb-1" style="color: var(--primary-terracotta);">Keranjang Belanja</h4>
                <small class="text-muted">Periksa kembali daftar pesanan salad Anda sebelum checkout</small>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('produk') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    <i class="bi bi-arrow-left me-1"></i> Tambah Menu Lain
                </a>
                <div class="d-flex align-items-center gap-2 fw-semibold small text-dark bg-white px-3 py-1.5 rounded-pill shadow-sm">
                    <i class="bi bi-person-circle fs-5" style="color: var(--primary-terracotta);"></i>
                    <span>{{ Auth::check() ? Auth::user()->name : 'Pelanggan SYE_LAD' }}</span>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show py-2 px-3 small rounded-3 mb-3">
                <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show py-2 px-3 small rounded-3 mb-3">
                <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
                <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($keranjangs->isEmpty())
            <div class="text-center py-5 bg-white rounded-4 shadow-sm p-4">
                <i class="bi bi-bag-x display-2 text-muted"></i>
                <h5 class="fw-bold mt-3 text-dark">Keranjang Belanja Masih Kosong</h5>
                <p class="text-muted small">Yuk, pilih menu salad buah segar favorit Anda sekarang juga!</p>
                <a href="{{ route('produk') }}" class="btn btn-checkout rounded-pill px-4 d-inline-block w-auto mt-2">
                    <i class="bi bi-basket2 me-1"></i> Mulai Pesan Salad
                </a>
            </div>
        @else
            <div class="row g-4">
                <!-- Daftar Item Keranjang -->
                <div class="col-lg-8">
                    @foreach($keranjangs as $item)
                        <div class="cart-card">
                            <div class="d-flex gap-3 align-items-center">
                                <img src="{{ $item->menu->foto_url ?? asset('images/logo.png') }}"
                                     onerror="this.src='{{ asset('images/logo.png') }}'"
                                     class="item-img"
                                     alt="{{ $item->menu->nama_menu }}">

                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <span class="badge bg-light text-muted border mb-1" style="font-size: 10px;">{{ $item->menu->kategori->nama_kategori ?? 'Salad' }}</span>
                                            <h6 class="fw-bold mb-1 text-dark">{{ $item->menu->nama_menu }}</h6>
                                            <div class="badge rounded-pill text-dark border py-1 px-2" style="background-color: #FAF0F1; font-size: 11px;">
                                                <i class="bi bi-cup-straw me-1 text-danger"></i> Varian: {{ $item->varian_ukuran }}
                                            </div>
                                        </div>

                                        <form action="{{ route('keranjang.hapus', $item->id) }}" method="POST" onsubmit="return confirm('Hapus item ini dari keranjang?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm text-danger p-0 border-0" title="Hapus">
                                                <i class="bi bi-trash3 fs-6"></i>
                                            </button>
                                        </form>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                                        <div class="fw-bold" style="color: var(--primary-terracotta);">
                                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                        </div>

                                        <div class="d-flex align-items-center gap-2">
                                            <form action="{{ route('keranjang.update', $item->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="aksi" value="kurang">
                                                <button type="submit" class="btn-stepper">-</button>
                                            </form>
                                            <span class="fw-bold px-2 small">{{ $item->jumlah }}</span>
                                            <form action="{{ route('keranjang.update', $item->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="aksi" value="tambah">
                                                <button type="submit" class="btn-stepper">+</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Ringkasan Tagihan & Tombol Checkout -->
                <div class="col-lg-4">
                    <div class="summary-card">
                        <h6 class="fw-bold mb-3 pb-2 border-bottom" style="color: var(--primary-terracotta);">Ringkasan Belanja</h6>
                        
                        <div class="d-flex justify-content-between small text-muted mb-2">
                            <span>Total Porsi Produk</span>
                            <span class="fw-bold text-dark">{{ $keranjangs->sum('jumlah') }} Porsi</span>
                        </div>
                        <div class="d-flex justify-content-between small text-muted mb-3">
                            <span>Metode Pembayaran</span>
                            <span class="fw-semibold text-dark"><i class="bi bi-qr-code me-1 text-danger"></i> QRIS</span>
                        </div>

                        <hr class="my-3">

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fw-bold text-dark">Total Pembayaran</span>
                            <span class="fw-bold fs-5" style="color: var(--primary-terracotta);">Rp {{ number_format($totalBelanja, 0, ',', '.') }}</span>
                        </div>

                        <a href="{{ route('checkout') }}" class="btn-checkout">
                            <i class="bi bi-credit-card me-1"></i> Lanjut ke Checkout
                        </a>

                        <small class="text-muted d-block text-center mt-3" style="font-size: 11px;">
                            <i class="bi bi-shield-check text-success me-1"></i> Pembayaran aman didukung QRIS resmi UMKM
                        </small>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- MOBILE BOTTOM NAV -->
    <nav class="bottom-nav">
        <a href="{{ route('beranda') }}" class="bottom-nav-item">
            <i class="bi bi-house"></i>
            <span>Beranda</span>
        </a>
        <a href="{{ route('produk') }}" class="bottom-nav-item">
            <i class="bi bi-grid"></i>
            <span>Menu</span>
        </a>
        <a href="{{ route('keranjang') }}" class="bottom-nav-item active">
            <i class="bi bi-bag-fill"></i>
            <span>Keranjang</span>
        </a>
        <a href="{{ route('pesanan') }}" class="bottom-nav-item">
            <i class="bi bi-receipt"></i>
            <span>Pesanan</span>
        </a>
        <a href="{{ route('profil') }}" class="bottom-nav-item">
            <i class="bi bi-person"></i>
            <span>Profil</span>
        </a>
    </nav>

    @include('partials.logout-modal')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
