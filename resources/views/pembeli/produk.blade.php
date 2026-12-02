<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Menu Produk Lengkap - SYE_LAD</title>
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
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            margin: 0;
            padding: 0;
            color: #222222;
        }

        /* Sidebar Kiri Pembeli (Konsisten Krem & Maroon SYE_LAD) */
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
            border-right: 1px solid rgba(0, 0, 0, 0.06);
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
            color: #444444;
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
            display: flex;
            flex-direction: column;
        }

        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-wrapper { margin-left: 0; padding-bottom: 80px; }
        }

        /* Header Topbar Putih Khas Katalog Produk */
        .catalog-top-header {
            background-color: #ffffff;
            padding: 16px 28px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            border-bottom: 1px solid rgba(163, 78, 84, 0.14);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.03);
            position: sticky;
            top: 0;
            z-index: 90;
        }

        .btn-keranjang-header {
            background-color: var(--primary-terracotta);
            color: #ffffff;
            border: none;
            border-radius: 999px;
            padding: 7px 16px;
            font-size: 12.5px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            white-space: nowrap;
            transition: 0.2s;
        }

        .btn-keranjang-header:hover {
            background-color: var(--primary-hover);
            color: #ffffff;
        }

        .header-profile-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: #222222;
            font-weight: 600;
            font-size: 13px;
            padding: 6px 14px;
            border-radius: 999px;
            background-color: #F7EBEB;
            border: 1px solid rgba(163, 78, 84, 0.18);
            white-space: nowrap;
        }

        .header-profile-chip:hover {
            background-color: #F0D9DC;
            color: var(--primary-terracotta);
        }

        .content-body {
            padding: 22px 28px 38px;
            flex-grow: 1;
        }

        /* Toolbar Filter Kategori, Pencarian & Urutkan */
        .filter-toolbar-box {
            background-color: #F7EBEB;
            border: 1px solid rgba(163, 78, 84, 0.18);
            border-radius: 16px;
            padding: 12px 18px;
            margin-bottom: 22px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
        }

        .category-pill-btn {
            background-color: #ffffff;
            color: #4A3537;
            border: 1px solid #DFB8BE;
            border-radius: 999px;
            padding: 6px 16px;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .category-pill-btn.active,
        .category-pill-btn:hover {
            background-color: var(--primary-terracotta);
            color: #ffffff;
            border-color: var(--primary-terracotta);
            box-shadow: 0 2px 6px rgba(163, 78, 84, 0.28);
        }

        .search-sort-group {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }

        .search-menu-wrap {
            position: relative;
            width: 220px;
        }

        .search-menu-wrap input {
            width: 100%;
            border-radius: 999px;
            border: 1px solid #DFB8BE;
            background-color: #ffffff;
            padding: 6px 14px 6px 34px;
            font-size: 12.5px;
            outline: none;
        }

        .search-menu-wrap input:focus {
            border-color: var(--primary-terracotta);
        }

        .search-menu-wrap i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #888888;
            font-size: 12.5px;
        }

        .sort-menu-select {
            border-radius: 999px;
            border: 1px solid #DFB8BE;
            background-color: #ffffff;
            padding: 6px 14px;
            font-size: 12.5px;
            font-weight: 500;
            color: #2E2A2B;
            outline: none;
            cursor: pointer;
        }

        /* Kartu Produk Katalog */
        .catalog-card-item {
            background-color: #ffffff;
            border-radius: 16px;
            padding: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
            border: 1px solid rgba(163, 78, 84, 0.12);
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s;
        }

        .catalog-card-item:hover {
            transform: translateY(-3px);
        }

        .catalog-card-img {
            width: 100%;
            height: 155px;
            object-fit: cover;
            border-radius: 12px;
            background-color: #FFF5F6;
            border: 1px solid rgba(163, 78, 84, 0.1);
            margin-bottom: 12px;
            display: block;
        }

        .catalog-badge-cat {
            background-color: #F7EBEB;
            color: var(--primary-terracotta);
            border: 1px solid rgba(163, 78, 84, 0.2);
            font-size: 11px;
            font-weight: 600;
            padding: 3px 10px;
            border-radius: 999px;
            display: inline-block;
            margin-bottom: 8px;
        }

        .catalog-card-title {
            font-size: 15px;
            font-weight: 700;
            color: #222222;
            margin-bottom: 4px;
            line-height: 1.3;
        }

        .catalog-card-desc {
            font-size: 12px;
            color: #666666;
            line-height: 1.4;
            margin-bottom: 10px;
            min-height: 34px;
        }

        .catalog-card-price {
            font-size: 14.5px;
            font-weight: 700;
            color: var(--primary-terracotta);
            margin-bottom: 12px;
        }

        .catalog-card-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-outline-detail {
            background-color: #F8EAEA;
            color: var(--primary-terracotta);
            border: 1px solid #E2C0C4;
            border-radius: 10px;
            padding: 7px 10px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            flex: 1;
            transition: 0.2s;
        }

        .btn-outline-detail:hover {
            background-color: #F0D9D9;
            color: var(--primary-hover);
        }

        .btn-pesan-solid {
            background-color: var(--primary-terracotta);
            color: #ffffff;
            border: 1px solid var(--primary-terracotta);
            border-radius: 10px;
            padding: 7px 10px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            flex: 1;
            transition: 0.2s;
        }

        .btn-pesan-solid:hover {
            background-color: var(--primary-hover);
        }

        .catalog-footer-info {
            margin-top: 24px;
            padding-top: 14px;
            border-top: 1px solid rgba(163, 78, 84, 0.18);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            font-size: 12.5px;
            color: #4A3537;
        }

        /* Modal Pilihan Ukuran */
        .variant-option {
            border: 1.5px solid #dee2e6;
            border-radius: 12px;
            padding: 10px 14px;
            margin-bottom: 8px;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .variant-option:hover {
            border-color: var(--primary-terracotta);
            background-color: #FCF7F7;
        }

        .variant-option.selected {
            border-color: var(--primary-terracotta);
            background-color: #F8EAEA;
        }

        .variant-option input[type="radio"] {
            margin-right: 8px;
            accent-color: var(--primary-terracotta);
        }

        .btn-keranjang-modal {
            background-color: var(--primary-terracotta);
            color: #ffffff;
            border: none;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            padding: 9px 18px;
            cursor: pointer;
        }

        .btn-keranjang-modal:hover {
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
            position: relative;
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

        <nav class="nav-menu">
            <a href="{{ route('beranda') }}" class="nav-item-link">
                <i class="bi bi-house-door"></i>
                <span>Beranda</span>
            </a>
            <a href="{{ route('produk') }}" class="nav-item-link active">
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

    <!-- KONTEN UTAMA KATALOG PRODUK -->
    <div class="main-wrapper">
        <header class="catalog-top-header">
            <div>
                <h1 class="h5 fw-bold mb-0 text-dark">Katalog Menu Produk Lengkap</h1>
                <div class="text-muted small">Daftar menu salad buah, dessert box, dan cemilan sehat UMKM SYE_LAD</div>
            </div>

            @php
                $namaPembeli = Auth::check() ? Auth::user()->name : 'Pelanggan SYE_LAD';
            @endphp
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('keranjang') }}" class="btn-keranjang-header">
                    <i class="bi bi-bag"></i>
                    <span>Keranjang: {{ $cartCount ?? 0 }} Menu</span>
                </a>
                <a href="{{ route('profil') }}" class="header-profile-chip">
                    <i class="bi bi-person-circle fs-5" style="color: var(--primary-terracotta);"></i>
                    <span>{{ $namaPembeli }}</span>
                </a>
            </div>
        </header>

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

            <!-- Toolbar Filter Kategori, Pencarian & Urutan -->
            <div class="filter-toolbar-box">
                <div class="d-flex flex-wrap align-items-center gap-2" id="kategoriToolbar">
                    <span class="small fw-semibold me-1 text-dark">Kategori:</span>
                    <button type="button"
                            class="category-pill-btn {{ empty($activeKategori) || in_array(strtolower($activeKategori), ['all', 'semua', 'semua menu']) ? 'active' : '' }}"
                            data-kategori="Semua"
                            onclick="pilihKategoriProduk('Semua', this)">
                        Semua
                    </button>
                    @foreach($kategoris as $kat)
                        <button type="button"
                                class="category-pill-btn {{ (isset($activeKategori) && strtolower(trim($activeKategori)) === strtolower(trim($kat->nama_kategori))) ? 'active' : '' }}"
                                data-kategori="{{ $kat->nama_kategori }}"
                                onclick="pilihKategoriProduk('{{ $kat->nama_kategori }}', this)">
                            {{ $kat->nama_kategori }}
                        </button>
                    @endforeach
                </div>

                <div class="search-sort-group">
                    <div class="search-menu-wrap">
                        <i class="bi bi-search"></i>
                        <input type="text"
                               id="cariMenuProdukInput"
                               value="{{ $search ?? request('q') ?? '' }}"
                               placeholder="Cari nama menu..."
                               oninput="terapkanFilterKatalog()">
                    </div>
                    <select id="urutkanMenuSelect" class="sort-menu-select" onchange="urutkanProduk()">
                        <option value="default" selected>Urutkan: Populer</option>
                        <option value="harga-rendah">Harga: Terendah</option>
                        <option value="harga-tinggi">Harga: Tertinggi</option>
                        <option value="nama-az">Nama: A - Z</option>
                    </select>
                </div>
            </div>

            <!-- Grid Katalog Menu Produk -->
            <div class="row g-3" id="gridMenuProduk">
                @forelse($menus as $index => $menu)
                    @php
                        $namaKat = $menu->kategori->nama_kategori ?? 'Salad Buah';
                        $isSalad = str_contains(strtolower($namaKat), 'salad');
                        $deskripsiSingkat = \Illuminate\Support\Str::limit($menu->deskripsi ?: 'Sajian segar higienis pilihan UMKM SYE_LAD.', 62);
                        $deskripsiLengkap = $menu->deskripsi ?: 'Sajian segar pilihan UMKM SYE_LAD dengan bahan berkualitas dan higienis.';
                    @endphp
                    <div class="col-12 col-md-6 col-lg-4 produk-card-col"
                         data-order="{{ $index }}"
                         data-kategori="{{ $namaKat }}"
                         data-nama="{{ $menu->nama_menu }}"
                         data-harga="{{ $menu->harga }}">
                        <div class="catalog-card-item">
                            <div>
                                <img src="{{ $menu->foto_url }}"
                                     class="catalog-card-img"
                                     alt="{{ $menu->nama_menu }}"
                                     onerror="this.src='{{ asset('images/logo.png') }}'">
                                <span class="catalog-badge-cat">{{ $namaKat }}</span>
                                <h2 class="catalog-card-title">{{ $menu->nama_menu }}</h2>
                                <p class="catalog-card-desc">{{ $deskripsiSingkat }}</p>
                            </div>
                            <div>
                                <div class="catalog-card-price">
                                    {{ $isSalad ? 'Mulai Rp ' . number_format($menu->harga, 0, ',', '.') : 'Rp ' . number_format($menu->harga, 0, ',', '.') }}
                                </div>
                                <div class="catalog-card-actions">
                                    @if($isSalad)
                                        <button type="button"
                                                class="btn-outline-detail"
                                                onclick="bukaModalUkuran({{ $menu->id }}, '{{ addslashes($menu->nama_menu) }}', {{ $menu->harga }}, {{ $menu->stok }})">
                                            Pilih Cup
                                        </button>
                                    @else
                                        <button type="button"
                                                class="btn-outline-detail"
                                                onclick="bukaDetailProduk({{ $menu->id }}, '{{ addslashes($menu->nama_menu) }}', '{{ addslashes($namaKat) }}', {{ $menu->harga }}, {{ $menu->stok }}, '{{ addslashes($deskripsiLengkap) }}', '{{ $menu->foto_url }}')">
                                            Detail
                                        </button>
                                    @endif
                                    <button type="button"
                                            class="btn-pesan-solid"
                                            onclick="bukaModalUkuran({{ $menu->id }}, '{{ addslashes($menu->nama_menu) }}', {{ $menu->harga }}, {{ $menu->stok }})">
                                        + Pesan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 py-5 text-center" id="emptyMenuAlert">
                        <div class="p-4 bg-white rounded-4 shadow-sm">
                            <i class="bi bi-egg-fried text-muted fs-1 mb-2 d-block"></i>
                            <h6 class="fw-bold text-dark">Tidak Ada Menu Ditemukan</h6>
                            <p class="text-muted small mb-3">Tidak ada produk dalam kategori atau kata kunci pencarian ini.</p>
                            <a href="{{ route('produk') }}" class="btn btn-sm btn-outline-danger rounded-pill px-4">
                                Lihat Semua Menu
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

            <div id="emptyFilterDynamic" class="py-5 text-center" style="display: none;">
                <div class="p-4 bg-white rounded-4 shadow-sm">
                    <i class="bi bi-search text-muted fs-2 mb-2 d-block"></i>
                    <h6 class="fw-bold text-dark">Menu Tidak Ditemukan</h6>
                    <p class="text-muted small mb-0">Coba ubah kategori atau kata kunci pencarian Anda.</p>
                </div>
            </div>

            <!-- Footer Info Jumlah Produk -->
            <div class="catalog-footer-info">
                <div id="infoJumlahProduk">Menampilkan {{ $menus->count() }} dari {{ $menus->count() }} produk</div>
                <div class="text-muted">UMKM SYE_LAD &bull; Katalog Menu Lengkap</div>
            </div>
        </main>
    </div>

    <!-- MODAL DETAIL PRODUK -->
    <div class="modal fade" id="modalDetailProduk" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
            <div class="modal-content shadow-lg p-2" style="border-radius: 18px; border: none;">
                <div class="modal-header border-0 pb-1">
                    <span class="catalog-badge-cat mb-0" id="detailKatBadge">Kategori</span>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body pt-2">
                    <img id="detailFotoProduk" src="{{ asset('images/logo.png') }}" alt="Foto Menu" class="w-100 rounded-3 mb-3" style="height: 180px; object-fit: cover;">
                    <h5 class="fw-bold mb-1 text-dark" id="detailNamaProduk">Nama Produk</h5>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold fs-6" style="color: var(--primary-terracotta);" id="detailHargaProduk">Rp 0</span>
                        <span class="badge bg-success-subtle text-success border border-success-subtle" id="detailStokProduk">Stok: 0</span>
                    </div>
                    <p class="text-muted small mb-0" id="detailDeskripsiProduk">Deskripsi produk.</p>
                </div>
                <div class="modal-footer border-0 pt-1">
                    <button type="button" class="btn btn-light btn-sm rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn-keranjang-modal btn-sm" id="btnPesanDariDetail">
                        <i class="bi bi-cart-plus me-1"></i> Pilih Ukuran &amp; Pesan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL PEMILIHAN VARIAN UKURAN CUP -->
    <div class="modal fade" id="modalVarianUkuran" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
            <div class="modal-content shadow-lg p-3" style="border-radius: 20px; border: none;">
                <div class="modal-header border-0 pb-0">
                    <div>
                        <h5 class="modal-title fw-bold" id="modalMenuTitle" style="color: var(--primary-terracotta);">Pilih Ukuran Kemasan</h5>
                        <small class="text-muted">Tentukan varian cup dan kuantitas pesanan Anda</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="{{ route('keranjang.tambah') }}" method="POST">
                    @csrf
                    <input type="hidden" name="menu_id" id="modalMenuId">

                    <div class="modal-body py-3">
                        <label class="form-label small fw-bold text-muted mb-2">Varian Ukuran Kemasan:</label>

                        <label class="variant-option" onclick="pilihVarian('Small 250ml', 0.8, this)">
                            <div class="d-flex align-items-center">
                                <input type="radio" name="varian_ukuran" value="Small 250ml" id="varSmall">
                                <div>
                                    <div class="fw-bold" style="font-size: 13px;">Small 250ml</div>
                                    <small class="text-muted" style="font-size: 11px;">Porsi personal hemat</small>
                                </div>
                            </div>
                            <span class="fw-bold text-danger small" id="priceSmall">Rp 0</span>
                        </label>

                        <label class="variant-option selected" onclick="pilihVarian('Medium 350ml', 1.0, this)">
                            <div class="d-flex align-items-center">
                                <input type="radio" name="varian_ukuran" value="Medium 350ml" id="varMedium" checked>
                                <div>
                                    <div class="fw-bold" style="font-size: 13px;">Medium 350ml (Standar)</div>
                                    <small class="text-muted" style="font-size: 11px;">Porsi pas paling favorit</small>
                                </div>
                            </div>
                            <span class="fw-bold text-danger small" id="priceMedium">Rp 0</span>
                        </label>

                        <label class="variant-option" onclick="pilihVarian('Large 500ml', 1.35, this)">
                            <div class="d-flex align-items-center">
                                <input type="radio" name="varian_ukuran" value="Large 500ml" id="varLarge">
                                <div>
                                    <div class="fw-bold" style="font-size: 13px;">Large 500ml</div>
                                    <small class="text-muted" style="font-size: 11px;">Porsi puas ekstra buah</small>
                                </div>
                            </div>
                            <span class="fw-bold text-danger small" id="priceLarge">Rp 0</span>
                        </label>

                        <label class="variant-option" onclick="pilihVarian('Family Pack', 2.0, this)">
                            <div class="d-flex align-items-center">
                                <input type="radio" name="varian_ukuran" value="Family Pack" id="varFamily">
                                <div>
                                    <div class="fw-bold" style="font-size: 13px;">Family Pack / Box</div>
                                    <small class="text-muted" style="font-size: 11px;">Porsi spesial keluarga</small>
                                </div>
                            </div>
                            <span class="fw-bold text-danger small" id="priceFamily">Rp 0</span>
                        </label>

                        <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                            <div>
                                <span class="small fw-bold text-muted">Jumlah Porsi:</span>
                                <div class="text-muted" style="font-size: 11px;" id="stokNotice">Stok tersedia: 0</div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 32px; height: 32px;" onclick="ubahJumlah(-1)">-</button>
                                <input type="number" name="jumlah" id="inputJumlah" class="form-control text-center fw-bold" style="width: 55px;" value="1" min="1" max="50" readonly>
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 32px; height: 32px;" onclick="ubahJumlah(1)">+</button>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-3 p-2 rounded-3" style="background-color: var(--accent-pink);">
                            <span class="fw-bold text-dark small">Total Harga:</span>
                            <span class="fw-bold fs-6 text-dark" id="modalSubtotal">Rp 0</span>
                        </div>
                    </div>

                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-keranjang-modal flex-grow-1">
                            <i class="bi bi-cart-plus me-1"></i> Masukkan ke Keranjang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MOBILE BOTTOM NAV -->
    <nav class="bottom-nav">
        <a href="{{ route('beranda') }}" class="bottom-nav-item">
            <i class="bi bi-house"></i>
            <span>Beranda</span>
        </a>
        <a href="{{ route('produk') }}" class="bottom-nav-item active">
            <i class="bi bi-grid-fill"></i>
            <span>Menu</span>
        </a>
        <a href="{{ route('keranjang') }}" class="bottom-nav-item">
            <i class="bi bi-bag"></i>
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
    <script>
        let basePrice = 0;
        let currentMultiplier = 1.0;
        let maxStock = 100;
        let modalInstance = null;
        let detailModalInstance = null;
        let kategoriAktifProduk = @json($activeKategori ?: 'Semua');

        function formatRupiah(num) {
            return 'Rp ' + Math.round(num).toLocaleString('id-ID');
        }

        function pilihKategoriProduk(kat, btnEl) {
            kategoriAktifProduk = kat;
            document.querySelectorAll('#kategoriToolbar .category-pill-btn').forEach(b => b.classList.remove('active'));
            if (btnEl) btnEl.classList.add('active');
            terapkanFilterKatalog();
        }

        function terapkanFilterKatalog() {
            const keyword = (document.getElementById('cariMenuProdukInput')?.value || '').toLowerCase().trim();
            const targetKat = (kategoriAktifProduk || 'Semua').toLowerCase().trim();
            const cards = document.querySelectorAll('#gridMenuProduk .produk-card-col');
            let tampil = 0;

            cards.forEach(card => {
                const cardKat = (card.getAttribute('data-kategori') || '').toLowerCase().trim();
                const cardNama = (card.getAttribute('data-nama') || '').toLowerCase();
                const cocokKat = targetKat === 'semua' || targetKat === 'semua menu' || targetKat === 'all' || cardKat === targetKat;
                const cocokCari = !keyword || cardNama.includes(keyword);

                if (cocokKat && cocokCari) {
                    card.style.display = '';
                    tampil++;
                } else {
                    card.style.display = 'none';
                }
            });

            const emptyBox = document.getElementById('emptyFilterDynamic');
            if (emptyBox) {
                emptyBox.style.display = (cards.length > 0 && tampil === 0) ? 'block' : 'none';
            }

            const infoEl = document.getElementById('infoJumlahProduk');
            if (infoEl) {
                infoEl.innerText = `Menampilkan ${tampil} dari ${cards.length} produk`;
            }
        }

        function urutkanProduk() {
            const mode = document.getElementById('urutkanMenuSelect')?.value || 'default';
            const grid = document.getElementById('gridMenuProduk');
            if (!grid) return;

            const cards = Array.from(grid.querySelectorAll('.produk-card-col'));
            cards.sort((a, b) => {
                if (mode === 'harga-rendah') {
                    return Number(a.getAttribute('data-harga')) - Number(b.getAttribute('data-harga'));
                }
                if (mode === 'harga-tinggi') {
                    return Number(b.getAttribute('data-harga')) - Number(a.getAttribute('data-harga'));
                }
                if (mode === 'nama-az') {
                    return (a.getAttribute('data-nama') || '').localeCompare(b.getAttribute('data-nama') || '');
                }
                return Number(a.getAttribute('data-order')) - Number(b.getAttribute('data-order'));
            });

            cards.forEach(c => grid.appendChild(c));
        }

        function bukaDetailProduk(menuId, nama, kategori, harga, stok, deskripsi, fotoUrl) {
            document.getElementById('detailKatBadge').innerText = kategori;
            document.getElementById('detailNamaProduk').innerText = nama;
            document.getElementById('detailHargaProduk').innerText = formatRupiah(harga);
            document.getElementById('detailStokProduk').innerText = 'Stok: ' + stok + ' Porsi';
            document.getElementById('detailDeskripsiProduk').innerText = deskripsi;
            document.getElementById('detailFotoProduk').src = fotoUrl || '{{ asset('images/logo.png') }}';

            const btnPesan = document.getElementById('btnPesanDariDetail');
            btnPesan.onclick = function () {
                if (detailModalInstance) detailModalInstance.hide();
                bukaModalUkuran(menuId, nama, harga, stok);
            };

            if (!detailModalInstance) {
                detailModalInstance = new bootstrap.Modal(document.getElementById('modalDetailProduk'));
            }
            detailModalInstance.show();
        }

        function bukaModalUkuran(menuId, menuName, harga, stok) {
            basePrice = harga;
            maxStock = Math.max(1, stok);
            currentMultiplier = 1.0;

            document.getElementById('modalMenuId').value = menuId;
            document.getElementById('modalMenuTitle').innerText = menuName;
            document.getElementById('stokNotice').innerText = 'Stok tersedia: ' + stok;
            document.getElementById('inputJumlah').value = 1;

            document.getElementById('priceSmall').innerText = formatRupiah(harga * 0.8);
            document.getElementById('priceMedium').innerText = formatRupiah(harga * 1.0);
            document.getElementById('priceLarge').innerText = formatRupiah(harga * 1.35);
            document.getElementById('priceFamily').innerText = formatRupiah(harga * 2.0);

            document.getElementById('varMedium').checked = true;
            document.querySelectorAll('.variant-option').forEach(el => el.classList.remove('selected'));
            document.getElementById('varMedium').closest('.variant-option').classList.add('selected');

            updateModalSubtotal();

            if (!modalInstance) {
                modalInstance = new bootstrap.Modal(document.getElementById('modalVarianUkuran'));
            }
            modalInstance.show();
        }

        function pilihVarian(varian, multiplier, el) {
            currentMultiplier = multiplier;
            document.querySelectorAll('.variant-option').forEach(opt => opt.classList.remove('selected'));
            if (el) {
                el.classList.add('selected');
                const radio = el.querySelector('input[type="radio"]');
                if (radio) radio.checked = true;
            }
            updateModalSubtotal();
        }

        function ubahJumlah(delta) {
            const input = document.getElementById('inputJumlah');
            let val = parseInt(input.value) || 1;
            val += delta;
            if (val < 1) val = 1;
            if (val > maxStock) val = maxStock;
            input.value = val;
            updateModalSubtotal();
        }

        function updateModalSubtotal() {
            const jumlah = parseInt(document.getElementById('inputJumlah').value) || 1;
            const hargaVarian = Math.round(basePrice * currentMultiplier);
            const total = hargaVarian * jumlah;
            document.getElementById('modalSubtotal').innerText = formatRupiah(total);
        }

        document.addEventListener('DOMContentLoaded', function () {
            terapkanFilterKatalog();
        });
    </script>
</body>
</html>
