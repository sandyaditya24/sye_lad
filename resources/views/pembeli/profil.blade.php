<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - SYE_LAD</title>
    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --bg-canvas: #EAD0D3;
            --bg-sidebar: #F7EBEB;
            --primary-terracotta: #A34E54;
            --primary-hover: #8B3E43;
            --primary-soft: #F9EBEB;
            --primary-light: #F3D9DC;
            --accent-pink: #DFB8BE;
            --text-dark: #2B2B2B;
            --text-muted: #6c757d;
        }

        body {
            background-color: var(--bg-canvas);
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            margin: 0;
            padding: 0;
            color: var(--text-dark);
        }

        /* --- SIDEBAR DESKTOP --- */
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
            z-index: 1020;
            border-right: 1px solid rgba(0, 0, 0, 0.06);
            transition: all 0.3s ease;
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
            padding: 11px 16px;
            border-radius: 14px;
            color: #444;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .nav-item-link:hover {
            background-color: #ebd5d8;
            color: #000;
            transform: translateX(3px);
        }

        .nav-item-link.active {
            background-color: var(--primary-terracotta);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 2px 6px rgba(163, 78, 84, 0.25);
        }

        .nav-item-link i {
            font-size: 18px;
            color: var(--primary-terracotta);
        }

        .nav-item-link.active i {
            color: #ffffff;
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
            padding-top: 15px;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
        }

        .nav-logout .nav-item-link {
            color: #c9302c;
        }

        .nav-logout .nav-item-link i {
            color: #c9302c;
        }

        .nav-logout .nav-item-link:hover {
            background-color: #ffdede;
            color: #a71d1d;
        }

        /* --- WRAPPER KONTEN UTAMA --- */
        .main-wrapper {
            margin-left: 240px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin 0.3s ease;
        }

        /* --- TOP NAVBAR --- */
        .top-navbar {
            background-color: #ffffff;
            padding: 12px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            position: sticky;
            top: 0;
            z-index: 1010;
        }

        .brand-badge {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-badge .page-title-text {
            font-weight: 700;
            color: var(--primary-terracotta);
            font-size: 17px;
            margin: 0;
        }

        .breadcrumb-sub {
            font-size: 12px;
            color: var(--text-muted);
            margin: 0;
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-circle-action {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background-color: var(--primary-light);
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-terracotta);
            position: relative;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-circle-action:hover {
            background-color: var(--accent-pink);
            color: var(--primary-hover);
        }

        .badge-counter {
            position: absolute;
            top: -2px;
            right: -2px;
            background-color: #C0392B;
            color: white;
            font-size: 10px;
            font-weight: 700;
            border-radius: 10px;
            padding: 2px 6px;
            border: 2px solid #fff;
        }

        .user-pill {
            background-color: #FDF9F9;
            border: 1px solid var(--accent-pink);
            border-radius: 25px;
            padding: 4px 14px 4px 6px;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
        }

        .user-pill-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            object-fit: cover;
            border: 1px solid var(--primary-terracotta);
        }

        /* --- CONTENT BODY --- */
        .content-body {
            padding: 24px 32px 40px 32px;
            flex-grow: 1;
        }

        /* --- HERO CARD PROFIL --- */
        .profile-hero-card {
            background: linear-gradient(135deg, #A34E54 0%, #86363B 100%);
            border-radius: 20px;
            color: #ffffff;
            padding: 28px;
            box-shadow: 0 8px 24px rgba(163, 78, 84, 0.25);
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
        }

        .profile-hero-card::before {
            content: "";
            position: absolute;
            top: -40px;
            right: -40px;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.15) 0%, rgba(255, 255, 255, 0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .profile-hero-card::after {
            content: "";
            position: absolute;
            bottom: -50px;
            left: 20%;
            width: 180px;
            height: 180px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.08) 0%, rgba(255, 255, 255, 0) 70%);
            border-radius: 50%;
            pointer-events: none;
        }

        .profile-avatar-container {
            position: relative;
            display: inline-block;
        }

        .profile-main-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid rgba(255, 255, 255, 0.85);
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.2);
            background-color: #fff;
        }

        .btn-change-avatar {
            position: absolute;
            bottom: 2px;
            right: 2px;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background-color: #ffffff;
            color: var(--primary-terracotta);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 6px rgba(0,0,0,0.25);
            cursor: pointer;
            border: none;
            transition: 0.2s;
        }

        .btn-change-avatar:hover {
            background-color: var(--primary-light);
            transform: scale(1.08);
        }

        .profile-hero-name {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 4px;
            letter-spacing: -0.3px;
        }

        .profile-badge-role {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(4px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #ffffff;
            font-size: 11px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .profile-joined-text {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.85);
        }

        /* --- STATS COUNTERS --- */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }

        .stat-item {
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(5px);
            border-radius: 14px;
            padding: 10px 12px;
            text-align: center;
            transition: 0.2s;
            text-decoration: none;
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.15);
        }

        .stat-item:hover {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
            transform: translateY(-2px);
        }

        .stat-value {
            font-size: 18px;
            font-weight: 700;
            line-height: 1.2;
        }

        .stat-label {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.85);
            margin-top: 2px;
        }

        /* --- CARD KONTEN UTAMA --- */
        .content-card {
            background-color: #ffffff;
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
            margin-bottom: 24px;
        }

        /* --- CUSTOM NAV TABS --- */
        .custom-profile-tabs {
            border-bottom: 2px solid #F0DADC;
            gap: 8px;
            margin-bottom: 22px;
            display: flex;
            flex-wrap: wrap;
        }

        .custom-tab-btn {
            background: transparent;
            border: none;
            color: #666;
            font-weight: 600;
            font-size: 14px;
            padding: 10px 18px;
            border-radius: 10px 10px 0 0;
            display: flex;
            align-items: center;
            gap: 8px;
            position: relative;
            transition: 0.2s;
            cursor: pointer;
        }

        .custom-tab-btn:hover {
            color: var(--primary-terracotta);
            background-color: #FFF5F6;
        }

        .custom-tab-btn.active {
            color: var(--primary-terracotta);
            background-color: #ffffff;
        }

        .custom-tab-btn.active::after {
            content: "";
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 3px;
            background-color: var(--primary-terracotta);
            border-radius: 3px 3px 0 0;
        }

        /* --- FORM STYLING --- */
        .form-label-custom {
            font-size: 13px;
            font-weight: 600;
            color: #444;
            margin-bottom: 6px;
        }

        .input-group-custom {
            background-color: #FDF9F9;
            border: 1px solid #E4C2C6;
            border-radius: 12px;
            overflow: hidden;
            display: flex;
            align-items: center;
            transition: 0.2s;
        }

        .input-group-custom:focus-within {
            border-color: var(--primary-terracotta);
            box-shadow: 0 0 0 3px rgba(163, 78, 84, 0.15);
            background-color: #ffffff;
        }

        .input-group-custom .input-group-text {
            background: transparent;
            border: none;
            color: var(--primary-terracotta);
            padding-left: 14px;
            padding-right: 8px;
        }

        .form-control-custom {
            border: none;
            background: transparent;
            padding: 10px 14px 10px 6px;
            font-size: 14px;
            width: 100%;
            outline: none;
            color: #222;
        }

        .form-control-custom:focus {
            outline: none;
            box-shadow: none;
        }

        .input-addon-btn {
            background: transparent;
            border: none;
            color: #888;
            padding: 0 14px;
            cursor: pointer;
            transition: 0.2s;
        }

        .input-addon-btn:hover {
            color: var(--primary-terracotta);
        }

        /* --- BUTTONS --- */
        .btn-primary-terracotta {
            background-color: var(--primary-terracotta);
            color: #ffffff;
            font-weight: 600;
            border-radius: 12px;
            padding: 10px 22px;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 14px;
            transition: 0.2s;
            box-shadow: 0 3px 10px rgba(163, 78, 84, 0.2);
        }

        .btn-primary-terracotta:hover {
            background-color: var(--primary-hover);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(163, 78, 84, 0.3);
            transform: translateY(-1px);
        }

        .btn-secondary-light {
            background-color: #F3D9DC;
            color: var(--primary-terracotta);
            font-weight: 600;
            border-radius: 12px;
            padding: 10px 20px;
            border: 1px solid var(--accent-pink);
            font-size: 14px;
            transition: 0.2s;
        }

        .btn-secondary-light:hover {
            background-color: var(--accent-pink);
            color: var(--primary-hover);
        }

        /* --- ADDRESS CARDS --- */
        .address-box {
            border: 1.5px solid #F0DADC;
            border-radius: 14px;
            padding: 16px 18px;
            margin-bottom: 14px;
            background-color: #ffffff;
            transition: 0.2s;
            position: relative;
        }

        .address-box.is-default {
            border-color: var(--primary-terracotta);
            background-color: #FFF9F9;
        }

        .badge-address-type {
            font-size: 11px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 8px;
            text-transform: uppercase;
        }

        .badge-type-main {
            background-color: #E2F0D9;
            color: #2E7D32;
        }

        .badge-type-other {
            background-color: #EAEAEA;
            color: #555555;
        }

        .address-receiver {
            font-weight: 700;
            color: #222;
            font-size: 15px;
        }

        .address-phone {
            font-size: 13px;
            color: #666;
            margin-left: 8px;
        }

        .address-text {
            font-size: 13px;
            color: #444;
            line-height: 1.5;
            margin: 6px 0;
        }

        .address-note {
            font-size: 12px;
            color: #888;
            background-color: #f7ebeb;
            padding: 4px 10px;
            border-radius: 6px;
            display: inline-block;
        }

        /* --- COUPON / VOUCHER CARD --- */
        .coupon-card {
            border: 2px dashed #D99B9F;
            background: linear-gradient(135deg, #FFF7F8 0%, #FFFFFF 100%);
            border-radius: 14px;
            padding: 16px;
            position: relative;
            transition: 0.2s;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .coupon-card:hover {
            border-color: var(--primary-terracotta);
            box-shadow: 0 4px 12px rgba(163, 78, 84, 0.12);
            transform: translateY(-2px);
        }

        .coupon-code-pill {
            background-color: #F3D9DC;
            color: var(--primary-terracotta);
            font-weight: 700;
            font-family: monospace;
            font-size: 14px;
            padding: 4px 12px;
            border-radius: 6px;
            display: inline-block;
            border: 1px solid var(--accent-pink);
        }

        .coupon-title {
            font-weight: 700;
            font-size: 15px;
            color: #222;
            margin-top: 8px;
            margin-bottom: 4px;
        }

        .coupon-desc {
            font-size: 12px;
            color: #666;
            margin-bottom: 12px;
        }

        .coupon-exp {
            font-size: 11px;
            color: #999;
        }

        /* --- WIDGET KANAN / ASIDE --- */
        .widget-card {
            background-color: #ffffff;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.04);
            margin-bottom: 20px;
        }

        .widget-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--primary-terracotta);
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .recent-order-pill {
            border: 1px solid #F0DADC;
            border-radius: 12px;
            padding: 12px;
            background-color: #FFF9F9;
        }

        .btn-whatsapp-cs {
            background-color: #25D366;
            color: #ffffff;
            font-weight: 600;
            border-radius: 12px;
            padding: 11px 16px;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 13px;
            transition: 0.2s;
        }

        .btn-whatsapp-cs:hover {
            background-color: #1EBE5D;
            color: #ffffff;
            box-shadow: 0 3px 10px rgba(37, 211, 102, 0.3);
        }

        .btn-danger-soft {
            background-color: #FFF0F0;
            color: #D32F2F;
            border: 1px solid #FFCDD2;
            font-weight: 600;
            border-radius: 12px;
            padding: 11px 16px;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
            transition: 0.2s;
            font-size: 14px;
            cursor: pointer;
        }

        .btn-danger-soft:hover {
            background-color: #FFCDD2;
            color: #B71C1C;
        }

        /* --- FLOATING TOAST ALERT --- */
        .toast-container-custom {
            position: fixed;
            top: 24px;
            right: 24px;
            z-index: 1080;
        }

        .custom-toast {
            background-color: #ffffff;
            border-left: 5px solid var(--primary-terracotta);
            border-radius: 12px;
            padding: 14px 20px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 280px;
            animation: slideInRight 0.3s ease;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        /* --- MOBILE BOTTOM NAVBAR --- */
        .mobile-bottom-nav {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background-color: #ffffff;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.08);
            z-index: 1020;
            padding: 8px 10px;
            justify-content: space-around;
        }

        .mobile-nav-link {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            text-decoration: none;
            color: #777;
            font-size: 11px;
            font-weight: 500;
            transition: 0.2s;
            position: relative;
        }

        .mobile-nav-link i {
            font-size: 19px;
        }

        .mobile-nav-link.active {
            color: var(--primary-terracotta);
            font-weight: 700;
        }

        /* --- RESPONSIVE MEDIA QUERIES --- */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.mobile-open {
                transform: translateX(0);
            }

            .main-wrapper {
                margin-left: 0;
                padding-bottom: 75px;
            }

            .content-body {
                padding: 16px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .mobile-bottom-nav {
                display: flex;
            }

            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.4);
                z-index: 1015;
            }

            .sidebar-overlay.active {
                display: block;
            }
        }
    </style>
</head>
<body>

    <!-- OVERLAY UNTUK SIDEBAR MOBILE -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

    <!-- SIDEBAR KIRI -->
    <aside class="sidebar" id="appSidebar">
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
            <a href="{{ route('keranjang') }}" class="nav-item-link">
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
            <a href="{{ route('profil') }}" class="nav-item-link active">
                <i class="bi bi-person-fill"></i>
                <span>Profil Akun</span>
            </a>
        </nav>

        <div class="nav-logout">
            <button type="button" class="btn btn-outline-danger w-100 btn-sm rounded-pill py-2" data-bs-toggle="modal" data-bs-target="#logoutModal">
                <i class="bi bi-box-arrow-right me-1"></i> Keluar
            </button>
        </div>
    </aside>

    <!-- WRAPPER KONTEN KANAN -->
    <div class="main-wrapper">
        <!-- TOP NAVBAR -->
        <header class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm p-0 d-lg-none border-0 text-dark" onclick="toggleSidebar()" aria-label="Toggle Menu">
                    <i class="bi bi-list fs-3"></i>
                </button>
                <div class="brand-badge">
                    <div>
                        <h1 class="page-title-text">Profil Akun</h1>
                        <p class="breadcrumb-sub">Kelola informasi akun, alamat &amp; keamanan Anda</p>
                    </div>
                </div>
            </div>

            <!-- ACTION ATAS -->
            <div class="nav-actions">
                <!-- Tombol Shortcut Keranjang -->
                <a href="{{ route('keranjang') }}" class="btn-circle-action" title="Keranjang Belanja">
                    <i class="bi bi-bag"></i>
                    @if(isset($cartCount) && $cartCount > 0)
                        <span class="badge-counter">{{ $cartCount }}</span>
                    @endif
                </a>

                <!-- Pill Profil Pengguna -->
                <div class="user-pill">
                    <i class="bi bi-person-circle fs-5" style="color: var(--primary-terracotta);"></i>
                    <span class="fw-semibold small d-none d-sm-inline" id="topNavName">{{ Auth::check() ? Auth::user()->name : 'Pelanggan SYE_LAD' }}</span>
                </div>
            </div>
        </header>

        <!-- CONTENT BODY -->
        <main class="content-body">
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
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show py-2 px-3 small rounded-3 mb-3">
                    <i class="bi bi-exclamation-triangle me-1"></i> {{ $errors->first() }}
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- HERO CARD PROFIL -->
            <div class="profile-hero-card">
                <div class="row align-items-center">
                    <div class="col-md-auto text-center text-md-start mb-3 mb-md-0">
                        <div class="profile-avatar-container">
                            <img id="mainAvatarPreview" src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=300&q=80" alt="Foto Profil" class="profile-main-avatar">
                            <label for="avatarInput" class="btn-change-avatar" title="Ganti Foto Profil">
                                <i class="bi bi-camera-fill"></i>
                            </label>
                            <input type="file" id="avatarInput" accept="image/*" style="display: none;" onchange="previewAvatar(event)">
                        </div>
                    </div>
                    <div class="col text-center text-md-start">
                        <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-start gap-2 mb-1">
                            <h2 class="profile-hero-name m-0" id="heroNameText">{{ Auth::user()->name ?? 'Pelanggan SYE_LAD' }}</h2>
                            <span class="profile-badge-role">
                                <i class="bi bi-patch-check-fill text-warning"></i> Pelanggan SYE_LAD
                            </span>
                        </div>
                        <p class="mb-2 text-white-50 small" id="heroEmailText">{{ Auth::user()->email ?? '-' }}</p>
                        <div class="profile-joined-text">
                            <i class="bi bi-calendar3 me-1"></i> Bergabung sejak {{ optional(Auth::user()->created_at)->format('M Y') ?? '2026' }} &bull; <i class="bi bi-geo-alt-fill me-1"></i> {{ Auth::user()->alamat ?? 'Alamat belum diatur' }}
                        </div>
                    </div>
                </div>

                <!-- STATISTIK CEPAT -->
                <div class="stats-grid">
                    <a href="{{ route('pesanan') }}" class="stat-item">
                        <div class="stat-value">{{ $totalPesanan ?? 0 }}</div>
                        <div class="stat-label"><i class="bi bi-bag-check me-1"></i> Total Pesanan</div>
                    </a>
                    <a href="{{ route('pesanan') }}" class="stat-item">
                        <div class="stat-value text-warning">{{ $pesananDiproses ?? 0 }}</div>
                        <div class="stat-label"><i class="bi bi-hourglass-split me-1"></i> Sedang Diproses</div>
                    </a>
                    <a href="javascript:void(0)" onclick="pindahTab('tab-voucher')" class="stat-item">
                        <div class="stat-value">2.450</div>
                        <div class="stat-label"><i class="bi bi-coin me-1"></i> Poin Reward</div>
                    </a>
                    <a href="javascript:void(0)" onclick="pindahTab('tab-voucher')" class="stat-item">
                        <div class="stat-value">3</div>
                        <div class="stat-label"><i class="bi bi-ticket-perforated me-1"></i> Voucher Saya</div>
                    </a>
                </div>
            </div>

            <!-- LAYOUT UTAMA (KIRI: TABS & FORM, KANAN: WIDGET) -->
            <div class="row g-4">
                
                <!-- KOLOM KIRI (TABS & KONTEN FORM) -->
                <div class="col-lg-8">
                    <div class="content-card">
                        
                        <!-- TAB NAVIGASI -->
                        <div class="custom-profile-tabs">
                            <button class="custom-tab-btn active" id="btn-tab-biodata" onclick="bukaTab('tab-biodata', this)">
                                <i class="bi bi-person-vcard"></i> Data Diri
                            </button>
                            <button class="custom-tab-btn" id="btn-tab-alamat" onclick="bukaTab('tab-alamat', this)">
                                <i class="bi bi-geo-alt"></i> Alamat Pengiriman
                            </button>
                            <button class="custom-tab-btn" id="btn-tab-keamanan" onclick="bukaTab('tab-keamanan', this)">
                                <i class="bi bi-shield-lock"></i> Keamanan Akun
                            </button>
                            <button class="custom-tab-btn" id="btn-tab-voucher" onclick="bukaTab('tab-voucher', this)">
                                <i class="bi bi-ticket-perforated"></i> Voucher & Kupon
                            </button>
                        </div>

                        <!-- TAB 1: DATA DIRI & KONTAK -->
                        <div class="tab-pane-content" id="tab-biodata">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h5 class="fw-bold mb-1" style="color: var(--primary-terracotta);">Informasi Pribadi</h5>
                                    <p class="text-muted small mb-0">Perbarui data kontak dan identitas akun Anda di SYE_LAD</p>
                                </div>
                                <span class="badge bg-light text-muted border px-2 py-1 small">
                                    <i class="bi bi-shield-check text-success"></i> Data Terenkripsi
                                </span>
                            </div>

                            <form id="formBiodata" action="{{ route('profil.update') }}" method="POST">
                                @csrf
                                <div class="row g-3">
                                    <!-- Nama Lengkap -->
                                    <div class="col-md-6">
                                        <label class="form-label-custom">Nama Lengkap</label>
                                        <div class="input-group-custom">
                                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                                            <input type="text" id="inputNama" name="name" class="form-control-custom" value="{{ Auth::user()->name ?? 'Siti Rahma' }}" required>
                                        </div>
                                    </div>

                                    <!-- Email -->
                                    <div class="col-md-6">
                                        <label class="form-label-custom">Alamat Email</label>
                                        <div class="input-group-custom">
                                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                            <input type="email" id="inputEmail" name="email" class="form-control-custom" value="{{ Auth::user()->email ?? '' }}" required>
                                        </div>
                                    </div>

                                    <!-- Nomor WhatsApp -->
                                    <div class="col-md-6">
                                        <label class="form-label-custom">Nomor WhatsApp / HP</label>
                                        <div class="input-group-custom">
                                            <span class="input-group-text"><i class="bi bi-whatsapp"></i></span>
                                            <input type="tel" id="inputTelepon" name="no_telp" class="form-control-custom" value="{{ Auth::user()->no_telp ?? '' }}" placeholder="08xxxxxxxxxx" required>
                                        </div>
                                        <small class="text-muted" style="font-size: 11px;">Digunakan untuk konfirmasi pesanan kurir</small>
                                    </div>

                                    <!-- Tanggal Lahir -->
                                    <div class="col-md-6">
                                        <label class="form-label-custom">Tanggal Lahir</label>
                                        <div class="input-group-custom">
                                            <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                                            <input type="date" class="form-control-custom" value="1998-07-15">
                                        </div>
                                        <small class="text-muted" style="font-size: 11px;">Dapatkan kejutan promo spesial di hari ulang tahunmu!</small>
                                    </div>

                                    <!-- Jenis Kelamin -->
                                    <div class="col-md-6">
                                        <label class="form-label-custom d-block">Jenis Kelamin</label>
                                        <div class="d-flex gap-3 pt-1">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="gender" id="genderP" checked>
                                                <label class="form-check-label small" for="genderP">Perempuan</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="gender" id="genderL">
                                                <label class="form-check-label small" for="genderL">Laki-laki</label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Alamat Lengkap -->
                                    <div class="col-12">
                                        <label class="form-label-custom">Alamat Pengiriman Utama</label>
                                        <div class="input-group-custom">
                                            <span class="input-group-text align-self-start pt-2"><i class="bi bi-geo-alt"></i></span>
                                            <textarea name="alamat" class="form-control-custom" rows="2" placeholder="Masukkan alamat lengkap pengiriman Anda">{{ Auth::user()->alamat ?? '' }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                                    <button type="reset" class="btn btn-secondary-light">
                                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                                    </button>
                                    <button type="submit" class="btn btn-primary-terracotta">
                                        <i class="bi bi-check2-circle"></i> Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- TAB 2: ALAMAT PENGIRIMAN -->
                        <div class="tab-pane-content" id="tab-alamat" style="display: none;">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h5 class="fw-bold mb-1" style="color: var(--primary-terracotta);">Buku Alamat Pengiriman</h5>
                                    <p class="text-muted small mb-0">Kelola alamat rumah atau kantormu agar pengiriman salad lebih cepat</p>
                                </div>
                                <button type="button" class="btn btn-primary-terracotta btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahAlamat">
                                    <i class="bi bi-plus-lg"></i> Tambah Alamat
                                </button>
                            </div>

                            <!-- DAFTAR ALAMAT TERSIMPAN -->
                            <div id="addressListContainer">
                                <!-- Alamat 1 (Utama) -->
                                <div class="address-box is-default" id="address-card-1">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge-address-type badge-type-main">
                                                <i class="bi bi-house-door-fill me-1"></i> Rumah (Utama)
                                            </span>
                                            <span class="badge bg-success-subtle text-success small px-2 py-0">Default Pengiriman</span>
                                        </div>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light border-0 py-0 px-2" data-bs-toggle="dropdown">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 small">
                                                <li><a class="dropdown-item" href="javascript:void(0)" onclick="editAlamat('Rumah', 'Siti Rahma', '081234567890', 'Jl. Mawar No. 14, RT 02/RW 04, Nagri Kaler, Purwakarta', 'Pagar hitam depan warung Bu Siti')"><i class="bi bi-pencil me-2 text-warning"></i> Edit Alamat</a></li>
                                                <li><a class="dropdown-item text-muted disabled" href="javascript:void(0)"><i class="bi bi-check-circle me-2 text-success"></i> Sudah Alamat Utama</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="address-receiver">Siti Rahma</span>
                                        <span class="address-phone"><i class="bi bi-telephone me-1"></i>0812-3456-7890</span>
                                    </div>
                                    <p class="address-text">
                                        Jl. Mawar No. 14, RT 02 / RW 04, Kelurahan Nagri Kaler, Kecamatan Purwakarta, Kabupaten Purwakarta, Jawa Barat 41115
                                    </p>
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-2">
                                        <span class="address-note">
                                            <i class="bi bi-signpost-2 me-1"></i> <strong>Patokan:</strong> Pagar hitam depan warung Bu Siti
                                        </span>
                                        <div class="d-flex gap-2">
                                            <button class="btn btn-sm btn-outline-secondary py-1 px-3 rounded-pill" onclick="editAlamat('Rumah', 'Siti Rahma', '081234567890', 'Jl. Mawar No. 14, RT 02/RW 04, Nagri Kaler, Purwakarta', 'Pagar hitam depan warung Bu Siti')">
                                                <i class="bi bi-pencil me-1"></i> Ubah
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Alamat 2 (Kantor) -->
                                <div class="address-box" id="address-card-2">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge-address-type badge-type-other">
                                                <i class="bi bi-building me-1"></i> Kantor
                                            </span>
                                        </div>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light border-0 py-0 px-2" data-bs-toggle="dropdown">
                                                <i class="bi bi-three-dots-vertical"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 small">
                                                <li><a class="dropdown-item" href="javascript:void(0)" onclick="jadikanAlamatUtama('address-card-2')"><i class="bi bi-check2-circle me-2 text-primary"></i> Jadikan Utama</a></li>
                                                <li><a class="dropdown-item" href="javascript:void(0)" onclick="editAlamat('Kantor', 'Siti Rahma (Divisi Keuangan)', '081234567890', 'Gedung Graha Asri Lt. 3, Jl. Veteran No. 45, Purwakarta', 'Titip di meja resepsionis depan')"><i class="bi bi-pencil me-2 text-warning"></i> Edit Alamat</a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item text-danger" href="javascript:void(0)" onclick="hapusAlamat('address-card-2')"><i class="bi bi-trash3 me-2"></i> Hapus Alamat</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="address-receiver">Siti Rahma (Divisi Keuangan)</span>
                                        <span class="address-phone"><i class="bi bi-telephone me-1"></i>0812-3456-7890</span>
                                    </div>
                                    <p class="address-text">
                                        Gedung Graha Asri Lantai 3, Jl. Veteran No. 45, Nagri Kaler, Purwakarta, Jawa Barat 41115
                                    </p>
                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-2">
                                        <span class="address-note">
                                            <i class="bi bi-signpost-2 me-1"></i> <strong>Patokan:</strong> Titip di meja resepsionis lobby depan jika jam istirahat
                                        </span>
                                        <div class="d-flex gap-2">
                                            <button class="btn btn-sm btn-outline-primary py-1 px-3 rounded-pill" onclick="jadikanAlamatUtama('address-card-2')">
                                                Jadikan Utama
                                            </button>
                                            <button class="btn btn-sm btn-outline-secondary py-1 px-2 rounded-pill" onclick="editAlamat('Kantor', 'Siti Rahma (Divisi Keuangan)', '081234567890', 'Gedung Graha Asri Lt. 3, Jl. Veteran No. 45, Purwakarta', 'Titip di meja resepsionis depan')">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- TAB 3: KEAMANAN & PASSWORD -->
                        <div class="tab-pane-content" id="tab-keamanan" style="display: none;">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h5 class="fw-bold mb-1" style="color: var(--primary-terracotta);">Keamanan & Kata Sandi</h5>
                                    <p class="text-muted small mb-0">Pastikan gunakan kata sandi yang kuat dan unik demi keamanan akun Anda</p>
                                </div>
                                <span class="badge bg-info-subtle text-info border px-2 py-1 small">
                                    <i class="bi bi-key-fill"></i> Proteksi Akun
                                </span>
                            </div>

                            <form onsubmit="simpanPassword(event)">
                                <div class="row g-3">
                                    <!-- Password Lama -->
                                    <div class="col-12">
                                        <label class="form-label-custom">Kata Sandi Sekarang</label>
                                        <div class="input-group-custom">
                                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                            <input type="password" id="currentPass" class="form-control-custom" placeholder="Masukkan kata sandi saat ini" required>
                                            <button type="button" class="input-addon-btn" onclick="togglePassView('currentPass', this)">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Password Baru -->
                                    <div class="col-md-6">
                                        <label class="form-label-custom">Kata Sandi Baru</label>
                                        <div class="input-group-custom">
                                            <span class="input-group-text"><i class="bi bi-shield-check"></i></span>
                                            <input type="password" id="newPass" class="form-control-custom" placeholder="Minimal 8 karakter" onkeyup="checkPassStrength(this.value)" required>
                                            <button type="button" class="input-addon-btn" onclick="togglePassView('newPass', this)">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                        <div class="mt-2">
                                            <div class="progress" style="height: 5px;">
                                                <div id="strengthBar" class="progress-bar bg-danger" style="width: 20%;"></div>
                                            </div>
                                            <small id="strengthText" class="text-muted" style="font-size: 11px;">Kekuatan sandi: Sangat Lemah</small>
                                        </div>
                                    </div>

                                    <!-- Konfirmasi Password Baru -->
                                    <div class="col-md-6">
                                        <label class="form-label-custom">Konfirmasi Kata Sandi Baru</label>
                                        <div class="input-group-custom">
                                            <span class="input-group-text"><i class="bi bi-check2-square"></i></span>
                                            <input type="password" id="confirmPass" class="form-control-custom" placeholder="Ulangi kata sandi baru" required>
                                            <button type="button" class="input-addon-btn" onclick="togglePassView('confirmPass', this)">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Notifikasi / Keamanan Tambahan -->
                                    <div class="col-12 mt-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="switch2fa" checked>
                                            <label class="form-check-label small fw-semibold" for="switch2fa">
                                                Kirim kode verifikasi ke WhatsApp saat login dari browser baru
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                                    <button type="submit" class="btn btn-primary-terracotta">
                                        <i class="bi bi-shield-lock-fill"></i> Perbarui Kata Sandi
                                    </button>
                                </div>
                            </form>
                        </div>

                        <!-- TAB 4: VOUCHER & KUPON -->
                        <div class="tab-pane-content" id="tab-voucher" style="display: none;">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <h5 class="fw-bold mb-1" style="color: var(--primary-terracotta);">Voucher & Kupon Belanja</h5>
                                    <p class="text-muted small mb-0">Salin kode kupon diskon dan gunakan saat proses pemesanan salad</p>
                                </div>
                                <span class="badge bg-warning-subtle text-warning-emphasis border px-2 py-1 small">
                                    <i class="bi bi-stars"></i> 3 Kupon Tersedia
                                </span>
                            </div>

                            <div class="row g-3">
                                <!-- Voucher 1: Gratis Ongkir -->
                                <div class="col-md-6">
                                    <div class="coupon-card">
                                        <div>
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="coupon-code-pill">SYELADONGKIR</span>
                                                <span class="badge bg-success-subtle text-success small">Gratis Ongkir</span>
                                            </div>
                                            <h6 class="coupon-title">Gratis Ongkir Seluruh Purwakarta</h6>
                                            <p class="coupon-desc">Potongan ongkos kirim hingga Rp 10.000 dengan minimal belanja Rp 35.000.</p>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                                            <span class="coupon-exp"><i class="bi bi-clock me-1"></i> s/d 31 Des 2026</span>
                                            <button type="button" class="btn btn-sm btn-outline-danger py-1 px-3 rounded-pill" onclick="copyCoupon('SYELADONGKIR')">
                                                <i class="bi bi-copy me-1"></i> Salin Kode
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Voucher 2: Diskon 15% -->
                                <div class="col-md-6">
                                    <div class="coupon-card">
                                        <div>
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="coupon-code-pill">SEGAR15</span>
                                                <span class="badge bg-danger-subtle text-danger small">Diskon 15%</span>
                                            </div>
                                            <h6 class="coupon-title">Diskon Segar 15% All Menu Salad</h6>
                                            <p class="coupon-desc">Khusus pelanggan setia SYE_LAD tanpa syarat minimal pembelian menu salad buah.</p>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                                            <span class="coupon-exp"><i class="bi bi-clock me-1"></i> s/d 20 Nov 2026</span>
                                            <button type="button" class="btn btn-sm btn-outline-danger py-1 px-3 rounded-pill" onclick="copyCoupon('SEGAR15')">
                                                <i class="bi bi-copy me-1"></i> Salin Kode
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Voucher 3: Cashback Koin -->
                                <div class="col-md-6">
                                    <div class="coupon-card">
                                        <div>
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="coupon-code-pill">SYEBERKAH</span>
                                                <span class="badge bg-primary-subtle text-primary small">Cashback 20%</span>
                                            </div>
                                            <h6 class="coupon-title">Cashback Reward 20% Poin Kebaikan</h6>
                                            <p class="coupon-desc">Kumpulkan poin reward dan tukarkan dengan cemilan gurih atau diskon salad spesial.</p>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between pt-2 border-top">
                                            <span class="coupon-exp"><i class="bi bi-clock me-1"></i> s/d 15 Des 2026</span>
                                            <button type="button" class="btn btn-sm btn-outline-danger py-1 px-3 rounded-pill" onclick="copyCoupon('SYEBERKAH')">
                                                <i class="bi bi-copy me-1"></i> Salin Kode
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Info Tukar Poin -->
                                <div class="col-md-6">
                                    <div class="coupon-card border-0" style="background: linear-gradient(135deg, #F9ECEE 0%, #F5DEE1 100%);">
                                        <div>
                                            <div class="d-flex align-items-center gap-2 mb-2">
                                                <i class="bi bi-gift-fill text-danger fs-5"></i>
                                                <span class="fw-bold text-dark">Tukar Poin Reward</span>
                                            </div>
                                            <h6 class="coupon-title">Kamu punya 2.450 Poin!</h6>
                                            <p class="coupon-desc">Tukarkan 2.000 poin dengan 1 porsi Salad Buah Small GRATIS di pesananmu berikutnya.</p>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-end pt-2">
                                            <a href="{{ route('produk') }}" class="btn btn-sm btn-primary-terracotta rounded-pill">
                                                <i class="bi bi-bag-plus me-1"></i> Tukar Sekarang
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- KOLOM KANAN (WIDGET CEPAT & BANTUAN) -->
                <div class="col-lg-4">
                    
                    <!-- WIDGET 1: PESANAN TERAKHIR -->
                    <div class="widget-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="widget-title m-0">
                                <i class="bi bi-clock-history"></i> Pesanan Terakhir
                            </span>
                            <a href="{{ route('pesanan') }}" class="small fw-semibold text-decoration-none" style="color: var(--primary-terracotta);">Lihat Semua</a>
                        </div>
                        @if(!empty($pesananTerbaru))
                            <div class="recent-order-pill">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold small text-dark">#{{ $pesananTerbaru->id }}</span>
                                    <span class="badge bg-warning text-dark small" style="font-size: 10px;">{{ $pesananTerbaru->status_pesanan }}</span>
                                </div>
                                <div class="text-muted small mb-2">
                                    {{ $pesananTerbaru->detailPesanans->first()->menu->nama_menu ?? 'Menu SYE_LAD' }} &bull; Rp {{ number_format($pesananTerbaru->total_bayar, 0, ',', '.') }}
                                </div>
                                <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                                    <span class="small text-muted text-truncate" style="max-width: 150px;"><i class="bi bi-geo-alt me-1"></i> {{ $pesananTerbaru->alamat_kirim }}</span>
                                    <a href="{{ route('pesanan') }}" class="btn btn-sm btn-outline-danger py-0 px-2 rounded-pill small" style="font-size: 11px;">
                                        Lacak Pesanan
                                    </a>
                                </div>
                            </div>
                        @else
                            <div class="text-muted small py-2">Belum ada riwayat pesanan.</div>
                        @endif
                    </div>

                    <!-- WIDGET 2: BANTUAN & CS SYE_LAD -->
                    <div class="widget-card">
                        <div class="widget-title">
                            <i class="bi bi-headset"></i> Layanan Bantuan
                        </div>
                        <p class="small text-muted mb-3">
                            Ada kendala dengan pesanan buah atau ingin pesan untuk acara spesial/catering? Hubungi admin kami langsung.
                        </p>
                        <a href="https://wa.me/6281234567890?text=Halo%20Admin%20SYE_LAD,%20saya%20ingin%20bertanya%20seputar%20pesanan%20saya" target="_blank" class="btn-whatsapp-cs mb-2">
                            <i class="bi bi-whatsapp fs-5"></i> Chat Admin WhatsApp
                        </a>
                        <div class="text-center">
                            <small class="text-muted" style="font-size: 11px;">
                                <i class="bi bi-clock me-1"></i> Jam Operasional: 08.00 - 20.00 WIB
                            </small>
                        </div>
                    </div>

                    <!-- WIDGET 3: PREFERENSI NOTIFIKASI -->
                    <div class="widget-card">
                        <div class="widget-title">
                            <i class="bi bi-bell-gear"></i> Preferensi Akun
                        </div>
                        <div class="d-flex flex-column gap-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold small">Notifikasi WhatsApp</div>
                                    <div class="text-muted" style="font-size: 11px;">Update status pesanan kurir</div>
                                </div>
                                <div class="form-check form-switch m-0">
                                    <input class="form-check-input" type="checkbox" checked onchange="showToast('Pengaturan notifikasi diperbarui!', 'success')">
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold small">Kabar Diskon & Menu</div>
                                    <div class="text-muted" style="font-size: 11px;">Info buah segar & promo mingguan</div>
                                </div>
                                <div class="form-check form-switch m-0">
                                    <input class="form-check-input" type="checkbox" checked onchange="showToast('Pengaturan promo diperbarui!', 'success')">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TOMBOL LOGOUT -->
                    <div class="widget-card">
                        <button type="button" class="btn-danger-soft" data-bs-toggle="modal" data-bs-target="#logoutModal">
                            <i class="bi bi-box-arrow-left"></i> Keluar dari Akun (Logout)
                        </button>
                    </div>

                </div>
            </div>

        </main>
    </div>

    <!-- MOBILE BOTTOM NAVIGATION -->
    <nav class="mobile-bottom-nav">
        <a href="{{ route('beranda') }}" class="mobile-nav-link">
            <i class="bi bi-house-door"></i>
            <span>Beranda</span>
        </a>
        <a href="{{ route('produk') }}" class="mobile-nav-link">
            <i class="bi bi-grid"></i>
            <span>Produk</span>
        </a>
        <a href="{{ route('keranjang') }}" class="mobile-nav-link">
            <i class="bi bi-cart3"></i>
            <span>Keranjang</span>
        </a>
        <a href="{{ route('pesanan') }}" class="mobile-nav-link">
            <i class="bi bi-pencil-square"></i>
            <span>Pesanan</span>
        </a>
        <a href="{{ route('profil') }}" class="mobile-nav-link active">
            <i class="bi bi-person-fill"></i>
            <span>Profil</span>
        </a>
    </nav>

    <!-- MODAL TAMBAH ALAMAT BARU -->
    <div class="modal fade" id="modalTambahAlamat" tabindex="-1" aria-labelledby="modalTambahAlamatLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <div class="modal-header border-bottom-0 pb-0">
                    <h5 class="modal-title fw-bold" id="modalTambahAlamatLabel" style="color: var(--primary-terracotta);">
                        <i class="bi bi-geo-alt-fill me-2"></i> Tambah Alamat Baru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-3">
                    <form id="formTambahAlamat" onsubmit="tambahAlamatBaru(event)">
                        <div class="mb-3">
                            <label class="form-label-custom">Label Alamat</label>
                            <input type="text" id="labelAlamatInput" class="form-control" placeholder="Contoh: Rumah, Kantor, Kos, dll." required>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label-custom">Nama Penerima</label>
                                <input type="text" id="namaPenerimaInput" class="form-control" placeholder="Nama penerima" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label-custom">No. Telepon / WA</label>
                                <input type="tel" id="telpPenerimaInput" class="form-control" placeholder="08xxxxxxxxxx" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">Alamat Lengkap</label>
                            <textarea id="alamatLengkapInput" class="form-control" rows="3" placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label-custom">Patokan / Catatan Kurir</label>
                            <input type="text" id="patokanInput" class="form-control" placeholder="Contoh: Depan lapangan bulutangkis, cat pagar hijau">
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="jadikanUtamaCheck">
                            <label class="form-check-label small" for="jadikanUtamaCheck">
                                Jadikan sebagai alamat pengiriman utama
                            </label>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-secondary-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary-terracotta">Simpan Alamat</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @include('partials.logout-modal')

    <!-- TOAST ALERT CONTAINER -->
    <div class="toast-container-custom" id="toastContainer"></div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- CUSTOM JAVASCRIPT -->
    <script>
        // Toggle Sidebar Mobile
        function toggleSidebar() {
            const sidebar = document.getElementById('appSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('mobile-open');
            overlay.classList.toggle('active');
        }

        // Navigasi Tab Profil
        function bukaTab(tabId, el) {
            // Sembunyikan semua tab pane
            document.querySelectorAll('.tab-pane-content').forEach(pane => {
                pane.style.display = 'none';
            });
            // Hapus kelas aktif di tombol tab
            document.querySelectorAll('.custom-tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });

            // Tampilkan tab yang dipilih
            const targetPane = document.getElementById(tabId);
            if (targetPane) {
                targetPane.style.display = 'block';
            }
            if (el) {
                el.classList.add('active');
            }
        }

        function pindahTab(tabId) {
            const btn = document.getElementById('btn-' + tabId);
            bukaTab(tabId, btn);
            window.scrollTo({ top: 300, behavior: 'smooth' });
        }

        // Live Preview Upload Foto Avatar
        function previewAvatar(event) {
            const input = event.target;
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('mainAvatarPreview').src = e.target.result;
                    document.getElementById('topNavAvatar').src = e.target.result;
                    showToast('Foto profil berhasil diunggah!', 'success');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Simpan Data Diri
        function simpanBiodata(e) {
            e.preventDefault();
            const namaBaru = document.getElementById('inputNama').value;
            const emailBaru = document.getElementById('inputEmail').value;

            document.getElementById('heroNameText').innerText = namaBaru;
            document.getElementById('heroEmailText').innerText = emailBaru;
            document.getElementById('topNavName').innerText = namaBaru;

            showToast('Perubahan profil berhasil disimpan!', 'success');
        }

        // Toggle Password Visibility
        function togglePassView(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        }

        // Cek Kekuatan Password
        function checkPassStrength(val) {
            const bar = document.getElementById('strengthBar');
            const text = document.getElementById('strengthText');
            if (val.length === 0) {
                bar.style.width = '0%';
                text.innerText = 'Kekuatan sandi: -';
                return;
            }
            if (val.length < 6) {
                bar.style.width = '25%';
                bar.className = 'progress-bar bg-danger';
                text.innerText = 'Kekuatan sandi: Sangat Lemah';
            } else if (val.length < 9) {
                bar.style.width = '60%';
                bar.className = 'progress-bar bg-warning';
                text.innerText = 'Kekuatan sandi: Sedang';
            } else {
                bar.style.width = '100%';
                bar.className = 'progress-bar bg-success';
                text.innerText = 'Kekuatan sandi: Kuat & Aman';
            }
        }

        // Simpan Password Baru
        function simpanPassword(e) {
            e.preventDefault();
            const newPass = document.getElementById('newPass').value;
            const confirmPass = document.getElementById('confirmPass').value;

            if (newPass !== confirmPass) {
                showToast('Konfirmasi kata sandi baru tidak cocok!', 'danger');
                return;
            }

            showToast('Kata sandi berhasil diperbarui dengan aman!', 'success');
            document.getElementById('currentPass').value = '';
            document.getElementById('newPass').value = '';
            document.getElementById('confirmPass').value = '';
            document.getElementById('strengthBar').style.width = '0%';
            document.getElementById('strengthText').innerText = 'Kekuatan sandi: -';
        }

        // Salin Kode Voucher
        function copyCoupon(code) {
            navigator.clipboard.writeText(code).then(() => {
                showToast('Kode voucher ' + code + ' disalin ke clipboard!', 'success');
            }).catch(() => {
                showToast('Kode voucher: ' + code, 'info');
            });
        }

        // Tambah Alamat Baru
        function tambahAlamatBaru(e) {
            e.preventDefault();
            const label = document.getElementById('labelAlamatInput').value;
            const nama = document.getElementById('namaPenerimaInput').value;
            const telp = document.getElementById('telpPenerimaInput').value;
            const alamat = document.getElementById('alamatLengkapInput').value;
            const patokan = document.getElementById('patokanInput').value;
            const isUtama = document.getElementById('jadikanUtamaCheck').checked;

            const cardId = 'address-card-' + Date.now();
            const newAddressHtml = `
                <div class="address-box ${isUtama ? 'is-default' : ''}" id="${cardId}">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge-address-type ${isUtama ? 'badge-type-main' : 'badge-type-other'}">
                                <i class="bi bi-geo-alt-fill me-1"></i> ${label} ${isUtama ? '(Utama)' : ''}
                            </span>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-light border-0 py-0 px-2" data-bs-toggle="dropdown">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 small">
                                <li><a class="dropdown-item" href="javascript:void(0)" onclick="jadikanAlamatUtama('${cardId}')"><i class="bi bi-check2-circle me-2 text-primary"></i> Jadikan Utama</a></li>
                                <li><a class="dropdown-item text-danger" href="javascript:void(0)" onclick="hapusAlamat('${cardId}')"><i class="bi bi-trash3 me-2"></i> Hapus Alamat</a></li>
                            </ul>
                        </div>
                    </div>
                    <div>
                        <span class="address-receiver">${nama}</span>
                        <span class="address-phone"><i class="bi bi-telephone me-1"></i>${telp}</span>
                    </div>
                    <p class="address-text">${alamat}</p>
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-2">
                        <span class="address-note">
                            <i class="bi bi-signpost-2 me-1"></i> <strong>Patokan:</strong> ${patokan || 'Tidak ada catatan'}
                        </span>
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-outline-primary py-1 px-3 rounded-pill" onclick="jadikanAlamatUtama('${cardId}')">
                                Jadikan Utama
                            </button>
                            <button class="btn btn-sm btn-outline-danger py-1 px-2 rounded-pill" onclick="hapusAlamat('${cardId}')">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </div>
                    </div>
                </div>
            `;

            if (isUtama) {
                document.querySelectorAll('.address-box').forEach(box => {
                    box.classList.remove('is-default');
                });
            }

            document.getElementById('addressListContainer').insertAdjacentHTML('beforeend', newAddressHtml);

            // Tutup Modal
            const modalEl = document.getElementById('modalTambahAlamat');
            const modal = bootstrap.Modal.getInstance(modalEl);
            if (modal) modal.hide();

            document.getElementById('formTambahAlamat').reset();
            showToast('Alamat baru berhasil ditambahkan!', 'success');
        }

        // Set Alamat Utama
        function jadikanAlamatUtama(id) {
            document.querySelectorAll('.address-box').forEach(box => {
                box.classList.remove('is-default');
            });
            const target = document.getElementById(id);
            if (target) {
                target.classList.add('is-default');
                showToast('Alamat berhasil dijadikan tujuan utama!', 'success');
            }
        }

        // Hapus Alamat
        function hapusAlamat(id) {
            if (confirm('Yakin ingin menghapus alamat ini?')) {
                const el = document.getElementById(id);
                if (el) {
                    el.remove();
                    showToast('Alamat berhasil dihapus.', 'info');
                }
            }
        }

        // Edit Alamat Helper
        function editAlamat(label, nama, telp, alamat, patokan) {
            document.getElementById('labelAlamatInput').value = label;
            document.getElementById('namaPenerimaInput').value = nama;
            document.getElementById('telpPenerimaInput').value = telp;
            document.getElementById('alamatLengkapInput').value = alamat;
            document.getElementById('patokanInput').value = patokan;

            const modal = new bootstrap.Modal(document.getElementById('modalTambahAlamat'));
            modal.show();
        }

        // Toast Notification System
        function showToast(message, type = 'success') {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            toast.className = 'custom-toast';

            let icon = 'bi-check-circle-fill text-success';
            if (type === 'danger') icon = 'bi-exclamation-triangle-fill text-danger';
            if (type === 'info') icon = 'bi-info-circle-fill text-primary';

            toast.innerHTML = `
                <i class="bi ${icon} fs-4"></i>
                <div class="flex-grow-1">
                    <div class="fw-semibold small">${message}</div>
                </div>
                <button type="button" class="btn-close btn-sm" onclick="this.parentElement.remove()"></button>
            `;

            container.appendChild(toast);

            setTimeout(() => {
                toast.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                toast.style.opacity = '0';
                toast.style.transform = 'translateX(100%)';
                setTimeout(() => toast.remove(), 500);
            }, 3500);
        }
    </script>
</body>
</html>
