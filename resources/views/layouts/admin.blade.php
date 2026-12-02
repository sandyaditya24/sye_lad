<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - SYE_LAD</title>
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
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            margin: 0;
            padding: 0;
            color: #222222;
        }

        .admin-sidebar {
            width: 245px;
            min-height: 100vh;
            background-color: var(--bg-sidebar);
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            padding: 22px 16px;
            display: flex;
            flex-direction: column;
            z-index: 100;
            border-right: 1px solid rgba(163, 78, 84, 0.14);
        }

        .admin-nav-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px;
            border-radius: 12px;
            color: #444444;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            margin-bottom: 6px;
            transition: 0.2s;
            background: transparent;
            border: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
        }

        .admin-nav-link:hover {
            background-color: #ebd5d8;
            color: #111111;
        }

        .admin-nav-link.active {
            background-color: var(--primary-terracotta);
            color: #ffffff;
            font-weight: 600;
        }

        .admin-main {
            margin-left: 245px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .admin-topbar {
            background-color: #ffffff;
            padding: 14px 26px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
            position: sticky;
            top: 0;
            z-index: 90;
        }

        .btn-terracotta {
            background-color: var(--primary-terracotta);
            color: #ffffff;
            border: none;
            border-radius: 999px;
            padding: 7px 16px;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-terracotta:hover {
            background-color: var(--primary-hover);
            color: #ffffff;
        }

        /* TOMBOL PROFIL ADMIN INTERAKTIF (BISA DIPENCET) */
        .admin-profile-box {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 6px 14px;
            border-radius: 999px;
            border: 1px solid #E6C2C6;
            background-color: #FFF8F8;
            color: #222222;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
            text-decoration: none;
            outline: none;
        }

        .admin-profile-box:hover,
        .admin-profile-box:focus {
            background-color: #F8EAEA;
            border-color: var(--primary-terracotta);
            color: var(--primary-terracotta);
            box-shadow: 0 4px 12px rgba(163, 78, 84, 0.16);
            transform: translateY(-1px);
        }

        .admin-profile-box.dropdown-toggle::after {
            margin-left: 4px;
            vertical-align: 0.15em;
            color: #888888;
        }

        .admin-content {
            padding: 22px 26px 32px;
            flex-grow: 1;
        }

        .admin-card {
            background-color: #ffffff;
            border-radius: 16px;
            padding: 22px 24px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(163, 78, 84, 0.12);
        }

        .badge-status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 600;
            white-space: nowrap;
        }
        .badge-menunggu { background-color: #FFF3CD; color: #856404; border: 1px solid #FFEEBA; }
        .badge-diproses { background-color: #CFE2FF; color: #084298; border: 1px solid #B6D4FE; }
        .badge-dikirim  { background-color: #CFF4FC; color: #055160; border: 1px solid #B6EFFB; }
        .badge-selesai  { background-color: #D1E7DD; color: #0F5132; border: 1px solid #BADBCC; }
        .badge-batal    { background-color: #F8D7DA; color: #842029; border: 1px solid #F5C2C7; }

        /* Cegah SVG panah paginasi (Tailwind/Laravel) membesar */
        .admin-content svg,
        .pagination svg,
        nav[role="navigation"] svg {
            width: 14px !important;
            height: 14px !important;
            max-width: 14px !important;
            max-height: 14px !important;
        }

        nav[role="navigation"] .flex.justify-between.flex-1 > a,
        nav[role="navigation"] .flex.justify-between.flex-1 > span {
            font-size: 12px !important;
            padding: 5px 10px !important;
            border-radius: 8px !important;
            background-color: #ffffff !important;
            border: 1px solid #DFB8BE !important;
            color: #333333 !important;
            text-decoration: none !important;
            display: inline-flex !important;
            align-items: center !important;
            gap: 4px !important;
        }

        nav[role="navigation"] .hidden.sm\:flex-1.sm\:flex.sm\:items-center.sm\:justify-between {
            display: flex !important;
            flex-direction: column !important;
            align-items: flex-end !important;
            gap: 8px !important;
            margin-top: 8px !important;
        }

        nav[role="navigation"] p {
            font-size: 12px !important;
            color: #555555 !important;
            margin: 0 !important;
        }

        nav[role="navigation"] span.relative.z-0.inline-flex.shadow-sm.rounded-md {
            display: inline-flex !important;
            align-items: center !important;
            gap: 4px !important;
            box-shadow: none !important;
        }

        nav[role="navigation"] span.relative.z-0.inline-flex.shadow-sm.rounded-md a,
        nav[role="navigation"] span.relative.z-0.inline-flex.shadow-sm.rounded-md span[aria-current="page"] > span,
        nav[role="navigation"] span.relative.z-0.inline-flex.shadow-sm.rounded-md span[aria-disabled="true"] > span {
            font-size: 12px !important;
            padding: 4px 9px !important;
            border-radius: 6px !important;
            background-color: #ffffff !important;
            border: 1px solid #DFB8BE !important;
            color: #333333 !important;
            text-decoration: none !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        nav[role="navigation"] span[aria-current="page"] > span {
            background-color: var(--primary-terracotta) !important;
            border-color: var(--primary-terracotta) !important;
            color: #ffffff !important;
            font-weight: 600 !important;
        }

        /* ========================================================= */
        /* ATURAN UMUM MODE CETAK (@media print)                    */
        /* Menjamin TIDAK ADA header web, sidebar, atau margin bocor */
        /* ========================================================= */
        @media print {
            @page {
                size: A4 portrait;
                margin: 10mm 12mm 10mm 12mm;
            }

            html, body {
                background: #ffffff !important;
                background-color: #ffffff !important;
                color: #000000 !important;
                margin: 0 !important;
                padding: 0 !important;
                font-family: Arial, Helvetica, sans-serif !important;
                min-height: auto !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            header, aside, nav,
            .admin-sidebar, .sidebar,
            .admin-topbar, .top-header,
            .admin-top-navbar, .admin-top-header,
            .no-print, .btn, .btn-terracotta,
            .dropdown, .modal, .alert {
                display: none !important;
                visibility: hidden !important;
                height: 0 !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .admin-main, .main-wrapper,
            .admin-content, .content-body {
                margin: 0 !important;
                margin-left: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
                background: transparent !important;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    <aside class="admin-sidebar">
        <div class="text-center mb-4">
            <img src="{{ asset('images/logo.png') }}"
                 onerror="this.src='https://placehold.co/64x64/A34E54/ffffff?text=SYE'"
                 alt="Logo SYE_LAD"
                 style="width: 58px; height: 58px; border-radius: 50%; object-fit: cover; border: 1.5px solid #DFB8BE; background: #fff;">
            <div class="fw-bold mt-2 small" style="color: var(--primary-terracotta);">SYE_LAD</div>
            <div class="text-muted text-uppercase" style="font-size: 10px; letter-spacing: 0.5px;">Administrator Portal</div>
        </div>

        <nav class="flex-grow-1">
            <a href="{{ route('admin.dashboard') }}" class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="d-flex align-items-center gap-2"><i class="bi bi-speedometer2"></i><span>Dashboard Admin</span></span>
            </a>
            <a href="{{ route('admin.produk') }}" class="admin-nav-link {{ request()->routeIs('admin.produk') || request()->routeIs('admin.menu.*') ? 'active' : '' }}">
                <span class="d-flex align-items-center gap-2"><i class="bi bi-box-seam"></i><span>Kelola Menu Produk</span></span>
            </a>
            <a href="{{ route('admin.pesanan') }}" class="admin-nav-link {{ request()->routeIs('admin.pesanan') ? 'active' : '' }}">
                <span class="d-flex align-items-center gap-2"><i class="bi bi-receipt-cutoff"></i><span>Pesanan Masuk</span></span>
            </a>
            <a href="{{ route('admin.laporan') }}" class="admin-nav-link {{ request()->routeIs('admin.laporan') ? 'active' : '' }}">
                <span class="d-flex align-items-center gap-2"><i class="bi bi-file-earmark-bar-graph"></i><span>Laporan Penjualan</span></span>
            </a>
            <a href="{{ route('admin.pratinjau') }}" class="admin-nav-link {{ request()->routeIs('admin.pratinjau') ? 'active' : '' }}">
                <span class="d-flex align-items-center gap-2"><i class="bi bi-eye"></i><span>Pratinjau Katalog</span></span>
            </a>
        </nav>

        <div class="pt-2 border-top" style="border-color: rgba(163, 78, 84, 0.14) !important;">
            <button type="button" class="admin-nav-link text-danger fw-semibold mb-0" data-bs-toggle="modal" data-bs-target="#logoutModal">
                <span class="d-flex align-items-center gap-2"><i class="bi bi-box-arrow-left"></i><span>Keluar (Logout)</span></span>
            </button>
        </div>
    </aside>

    <div class="admin-main">
        <header class="admin-topbar">
            <div>
                <h1 class="h5 fw-bold mb-0 text-dark">@yield('page-title', 'Panel Admin')</h1>
                <div class="text-muted small">@yield('page-subtitle', 'Manajemen operasional UMKM SYE_LAD')</div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                @yield('top-actions')
                <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-2 small">
                    <i class="bi bi-circle-fill me-1" style="font-size: 7px;"></i>Toko Buka &amp; Melayani
                </span>
                <!-- DROPDOWN PROFIL ADMIN (BISA DIPENCET / INTERAKTIF) -->
                <div class="dropdown">
                    <button class="admin-profile-box dropdown-toggle" type="button" id="adminProfileDropdown" data-bs-toggle="dropdown" aria-expanded="false" title="Klik untuk menu profil administrator">
                        <i class="bi bi-person-circle fs-5" style="color: var(--primary-terracotta);"></i>
                        <span>{{ Auth::user()->name ?? 'Admin SYE_LAD' }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2 mt-2" aria-labelledby="adminProfileDropdown" style="min-width: 250px; border-radius: 16px;">
                        <li class="px-3 py-2 border-bottom mb-2 bg-light rounded-3">
                            <div class="fw-bold text-dark">{{ Auth::user()->name ?? 'Admin SYE_LAD' }}</div>
                            <div class="text-muted small" style="font-size: 11px;">{{ Auth::user()->email ?? 'admin@syelad.com' }}</div>
                            <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle mt-1" style="font-size: 10px;">
                                <i class="bi bi-shield-check me-1"></i>Administrator Toko
                            </span>
                        </li>
                        <li>
                            <button type="button" class="dropdown-item rounded-3 py-2 d-flex align-items-center gap-2 text-dark" data-bs-toggle="modal" data-bs-target="#adminProfileModal">
                                <i class="bi bi-person-gear text-primary fs-6"></i>
                                <span>Profil &amp; Informasi Akun</span>
                            </button>
                        </li>
                        <li>
                            <a class="dropdown-item rounded-3 py-2 d-flex align-items-center gap-2 text-dark" href="{{ route('admin.pratinjau') }}">
                                <i class="bi bi-eye text-success fs-6"></i>
                                <span>Pratinjau Katalog Admin</span>
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <button type="button" class="dropdown-item rounded-3 py-2 d-flex align-items-center gap-2 text-danger fw-semibold" data-bs-toggle="modal" data-bs-target="#logoutModal">
                                <i class="bi bi-box-arrow-left fs-6"></i>
                                <span>Keluar (Logout)</span>
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="admin-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show py-2 px-3 small rounded-3 mb-3 no-print" role="alert">
                    <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show py-2 px-3 small rounded-3 mb-3 no-print" role="alert">
                    <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show py-2 px-3 small rounded-3 mb-3 no-print" role="alert">
                    <i class="bi bi-exclamation-triangle me-1"></i> {{ $errors->first() }}
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @yield('content')
        </main>
    </div>

    <!-- MODAL PROFIL & PENGATURAN ADMINISTRATOR -->
    <div class="modal fade" id="adminProfileModal" tabindex="-1" aria-labelledby="adminProfileModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow" style="border-radius: 18px;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2" id="adminProfileModalLabel">
                        <i class="bi bi-person-badge-fill" style="color: var(--primary-terracotta);"></i>
                        <span>Profil Administrator SYE_LAD</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="text-center mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2" style="width: 72px; height: 72px; background-color: #F8EAEA; color: var(--primary-terracotta);">
                            <i class="bi bi-person-circle" style="font-size: 42px;"></i>
                        </div>
                        <h6 class="fw-bold mb-0 text-dark">{{ Auth::user()->name ?? 'Admin SYE_LAD' }}</h6>
                        <small class="text-muted">{{ Auth::user()->email ?? 'admin@syelad.com' }}</small>
                        <div class="mt-2">
                            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1">
                                <i class="bi bi-check-circle-fill me-1"></i>Akun Administrator Aktif
                            </span>
                        </div>
                    </div>

                    <form action="{{ route('admin.profil.update') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted mb-1">Nama Administrator</label>
                            <input type="text" name="name" class="form-control rounded-3" value="{{ Auth::user()->name ?? 'Admin SYE_LAD' }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted mb-1">Alamat Email</label>
                            <input type="email" name="email" class="form-control rounded-3" value="{{ Auth::user()->email ?? 'admin@syelad.com' }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted mb-1">Nomor WhatsApp / Kontak</label>
                            <input type="text" name="no_telp" class="form-control rounded-3" value="{{ Auth::user()->no_telp ?? '0812-3456-7890' }}" placeholder="Contoh: 081234567890">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted mb-1">Password Baru (Kosongkan jika tidak diubah)</label>
                            <input type="password" name="password" class="form-control rounded-3" placeholder="Minimal 6 karakter...">
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                            <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-terracotta rounded-pill px-4">
                                <i class="bi bi-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @include('partials.logout-modal')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>