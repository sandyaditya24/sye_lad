<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - SYE_LAD</title>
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
            display: flex;
            flex-direction: column;
        }

        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-wrapper { margin-left: 0; padding-bottom: 80px; }
        }

        .top-header {
            padding: 16px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: transparent;
        }

        .search-container {
            position: relative;
            width: 320px;
        }

        .search-input {
            width: 100%;
            background-color: #ffffff;
            border: none;
            border-radius: 20px;
            padding: 8px 16px 8px 38px;
            font-size: 13px;
            outline: none;
            box-shadow: 0 1px 4px rgba(0,0,0,0.05);
        }

        .search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #888;
            font-size: 14px;
        }

        .content-body {
            padding: 10px 30px 40px 30px;
            flex-grow: 1;
        }

        .welcome-title {
            font-size: 26px;
            font-weight: 700;
            color: #111;
            margin-bottom: 4px;
        }

        .welcome-subtitle {
            font-size: 16px;
            font-weight: 600;
            color: var(--primary-terracotta);
            margin-bottom: 4px;
        }

        .welcome-desc {
            font-size: 13px;
            color: #555;
            margin-bottom: 22px;
        }

        .category-group {
            display: flex;
            gap: 10px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .btn-filter-pill {
            background-color: #ffffff;
            color: #555;
            border: 1px solid #D6BCC0;
            border-radius: 20px;
            padding: 7px 20px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: 0.2s;
            display: inline-block;
        }

        .btn-filter-pill:hover,
        .btn-filter-pill.active {
            background-color: var(--primary-terracotta);
            color: #ffffff;
            border-color: var(--primary-terracotta);
            box-shadow: 0 2px 6px rgba(163, 78, 84, 0.35);
        }

        .card-item {
            background-color: #ffffff;
            border-radius: 16px;
            padding: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.04);
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s;
        }

        .card-item:hover {
            transform: translateY(-3px);
        }

        .product-thumb-box {
            width: 100%;
            height: 140px;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 12px;
            background-color: #FFF5F6;
        }

        .product-thumb-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-name {
            font-size: 14px;
            font-weight: 700;
            color: #222;
            margin-bottom: 4px;
            line-height: 1.3;
        }

        .product-price {
            font-size: 14px;
            font-weight: 700;
            color: var(--primary-terracotta);
            margin-bottom: 12px;
        }

        .btn-lihat {
            background-color: #F8EAEA;
            color: var(--primary-terracotta);
            border: none;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            padding: 7px 0;
            width: 100%;
            margin-bottom: 6px;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-lihat:hover {
            background-color: #F0D9D9;
            color: var(--primary-hover);
        }

        .btn-keranjang {
            background-color: var(--primary-terracotta);
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            padding: 7px 0;
            width: 100%;
            transition: 0.2s;
            cursor: pointer;
        }

        .btn-keranjang:hover {
            background-color: var(--primary-hover);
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

        /* Mobile Bottom Nav */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background-color: #ffffff;
            display: flex;
            justify-content: space-around;
            padding: 10px 0 8px 0;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.05);
            z-index: 1000;
        }

        @media (min-width: 769px) {
            .bottom-nav { display: none; }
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

        .bottom-nav-item i {
            font-size: 20px;
        }

        .bottom-nav-item.active {
            color: var(--primary-terracotta);
            font-weight: 700;
        }

        .badge-cart-mobile {
            position: absolute;
            top: -2px;
            right: 8px;
            background-color: #d9534f;
            color: white;
            font-size: 10px;
            padding: 1px 6px;
            border-radius: 10px;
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
            <a href="{{ route('beranda') }}" class="nav-item-link active">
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

    <!-- KONTEN UTAMA -->
    <div class="main-wrapper">
        <header class="top-header">
            <!-- Pencarian tetap di halaman Beranda -->
            <form action="{{ route('beranda') }}" method="GET" class="search-container">
                @if(!empty($activeKategori))
                    <input type="hidden" name="kategori" value="{{ $activeKategori }}" id="searchHiddenCategory">
                @endif
                <input type="text" name="q" value="{{ $search ?? '' }}" class="search-input" placeholder="Cari menu salad, dessert, atau cemilan...">
                <i class="bi bi-search search-icon"></i>
            </form>

            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('keranjang') }}" class="btn btn-sm rounded-circle p-2 position-relative" style="background-color: #F3D9DC;" title="Keranjang Belanja">
                    <i class="bi bi-bag text-dark"></i>
                    @if(isset($cartCount) && $cartCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 10px;">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>
                @php
                    $namaPembeli = Auth::check() ? Auth::user()->name : 'Pelanggan SYE_LAD';
                @endphp
                <div class="d-flex align-items-center gap-2 fw-semibold small text-dark">
                    <i class="bi bi-person-circle fs-5" style="color: var(--primary-terracotta);"></i>
                    <span>{{ $namaPembeli }}</span>
                </div>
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

            <div class="welcome-title">Hai, Pecinta Salad Buah! 🍓</div>
            <div class="welcome-subtitle">Selamat Datang di UMKM SYE_LAD</div>
            <div class="welcome-desc">Nikmati kesegaran buah pilihan dalam setiap sajian sehat. Pilih ukuran cup favoritmu dan pesan sekarang!</div>

            <!-- Tombol Kategori: Tetap di Halaman Beranda -->
            <div class="category-group" id="categoryFilterBar">
                <a href="{{ route('beranda', ['q' => $search ?? null]) }}" 
                   class="btn-filter-pill {{ empty($activeKategori) ? 'active' : '' }}" 
                   data-category="all"
                   onclick="filterKategori(event, 'all')">
                    Semua Menu
                </a>
                @foreach($kategoris as $kat)
                    <a href="{{ route('beranda', ['kategori' => $kat->nama_kategori, 'q' => $search ?? null]) }}" 
                       class="btn-filter-pill {{ (isset($activeKategori) && $activeKategori === $kat->nama_kategori) ? 'active' : '' }}"
                       data-category="{{ $kat->nama_kategori }}"
                       onclick="filterKategori(event, '{{ $kat->nama_kategori }}')">
                        {{ $kat->nama_kategori }}
                    </a>
                @endforeach
            </div>

            <!-- DAFTAR PRODUK DALAM GRID BERANDA -->
            <div class="row g-3" id="menuGridContainer">
                @forelse($menus as $menu)
                    @php
                        $cardCat = $menu->kategori->nama_kategori ?? '';
                        $isShown = empty($activeKategori) 
                                   || in_array(strtolower($activeKategori), ['all', 'semua menu', 'semua']) 
                                   || strtolower(trim($cardCat)) === strtolower(trim($activeKategori));
                    @endphp
                    <div class="col-6 col-md-4 col-lg-4 menu-item-card" data-category="{{ $cardCat }}" style="{{ $isShown ? '' : 'display: none;' }}">
                        <div class="card-item">
                            <div class="product-thumb-box">
                                <img src="{{ $menu->foto_url }}" class="product-thumb-img" alt="{{ $menu->nama_menu }}" onerror="this.src='{{ asset('images/logo.png') }}'">
                            </div>
                            <span class="badge bg-light text-muted border align-self-start mb-1" style="font-size: 10px;">{{ $menu->kategori->nama_kategori ?? 'Salad' }}</span>
                            <div class="product-name text-start">{{ $menu->nama_menu }}</div>
                            <div class="product-price text-start">Rp {{ number_format($menu->harga, 0, ',', '.') }}</div>
                            
                            <!-- Tombol Lihat Varian Menu: Membuka Modal Ukuran Langsung di Beranda -->
                            <button type="button" class="btn-lihat" onclick="bukaModalUkuran({{ $menu->id }}, '{{ addslashes($menu->nama_menu) }}', {{ $menu->harga }}, {{ $menu->stok }})">
                                Lihat Varian Menu
                            </button>
                            <button type="button" class="btn-keranjang" onclick="bukaModalUkuran({{ $menu->id }}, '{{ addslashes($menu->nama_menu) }}', {{ $menu->harga }}, {{ $menu->stok }})">
                                <i class="bi bi-cart-plus me-1"></i> + Keranjang
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-12 py-5 text-center" id="emptyMenuAlert">
                        <div class="p-4 bg-white rounded-4 shadow-sm">
                            <i class="bi bi-egg-fried text-muted fs-1 mb-2 d-block"></i>
                            <h6 class="fw-bold text-dark">Tidak Ada Menu Ditemukan</h6>
                            <p class="text-muted small mb-3">Tidak ada produk dalam kategori atau kata kunci pencarian ini.</p>
                            <a href="{{ route('beranda') }}" class="btn btn-sm btn-outline-danger rounded-pill px-4">
                                Lihat Semua Menu
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </main>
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

                        <!-- Pilihan 1: Small 250ml -->
                        <label class="variant-option" onclick="pilihVarian('Small 250ml', 0.8)">
                            <div class="d-flex align-items-center">
                                <input type="radio" name="varian_ukuran" value="Small 250ml" id="varSmall">
                                <div>
                                    <div class="fw-bold" style="font-size: 13px;">Small 250ml</div>
                                    <small class="text-muted" style="font-size: 11px;">Porsi personal hemat</small>
                                </div>
                            </div>
                            <span class="fw-bold text-danger small" id="priceSmall">Rp 0</span>
                        </label>

                        <!-- Pilihan 2: Medium 350ml (Default) -->
                        <label class="variant-option selected" onclick="pilihVarian('Medium 350ml', 1.0)">
                            <div class="d-flex align-items-center">
                                <input type="radio" name="varian_ukuran" value="Medium 350ml" id="varMedium" checked>
                                <div>
                                    <div class="fw-bold" style="font-size: 13px;">Medium 350ml (Standar)</div>
                                    <small class="text-muted" style="font-size: 11px;">Porsi pas paling favorit</small>
                                </div>
                            </div>
                            <span class="fw-bold text-danger small" id="priceMedium">Rp 0</span>
                        </label>

                        <!-- Pilihan 3: Large 500ml -->
                        <label class="variant-option" onclick="pilihVarian('Large 500ml', 1.35)">
                            <div class="d-flex align-items-center">
                                <input type="radio" name="varian_ukuran" value="Large 500ml" id="varLarge">
                                <div>
                                    <div class="fw-bold" style="font-size: 13px;">Large 500ml</div>
                                    <small class="text-muted" style="font-size: 11px;">Porsi puas ekstra buah</small>
                                </div>
                            </div>
                            <span class="fw-bold text-danger small" id="priceLarge">Rp 0</span>
                        </label>

                        <!-- Pilihan 4: Family Pack -->
                        <label class="variant-option" onclick="pilihVarian('Family Pack', 2.0)">
                            <div class="d-flex align-items-center">
                                <input type="radio" name="varian_ukuran" value="Family Pack" id="varFamily">
                                <div>
                                    <div class="fw-bold" style="font-size: 13px;">Family Pack / Box</div>
                                    <small class="text-muted" style="font-size: 11px;">Porsi spesial keluarga</small>
                                </div>
                            </div>
                            <span class="fw-bold text-danger small" id="priceFamily">Rp 0</span>
                        </label>

                        <!-- Jumlah / Kuantitas -->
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

                        <!-- Subtotal -->
                        <div class="d-flex justify-content-between align-items-center mt-3 p-2 rounded-3" style="background-color: var(--accent-pink);">
                            <span class="fw-bold text-dark small">Total Harga:</span>
                            <span class="fw-bold fs-6 text-dark" id="modalSubtotal">Rp 0</span>
                        </div>
                    </div>

                    <div class="modal-footer border-0 pt-0">
                        <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-keranjang rounded-pill px-4 flex-grow-1">
                            <i class="bi bi-cart-plus me-1"></i> Masukkan ke Keranjang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MOBILE BOTTOM NAV -->
    <nav class="bottom-nav">
        <a href="{{ route('beranda') }}" class="bottom-nav-item active">
            <i class="bi bi-house-fill"></i>
            <span>Beranda</span>
        </a>
        <a href="{{ route('produk') }}" class="bottom-nav-item">
            <i class="bi bi-grid"></i>
            <span>Menu</span>
        </a>
        <a href="{{ route('keranjang') }}" class="bottom-nav-item">
            <i class="bi bi-bag"></i>
            <span>Keranjang</span>
            @if(isset($cartCount) && $cartCount > 0)
                <span class="badge-cart-mobile">{{ $cartCount }}</span>
            @endif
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

        function formatRupiah(num) {
            return 'Rp ' + Math.round(num).toLocaleString('id-ID');
        }

        // Filter Kategori: Menjaga pengguna tetap di halaman Beranda secara instan
        function filterKategori(event, kategori) {
            if (event) {
                event.preventDefault();
            }

            const targetCat = (kategori || 'all').trim().toLowerCase();

            // Perbarui tombol filter yang aktif
            document.querySelectorAll('#categoryFilterBar .btn-filter-pill').forEach(btn => {
                btn.classList.remove('active');
                const btnCat = (btn.getAttribute('data-category') || '').trim().toLowerCase();
                if (btnCat === targetCat || (targetCat === 'all' && btnCat === 'all')) {
                    btn.classList.add('active');
                }
            });
            if (event && event.currentTarget) {
                event.currentTarget.classList.add('active');
            }

            // Perbarui input hidden di form pencarian
            const hiddenCat = document.getElementById('searchHiddenCategory');
            if (hiddenCat) {
                hiddenCat.value = (targetCat === 'all' || targetCat === 'semua menu') ? '' : kategori;
            }

            // Filter kartu produk di grid
            const cards = document.querySelectorAll('.menu-item-card');
            let visibleCount = 0;

            cards.forEach(card => {
                const cardCat = (card.getAttribute('data-category') || '').trim().toLowerCase();
                if (targetCat === 'all' || targetCat === 'semua menu' || cardCat === targetCat) {
                    card.style.display = '';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            // Update URL bar browser tanpa pindah halaman (history.pushState)
            const url = new URL(window.location.href);
            if (targetCat === 'all' || targetCat === 'semua menu') {
                url.searchParams.delete('kategori');
            } else {
                url.searchParams.set('kategori', kategori);
            }
            window.history.pushState({}, '', url);

            // Tampilkan pesan kosong jika tidak ada yang cocok
            let emptyMsg = document.getElementById('emptyMenuAlertDynamic');
            if (visibleCount === 0) {
                if (!emptyMsg) {
                    const alertDiv = document.createElement('div');
                    alertDiv.id = 'emptyMenuAlertDynamic';
                    alertDiv.className = 'col-12 py-5 text-center';
                    alertDiv.innerHTML = `
                        <div class="p-4 bg-white rounded-4 shadow-sm">
                            <i class="bi bi-egg-fried text-muted fs-1 mb-2 d-block"></i>
                            <h6 class="fw-bold text-dark">Tidak Ada Menu Ditemukan</h6>
                            <p class="text-muted small mb-0">Belum ada menu pada kategori ${kategori}.</p>
                        </div>
                    `;
                    document.getElementById('menuGridContainer').appendChild(alertDiv);
                } else {
                    emptyMsg.style.display = '';
                }
            } else {
                if (emptyMsg) {
                    emptyMsg.style.display = 'none';
                }
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const urlParams = new URLSearchParams(window.location.search);
            const katParam = urlParams.get('kategori');
            if (katParam) {
                filterKategori(null, katParam);
            }
        });

        function bukaModalUkuran(menuId, menuName, harga, stok) {
            basePrice = harga;
            maxStock = stok;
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

        function pilihVarian(varian, multiplier) {
            currentMultiplier = multiplier;
            document.querySelectorAll('.variant-option').forEach(el => el.classList.remove('selected'));
            event.currentTarget.classList.add('selected');
            const radio = event.currentTarget.querySelector('input[type="radio"]');
            if (radio) radio.checked = true;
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
    </script>
</body>
</html>
