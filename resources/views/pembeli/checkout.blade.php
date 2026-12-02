<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout Pesanan - SYE_LAD</title>
    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --bg-canvas: #EAD0D3;
            --bg-sidebar: #F7EBEB;
            --primary-terracotta: #A34E54;
            --primary-hover: #8B3E43;
        }

        body {
            background-color: var(--bg-canvas);
            font-family: system-ui, -apple-system, sans-serif;
            margin: 0;
            padding: 0;
        }

        /* --- SIDEBAR --- */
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
            max-width: 90px;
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
            padding: 10px 16px;
            border-radius: 16px;
            color: #444;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: 0.2s;
        }

        .nav-item-link:hover {
            background-color: #ebd5d8;
            color: #000;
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

        .nav-logout {
            margin-top: auto;
        }

        /* --- KONTEN UTAMA --- */
        .main-wrapper {
            margin-left: 240px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .top-navbar {
            background-color: #ffffff;
            padding: 12px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 5px rgba(0,0,0,0.03);
            position: sticky;
            top: 0;
            z-index: 90;
        }

        .content-body {
            padding: 24px 32px;
            flex-grow: 1;
        }

        .page-title {
            color: #C0392B;
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        /* Checkout Card Form */
        .checkout-card {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            margin-bottom: 20px;
        }

        .form-section-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--primary-terracotta);
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 600;
            color: #444;
            margin-bottom: 4px;
        }

        .form-control, .form-select {
            border-radius: 8px;
            border: 1.5px solid #dcdcdc;
            font-size: 13px;
            padding: 8px 12px;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-terracotta);
            box-shadow: 0 0 0 0.2rem rgba(163, 78, 84, 0.15);
        }

        .payment-method-box {
            border: 1.5px solid #e0b8bc;
            border-radius: 10px;
            padding: 12px 14px;
            background-color: #fff9f9;
            margin-bottom: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .payment-method-box input[type="radio"] {
            accent-color: var(--primary-terracotta);
        }

        .order-summary-box {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            position: sticky;
            top: 80px;
        }

        .btn-bayar {
            background-color: var(--primary-terracotta);
            color: #ffffff;
            font-weight: 600;
            font-size: 14px;
            border: none;
            border-radius: 10px;
            padding: 12px;
            width: 100%;
            transition: 0.2s;
            cursor: pointer;
        }

        .btn-bayar:hover {
            background-color: var(--primary-hover);
        }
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
                @if(isset($cartCount) && $cartCount > 0)
                    <span class="badge-cart-pill">{{ $cartCount }}</span>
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

    <!-- WRAPPER KONTEN KANAN -->
    <div class="main-wrapper">
        <header class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('keranjang') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Keranjang
                </a>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="d-flex align-items-center gap-2 fw-semibold small text-dark">
                    <i class="bi bi-person-circle fs-5" style="color: var(--primary-terracotta);"></i>
                    <span>{{ Auth::check() ? Auth::user()->name : 'Pelanggan SYE_LAD' }}</span>
                </div>
            </div>
        </header>

        <main class="content-body">
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show py-2 px-3 small rounded-3 mb-3">
                    <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show py-2 px-3 small rounded-3 mb-3">
                    <i class="bi bi-exclamation-triangle me-1"></i> {{ $errors->first() }}
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="page-title">Pengiriman &amp; Pembayaran Checkout</div>

            <form action="{{ route('checkout.proses') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-4">
                    <!-- Kolom Informasi Pengiriman & Metode Pembayaran -->
                    <div class="col-lg-8">
                        
                        <!-- Bagian Alamat Pengiriman -->
                        <div class="checkout-card">
                            <div class="form-section-title">
                                <i class="bi bi-geo-alt-fill"></i> Alamat &amp; Penerima Pesanan
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama Penerima</label>
                                    <input type="text" name="nama_penerima" class="form-control" value="{{ old('nama_penerima', $user->name ?? Auth::user()->name ?? '') }}" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nomor WhatsApp Aktif</label>
                                    <input type="tel" name="no_telp" class="form-control" value="{{ old('no_telp', $user->no_telp ?? Auth::user()->no_telp ?? '') }}" placeholder="08xxxxxxxxxx" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Alamat Lengkap Pengiriman</label>
                                <textarea name="alamat_kirim" class="form-control" rows="2" required placeholder="Tuliskan nama jalan, nomor rumah, dan patokan pengiriman...">{{ old('alamat_kirim', $user->alamat ?? Auth::user()->alamat ?? '') }}</textarea>
                            </div>
                            <div>
                                <label class="form-label">Catatan Tambahan untuk Driver / Penjual</label>
                                <input type="text" name="catatan" class="form-control" value="{{ old('catatan') }}" placeholder="Contoh: Titipkan di pos satpam jika tidak ada orang">
                            </div>
                        </div>

                        <!-- Bagian Metode Pembayaran -->
                        <div class="checkout-card">
                            <div class="form-section-title">
                                <i class="bi bi-wallet2"></i> Pembayaran QRIS UMKM SYE_LAD
                            </div>

                            <label class="payment-method-box">
                                <div class="d-flex align-items-center gap-3">
                                    <i class="bi bi-qr-code-scan fs-4" style="color: var(--primary-terracotta);"></i>
                                    <div>
                                        <div class="fw-bold small text-dark">QRIS (Gopay, OVO, ShopeePay, DANA, Mobile Banking)</div>
                                        <div class="text-muted" style="font-size: 11px;">Unggah bukti pembayaran QRIS sekarang atau susulan di halaman Pesanan Saya</div>
                                    </div>
                                </div>
                                <input type="radio" name="metode_pembayaran" value="QRIS" checked>
                            </label>

                            <div class="mt-3">
                                <label class="form-label">Unggah Bukti Pembayaran QRIS (Opsional)</label>
                                <input type="file" name="bukti_bayar" class="form-control" accept="image/jpeg,image/png,image/jpg">
                                <small class="text-muted" style="font-size: 11px;">Format JPG/PNG maksimal 3MB.</small>
                            </div>
                        </div>

                    </div>

                    <!-- Kolom Ringkasan Rincian Tagihan -->
                    <div class="col-lg-4">
                        <div class="order-summary-box">
                            <h6 class="fw-bold mb-3" style="color: var(--primary-terracotta);">Rincian Tagihan</h6>
                            
                            @forelse($keranjangs ?? collect() as $item)
                                <div class="d-flex justify-content-between small text-muted mb-2">
                                    <span>{{ $item->menu->nama_menu ?? 'Menu' }} ({{ $item->varian_ukuran }}, {{ $item->jumlah }}x)</span>
                                    <span class="fw-semibold text-dark">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                </div>
                            @empty
                                <div class="small text-muted mb-2">Tidak ada item di keranjang.</div>
                            @endforelse
                            <hr>
                            <div class="d-flex justify-content-between fw-bold mb-4">
                                <span>Total Pembayaran</span>
                                <span class="fs-5" style="color: var(--primary-terracotta);">Rp {{ number_format($totalBelanja ?? 0, 0, ',', '.') }}</span>
                            </div>

                            <button type="submit" class="btn-bayar">
                                <i class="bi bi-check-circle me-1"></i> Konfirmasi Pesanan Sekarang
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </main>
    </div>

    @include('partials.logout-modal')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>