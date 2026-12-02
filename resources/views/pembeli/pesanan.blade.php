<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - SYE_LAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --bg-canvas: #EAD0D3;
            --bg-sidebar: #F7EBEB;
            --primary-terracotta: #A34E54;
            --primary-hover: #8B3E43;
            --pill-soft: #BF6B70;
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
            padding: 10px 16px;
            border-radius: 16px;
            color: #444;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: 0.2s;
            background: transparent;
            border: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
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

        .main-wrapper {
            margin-left: 240px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .top-header {
            background-color: #ffffff;
            padding: 16px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
            position: sticky;
            top: 0;
            z-index: 90;
        }

        .badge-transaksi-total {
            background-color: var(--primary-terracotta);
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 600;
            padding: 7px 14px;
            border-radius: 10px;
        }

        .content-body {
            padding: 24px 28px;
            flex-grow: 1;
        }

        .status-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        .btn-status-tab {
            background-color: var(--pill-soft);
            color: #ffffff;
            border: none;
            border-radius: 10px;
            padding: 7px 16px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-status-tab.active,
        .btn-status-tab:hover {
            background-color: var(--primary-terracotta);
            color: #ffffff;
        }

        .order-card {
            background-color: #ffffff;
            border-radius: 12px;
            padding: 18px 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            margin-bottom: 16px;
        }

        .order-top-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding-bottom: 12px;
            margin-bottom: 14px;
            border-bottom: 1px solid #F3E4E6;
        }

        .order-code {
            font-size: 14px;
            font-weight: 700;
            color: #222;
        }

        .order-date {
            font-size: 12px;
            color: #777;
            margin-left: 8px;
        }

        .status-badge-proses {
            background-color: #FDECEC;
            color: var(--primary-terracotta);
            font-size: 12px;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 20px;
        }

        .status-badge-selesai {
            background-color: #E7F6EC;
            color: #1E7E34;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 20px;
        }

        .order-main-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .order-thumb {
            width: 64px;
            height: 64px;
            background-color: #FFF5F6;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .order-thumb i {
            font-size: 28px;
            color: var(--primary-terracotta);
        }

        .order-items-title {
            font-size: 14.5px;
            font-weight: 700;
            color: #222;
            margin-bottom: 4px;
        }

        .order-meta {
            font-size: 12.5px;
            color: #666;
        }

        .order-right-box {
            text-align: right;
            margin-left: auto;
        }

        .order-total-price {
            font-size: 16px;
            font-weight: 700;
            color: var(--primary-terracotta);
            margin-bottom: 8px;
        }

        .btn-outline-nota {
            background-color: #F7EBEB;
            color: #5C282D;
            border: 1px solid #DFB8BE;
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-action-order {
            background-color: var(--primary-terracotta);
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 6px 14px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-action-order:hover {
            background-color: var(--primary-hover);
        }

        /* AREA NOTA CETAK (TIDAK TAMPIL DI LAYAR BROWSER NORMAL) */
        #areaCetakNota {
            display: none;
        }

        /* MEDIA PRINT: GAYA STRUK KASIR / THERMAL RECEIPT SLIP PERSIS FOTO KEDUA */
        @media print {
            @page {
                size: auto;
                margin: 10mm;
            }

            html, body {
                background: #ffffff !important;
                background-color: #ffffff !important;
                color: #1a1a1a !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                height: auto !important;
                overflow: visible !important;
                font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            /* Sembunyikan TOTAL seluruh elemen halaman selain #areaCetakNota */
            .sidebar,
            .main-wrapper,
            .top-header,
            .content-body,
            .status-tabs,
            .badge-transaksi-total,
            .order-card,
            .modal,
            .modal-backdrop,
            .modal-dialog,
            .modal-content,
            .toast,
            #modalNotaPesanan,
            #modalLacakPesanan,
            #logoutModal {
                display: none !important;
                visibility: hidden !important;
            }

            /* Tampilkan struk nota kasir di tengah kertas */
            #areaCetakNota {
                display: block !important;
                visibility: visible !important;
                width: 100% !important;
                max-width: 380px !important;
                margin: 0 auto !important;
                padding: 20px 16px 28px !important;
                background: #ffffff !important;
                border: none !important;
                box-shadow: none !important;
                box-sizing: border-box !important;
            }

            #areaCetakNota * {
                visibility: visible !important;
            }

            .struk-logo-wrap {
                text-align: center !important;
                margin-bottom: 8px !important;
            }

            .struk-logo {
                width: 48px !important;
                height: 48px !important;
                border-radius: 50% !important;
                object-fit: contain !important;
                background-color: #FFF5F6 !important;
                padding: 2px !important;
            }

            .struk-store-name {
                font-size: 18px !important;
                font-weight: 800 !important;
                text-align: center !important;
                color: #111111 !important;
                letter-spacing: 0.3px !important;
                margin-bottom: 3px !important;
            }

            .struk-store-loc {
                font-size: 12px !important;
                color: #555555 !important;
                text-align: center !important;
                margin-bottom: 8px !important;
            }

            .struk-order-type {
                font-size: 12.5px !important;
                font-weight: 700 !important;
                color: #222222 !important;
                text-align: center !important;
                margin-bottom: 12px !important;
            }

            .struk-dashed-line {
                border-top: 1px dashed #cccccc !important;
                margin: 12px 0 !important;
            }

            .struk-meta-row {
                display: flex !important;
                justify-content: space-between !important;
                align-items: flex-start !important;
                margin-bottom: 8px !important;
            }

            .struk-meta-col-left {
                text-align: left !important;
            }

            .struk-meta-col-right {
                text-align: right !important;
            }

            .struk-meta-label {
                font-size: 11px !important;
                color: #777777 !important;
                margin-bottom: 2px !important;
            }

            .struk-meta-val {
                font-size: 12.5px !important;
                font-weight: 700 !important;
                color: #111111 !important;
            }

            .struk-item-row {
                display: flex !important;
                justify-content: space-between !important;
                align-items: flex-start !important;
                margin-bottom: 8px !important;
            }

            .struk-item-info {
                text-align: left !important;
                max-width: 72% !important;
            }

            .struk-item-name {
                font-size: 12.5px !important;
                font-weight: 600 !important;
                color: #1a1a1a !important;
                line-height: 1.3 !important;
            }

            .struk-item-sub {
                font-size: 11px !important;
                color: #777777 !important;
                margin-top: 2px !important;
            }

            .struk-item-price {
                font-size: 12.5px !important;
                font-weight: 600 !important;
                color: #1a1a1a !important;
                text-align: right !important;
                white-space: nowrap !important;
            }

            .struk-section-title {
                font-size: 12.5px !important;
                font-weight: 800 !important;
                color: #111111 !important;
                margin-bottom: 8px !important;
            }

            .struk-calc-row {
                display: flex !important;
                justify-content: space-between !important;
                align-items: center !important;
                font-size: 12px !important;
                color: #333333 !important;
                margin-bottom: 6px !important;
            }

            .struk-total-row {
                display: flex !important;
                justify-content: space-between !important;
                align-items: center !important;
                font-size: 15px !important;
                font-weight: 800 !important;
                color: #111111 !important;
                margin-top: 6px !important;
            }
        }
    </style>
</head>
<body>

    <!-- SIDEBAR NAVIGASI SYE_LAD (PEMBELI) -->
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
            <a href="{{ route('keranjang') }}" class="nav-item-link">
                <i class="bi bi-bag"></i>
                <span>Keranjang</span>
                @if(isset($cartCount) && $cartCount > 0)
                    <span class="badge-cart-pill" id="sidebarCartCount">{{ $cartCount }}</span>
                @endif
            </a>
            <a href="{{ route('pesanan') }}" class="nav-item-link active">
                <i class="bi bi-receipt"></i>
                <span>Pesanan Saya</span>
            </a>
            <a href="{{ route('profil') }}" class="nav-item-link">
                <i class="bi bi-person"></i>
                <span>Profil Akun</span>
            </a>
        </nav>

        <div class="nav-logout mt-auto">
            <button type="button" class="btn btn-outline-danger w-100 btn-sm rounded-pill py-2" data-bs-toggle="modal" data-bs-target="#logoutModal">
                <i class="bi bi-box-arrow-right me-1"></i> Keluar
            </button>
        </div>
    </aside>

    <!-- WRAPPER UTAMA KONTEN PESANAN -->
    <div class="main-wrapper">
        <header class="top-header">
            <div>
                <h1 class="h5 fw-bold mb-0 text-dark">Riwayat &amp; Status Pemesanan Pelanggan</h1>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="badge-transaksi-total" id="badgeTotalTransaksi">{{ count($pesanans ?? []) }} Transaksi</div>
                <div class="d-flex align-items-center gap-2 fw-semibold small text-dark">
                    <i class="bi bi-person-circle fs-5" style="color: var(--primary-terracotta);"></i>
                    <span>{{ Auth::check() ? Auth::user()->name : 'Pelanggan SYE_LAD' }}</span>
                </div>
            </div>
        </header>

        <main class="content-body">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 small" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="status-tabs">
                <button type="button" class="btn-status-tab active" id="tab-semua" onclick="pilihTab('semua')">Semua (2)</button>
                <button type="button" class="btn-status-tab" id="tab-berlangsung" onclick="pilihTab('berlangsung')">Berlangsung (1)</button>
                <button type="button" class="btn-status-tab" id="tab-selesai" onclick="pilihTab('selesai')">Selesai (1)</button>
            </div>

            <div id="daftarPesananContainer"></div>
        </main>
    </div>

    <!-- MODAL LACAK PESANAN -->
    <div class="modal fade" id="modalLacakPesanan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 18px; border: 2px solid #E0B8BC;">
                <div class="modal-header border-0 pb-1">
                    <h5 class="modal-title fw-bold" id="lacakKodePesanan" style="color: #A34E54;">Lacak Pesanan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="small text-muted mb-3" id="lacakDetailSingkat"></div>
                    <div class="p-3 rounded-3 mb-3" style="background-color: #FFF5F6;">
                        <div class="fw-bold small mb-2 text-dark">Tahapan Pemrosesan Pesanan:</div>
                        <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                            <li><i class="bi bi-check-circle-fill text-success me-1"></i> Pesanan diterima &amp; pembayaran QRIS dikonfirmasi</li>
                            <li><i class="bi bi-check-circle-fill text-success me-1"></i> <strong id="lacakStatusTerkini">Sedang Diproses Dapur</strong></li>
                            <li><i class="bi bi-clock text-secondary me-1"></i> Pengantaran kurir UMKM SYE_LAD ke alamat tujuan</li>
                        </ul>
                    </div>
                    <div id="areaKonfirmasiTerima" class="text-end">
                        <button type="button" class="btn btn-success btn-sm rounded-pill px-3 fw-semibold" id="btnKonfirmasiSelesai">
                            Pesanan Diterima (Selesai)
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL NOTA PESANAN (POPUP DI LAYAR BROWSER NORMAL) -->
    <div class="modal fade" id="modalNotaPesanan" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 18px; border: 2px solid #E0B8BC;">
                <div class="modal-header border-0 pb-1">
                    <h5 class="modal-title fw-bold" style="color: #A34E54;">Nota Transaksi SYE_LAD</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body small" id="isiNotaPesanan"></div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light btn-sm rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-action-order rounded-pill px-3" onclick="cetakNota()">Cetak / Simpan Nota</button>
                </div>
            </div>
        </div>
    </div>

    <!-- AREA STRUK NOTA TRANSAKSI TERISOLASI KHUSUS PRINT / PDF -->
    <div id="areaCetakNota"></div>

    @include('partials.logout-modal')

    <!-- TOAST NOTIFIKASI -->
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1080;">
        <div id="toastPesanan" class="toast align-items-center text-white border-0" style="background-color: #A34E54;" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body small" id="toastPesananText">Status diperbarui.</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>

    @php
        $pesananDataList = [];
        if (!empty($pesanans) && count($pesanans) > 0) {
            foreach ($pesanans as $p) {
                $isSelesai = in_array(strtolower($p->status_pesanan), ['selesai', 'selesai diterima']);
                $itemsRingkas = [];
                $itemsUlang = [];
                
                $details = $p->detailPesanans ?? $p->detailPesanan ?? [];
                foreach ($details as $d) {
                    $namaMenu = $d->menu->nama_menu ?? 'Salad Buah Segar';
                    if (!empty($d->varian_ukuran)) {
                        $namaMenu .= ' (' . $d->varian_ukuran . ')';
                    }
                    $itemsRingkas[] = $namaMenu . ' x' . $d->jumlah;
                    $itemsUlang[] = [
                        'nama' => $namaMenu,
                        'harga' => $d->subtotal ? ($d->subtotal / max(1, $d->jumlah)) : ($d->menu->harga ?? 20000),
                        'qty' => $d->jumlah
                    ];
                }
                
                $tglFormatted = $p->tgl_pesanan ? $p->tgl_pesanan->format('d M Y, H:i') . ' WIB' : now()->format('d M Y, H:i') . ' WIB';
                $statusBayar = $p->pembayaranQris->status_bayar ?? 'QRIS Terverifikasi';
                $alamatKirim = $p->alamat_kirim ?: (Auth::user()->alamat ?: 'Jl. Merdeka No. 45, Pontianak');
                $meta = 'Metode: QRIS (' . $statusBayar . ') | Alamat: ' . $alamatKirim;
                $kodeTransaksi = 'SYE-' . ($p->tgl_pesanan ? $p->tgl_pesanan->format('Ymd') : date('Ymd')) . '-' . str_pad($p->id, 3, '0', STR_PAD_LEFT);

                $pesananDataList[] = [
                    'dbId' => $p->id,
                    'id' => $kodeTransaksi,
                    'tanggal' => $tglFormatted,
                    'grup' => $isSelesai ? 'selesai' : 'berlangsung',
                    'statusLabel' => 'Status: ' . $p->status_pesanan,
                    'itemRingkas' => implode(', ', $itemsRingkas) ?: 'Salad Buah Spesial SYE_LAD',
                    'metaInfo' => $meta,
                    'total' => (int) $p->total_bayar,
                    'icon' => $isSelesai ? 'bi-basket2-heart' : 'bi-basket2-fill',
                    'itemsUlang' => $itemsUlang
                ];
            }
        }
    @endphp

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let dbPesanan = @json($pesananDataList);
        let defaultDemoPesanan = [
            {
                dbId: 1,
                id: 'SYE-20261118-001',
                tanggal: '18 Nov 2026, 10:30 WIB',
                grup: 'berlangsung',
                statusLabel: 'Status: Sedang Diproses Dapur',
                itemRingkas: 'Salad Buah Saus Keju (Medium 350ml x 2), Stuff Roti (x 1)',
                metaInfo: 'Metode: QRIS Lunas | Alamat: Jl. Merdeka No. 45, Pontianak',
                total: 54000,
                icon: 'bi-basket2-fill',
                itemsUlang: [
                    { nama: 'Salad Buah Saus Keju (Medium 350ml)', harga: 20000, qty: 2 },
                    { nama: 'Stuff Roti Keju Lumer', harga: 14000, qty: 1 }
                ]
            },
            {
                dbId: 2,
                id: 'SYE-20261110-042',
                tanggal: '10 Nov 2026, 14:15 WIB',
                grup: 'selesai',
                statusLabel: 'Status: Selesai Diterima',
                itemRingkas: 'Salad Buah Mix Berry (Large 500ml x 1)',
                metaInfo: 'Metode: QRIS Terverifikasi | Alamat: Jl. Merdeka No. 45, Pontianak | Diantar Kurir UMKM',
                total: 28000,
                icon: 'bi-basket2-heart',
                itemsUlang: [
                    { nama: 'Salad Buah Mix Berry (Large 500ml)', harga: 28000, qty: 1 }
                ]
            }
        ];

        let dataPesanan = Array.isArray(dbPesanan) ? dbPesanan : [];

        let tabAktif = 'semua';
        let pesananAktif = null;

        function formatRupiah(angka) {
            return 'Rp' + Number(angka || 0).toLocaleString('id-ID');
        }

        function parseMetaInfo(metaInfo) {
            let metode = 'QRIS (Terverifikasi)';
            let pengiriman = 'Diantar Kurir UMKM';
            let alamat = 'Jl. Merdeka No. 45, Pontianak';
            
            if (metaInfo) {
                const parts = metaInfo.split('|').map(s => s.trim());
                parts.forEach(part => {
                    if (part.toLowerCase().startsWith('metode:')) {
                        metode = part.replace(/^metode:\s*/i, '').trim();
                    } else if (part.toLowerCase().startsWith('alamat:')) {
                        alamat = part.replace(/^alamat:\s*/i, '').trim();
                        pengiriman = 'Diantar Kurir ke Alamat Pelanggan';
                    } else if (part.toLowerCase().includes('kurir') || part.toLowerCase().includes('ambil')) {
                        pengiriman = part;
                    }
                });
            }
            return { metode, pengiriman, alamat };
        }

        // FUNGSI GENERATE STRUK NOTA THERMAL SEPERTI FOTO KEDUA
        function renderNotaCetakHtml(p, namaPelanggan) {
            const meta = parseMetaInfo(p.metaInfo);
            const items = (p.itemsUlang && p.itemsUlang.length > 0) ? p.itemsUlang : [
                { nama: p.itemRingkas, harga: p.total, qty: 1 }
            ];

            let itemsHtml = '';
            let subtotalCalc = 0;

            items.forEach((item) => {
                const qty = item.qty || 1;
                const harga = item.harga || 0;
                const sub = harga * qty;
                subtotalCalc += sub;

                let namaMenu = item.nama;
                let varianCup = '';
                const match = item.nama.match(/\((.*?)\)/);
                if (match) {
                    varianCup = match[1];
                    namaMenu = item.nama.replace(/\(.*?\)/, '').trim();
                }

                itemsHtml += `
                    <div class="struk-item-row">
                        <div class="struk-item-info">
                            <div class="struk-item-name">${namaMenu} x${qty}</div>
                            ${varianCup ? `<div class="struk-item-sub">Varian: ${varianCup}</div>` : ''}
                        </div>
                        <div class="struk-item-price">${formatRupiah(sub)}</div>
                    </div>
                `;
            });

            const totalFix = p.total || subtotalCalc;
            const statusText = p.statusLabel ? p.statusLabel.replace('Status: ', '').trim() : 'Selesai Diterima';

            return `
                <!-- LOGO & STORE HEADER (ALAMAT ASLI TRANSAKSI) -->
                <div class="struk-logo-wrap">
                    <img src="{{ asset('images/logo.png') }}" onerror="this.src='https://placehold.co/80x80/B85C5C/ffffff?text=SYE_LAD'" alt="Logo SYE_LAD" class="struk-logo">
                </div>
                <div class="struk-store-name">SYE_LAD</div>
                <div class="struk-store-loc">${meta.alamat}</div>
                <div class="struk-order-type">Pesanan Online / Kurir UMKM / ${statusText}</div>

                <div class="struk-dashed-line"></div>

                <!-- TRANSACTION METADATA (DATE, CASHIER, TRX ID, CUSTOMER NAME) -->
                <div class="struk-meta-row">
                    <div class="struk-meta-col-left">
                        <div class="struk-meta-label">Date</div>
                        <div class="struk-meta-val">${p.tanggal}</div>
                    </div>
                    <div class="struk-meta-col-right">
                        <div class="struk-meta-label">Cashier</div>
                        <div class="struk-meta-val">SYE_LAD Official</div>
                    </div>
                </div>

                <div class="struk-meta-row">
                    <div class="struk-meta-col-left">
                        <div class="struk-meta-label">Trx ID</div>
                        <div class="struk-meta-val">#${p.id}</div>
                    </div>
                    <div class="struk-meta-col-right">
                        <div class="struk-meta-label">Customer name</div>
                        <div class="struk-meta-val">${namaPelanggan}</div>
                    </div>
                </div>

                <div class="struk-dashed-line"></div>

                <!-- ITEM LIST -->
                ${itemsHtml}

                <div class="struk-dashed-line"></div>

                <!-- PAYMENT DETAILS -->
                <div class="struk-section-title">Payment Details</div>
                <div class="struk-calc-row">
                    <span>Subtotal</span>
                    <span>${formatRupiah(subtotalCalc)}</span>
                </div>
                <div class="struk-calc-row">
                    <span>Ongkos Kirim (Kurir UMKM)</span>
                    <span>Rp0</span>
                </div>
                <div class="struk-total-row">
                    <span>Total</span>
                    <span>${formatRupiah(totalFix)}</span>
                </div>

                <div class="struk-dashed-line"></div>

                <!-- PAYMENT METHOD (BERAKHIR DI SINI SESUAI FOTO KEDUA) -->
                <div class="struk-section-title">Payment Method</div>
                <div class="struk-calc-row">
                    <span>${meta.metode || 'QRIS (Terverifikasi)'}</span>
                    <span>${formatRupiah(totalFix)}</span>
                </div>
                <div class="struk-calc-row">
                    <span>Changes</span>
                    <span>Rp0</span>
                </div>
            `;
        }

        function bukaNota(idPesanan) {
            const p = dataPesanan.find(item => item.id === idPesanan);
            if (!p) return;
            pesananAktif = p;

            const namaPelanggan = @json(Auth::check() ? Auth::user()->name : 'Pelanggan SYE_LAD');

            // Tampilan di popup modal normal layar browser (Tetap 100% konsisten)
            document.getElementById('isiNotaPesanan').innerHTML = `
                <div class="mb-2"><strong>No. Transaksi:</strong> #${p.id}</div>
                <div class="mb-2"><strong>Tanggal:</strong> ${p.tanggal}</div>
                <div class="mb-2"><strong>Nama Pelanggan:</strong> ${namaPelanggan}</div>
                <div class="mb-2"><strong>Item Pesanan:</strong> ${p.itemRingkas}</div>
                <div class="mb-2"><strong>Keterangan:</strong> ${p.metaInfo}</div>
                <hr>
                <div class="d-flex justify-content-between fw-bold fs-6" style="color: #A34E54;">
                    <span>Total Pembayaran</span>
                    <span>${formatRupiah(p.total)}</span>
                </div>
            `;

            // Siapkan preview area struk cetak
            document.getElementById('areaCetakNota').innerHTML = renderNotaCetakHtml(p, namaPelanggan);

            new bootstrap.Modal(document.getElementById('modalNotaPesanan')).show();
        }

        function cetakNota() {
            if (!pesananAktif) {
                window.print();
                return;
            }

            const namaPelanggan = @json(Auth::check() ? Auth::user()->name : 'Pelanggan SYE_LAD');
            const htmlNotaIsi = renderNotaCetakHtml(pesananAktif, namaPelanggan);
            document.getElementById('areaCetakNota').innerHTML = htmlNotaIsi;

            try {
                let printFrame = document.getElementById('iframeCetakNota');
                if (!printFrame) {
                    printFrame = document.createElement('iframe');
                    printFrame.id = 'iframeCetakNota';
                    printFrame.style.position = 'fixed';
                    printFrame.style.right = '0';
                    printFrame.style.bottom = '0';
                    printFrame.style.width = '0';
                    printFrame.style.height = '0';
                    printFrame.style.border = '0';
                    printFrame.style.visibility = 'hidden';
                    document.body.appendChild(printFrame);
                }

                const cssPrint = `
                    * { box-sizing: border-box; }
                    @page { size: auto; margin: 10mm; }
                    body {
                        font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
                        margin: 0;
                        padding: 0;
                        background: #ffffff;
                        color: #1a1a1a;
                        -webkit-print-color-adjust: exact !important;
                        print-color-adjust: exact !important;
                    }
                    .struk-paper {
                        width: 100%;
                        max-width: 380px;
                        margin: 0 auto;
                        padding: 20px 16px 28px;
                        background: #ffffff;
                    }
                    .struk-logo-wrap {
                        text-align: center;
                        margin-bottom: 8px;
                    }
                    .struk-logo {
                        width: 48px;
                        height: 48px;
                        border-radius: 50%;
                        object-fit: contain;
                        background-color: #FFF5F6;
                        padding: 2px;
                    }
                    .struk-store-name {
                        font-size: 18px;
                        font-weight: 800;
                        text-align: center;
                        color: #111111;
                        letter-spacing: 0.3px;
                        margin-bottom: 3px;
                    }
                    .struk-store-loc {
                        font-size: 12px;
                        color: #555555;
                        text-align: center;
                        margin-bottom: 8px;
                    }
                    .struk-order-type {
                        font-size: 12.5px;
                        font-weight: 700;
                        color: #222222;
                        text-align: center;
                        margin-bottom: 12px;
                    }
                    .struk-dashed-line {
                        border-top: 1px dashed #cccccc;
                        margin: 12px 0;
                    }
                    .struk-meta-row {
                        display: flex;
                        justify-content: space-between;
                        align-items: flex-start;
                        margin-bottom: 8px;
                    }
                    .struk-meta-col-left {
                        text-align: left;
                    }
                    .struk-meta-col-right {
                        text-align: right;
                    }
                    .struk-meta-label {
                        font-size: 11px;
                        color: #777777;
                        margin-bottom: 2px;
                    }
                    .struk-meta-val {
                        font-size: 12.5px;
                        font-weight: 700;
                        color: #111111;
                    }
                    .struk-item-row {
                        display: flex;
                        justify-content: space-between;
                        align-items: flex-start;
                        margin-bottom: 8px;
                    }
                    .struk-item-info {
                        text-align: left;
                        max-width: 72%;
                    }
                    .struk-item-name {
                        font-size: 12.5px;
                        font-weight: 600;
                        color: #1a1a1a;
                        line-height: 1.3;
                    }
                    .struk-item-sub {
                        font-size: 11px;
                        color: #777777;
                        margin-top: 2px;
                    }
                    .struk-item-price {
                        font-size: 12.5px;
                        font-weight: 600;
                        color: #1a1a1a;
                        text-align: right;
                        white-space: nowrap;
                    }
                    .struk-section-title {
                        font-size: 12.5px;
                        font-weight: 800;
                        color: #111111;
                        margin-bottom: 8px;
                    }
                    .struk-calc-row {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        font-size: 12px;
                        color: #333333;
                        margin-bottom: 6px;
                    }
                    .struk-total-row {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        font-size: 15px;
                        font-weight: 800;
                        color: #111111;
                        margin-top: 6px;
                    }
                `;

                const doc = printFrame.contentWindow.document;
                doc.open();
                doc.write(`
                    <!DOCTYPE html>
                    <html>
                    <head>
                        <meta charset="utf-8">
                        <title>Struk Nota Transaksi - SYE_LAD</title>
                        <style>${cssPrint}</style>
                    </head>
                    <body>
                        <div class="struk-paper">
                            ${htmlNotaIsi}
                        </div>
                    </body>
                    </html>
                `);
                doc.close();

                setTimeout(function() {
                    printFrame.contentWindow.focus();
                    printFrame.contentWindow.print();
                }, 300);
            } catch (e) {
                window.print();
            }
        }

        function pilihTab(tab) {
            tabAktif = tab;
            document.querySelectorAll('.btn-status-tab').forEach(btn => btn.classList.remove('active'));
            document.getElementById('tab-' + tab).classList.add('active');
            renderPesanan();
        }

        function perbaruiCounterTab() {
            const totalSemua = dataPesanan.length;
            const totalBerlangsung = dataPesanan.filter(p => p.grup === 'berlangsung').length;
            const totalSelesai = dataPesanan.filter(p => p.grup === 'selesai').length;

            document.getElementById('badgeTotalTransaksi').innerText = `${totalSemua} Transaksi`;
            document.getElementById('tab-semua').innerText = `Semua (${totalSemua})`;
            document.getElementById('tab-berlangsung').innerText = `Berlangsung (${totalBerlangsung})`;
            document.getElementById('tab-selesai').innerText = `Selesai (${totalSelesai})`;
        }

        function renderPesanan() {
            perbaruiCounterTab();
            const container = document.getElementById('daftarPesananContainer');
            const list = dataPesanan.filter(p => tabAktif === 'semua' || p.grup === tabAktif);

            if (list.length === 0) {
                container.innerHTML = `<div class="order-card text-center text-muted py-4">Tidak ada pesanan pada kategori status ini.</div>`;
                return;
            }

            container.innerHTML = list.map(p => {
                const badgeClass = p.grup === 'selesai' ? 'status-badge-selesai' : 'status-badge-proses';
                const tombolAksi = p.grup === 'selesai'
                    ? `
                        <button type="button" class="btn-outline-nota me-1" onclick="bukaNota('${p.id}')">Unduh Nota</button>
                        <button type="button" class="btn-action-order" onclick="pesanLagi('${p.id}')">Pesan Lagi</button>
                      `
                    : `
                        <button type="button" class="btn-action-order" onclick="bukaLacak('${p.id}')">Lacak Pesanan</button>
                      `;

                return `
                    <div class="order-card">
                        <div class="order-top-row">
                            <div>
                                <span class="order-code">Pesanan #${p.id}</span>
                                <span class="order-date">${p.tanggal}</span>
                            </div>
                            <span class="${badgeClass}">${p.statusLabel}</span>
                        </div>

                        <div class="order-main-row">
                            <div class="d-flex align-items-center gap-3">
                                <div class="order-thumb"><i class="bi ${p.icon}"></i></div>
                                <div>
                                    <div class="order-items-title">${p.itemRingkas}</div>
                                    <div class="order-meta">${p.metaInfo}</div>
                                </div>
                            </div>

                            <div class="order-right-box">
                                <div class="order-total-price">${formatRupiah(p.total)}</div>
                                <div>${tombolAksi}</div>
                            </div>
                        </div>
                    </div>`;
            }).join('');
        }

        function bukaLacak(idPesanan) {
            const p = dataPesanan.find(item => item.id === idPesanan);
            if (!p) return;

            document.getElementById('lacakKodePesanan').innerText = 'Lacak Pesanan #' + p.id;
            document.getElementById('lacakDetailSingkat').innerText = `${p.itemRingkas} — ${formatRupiah(p.total)}`;
            document.getElementById('lacakStatusTerkini').innerText = p.statusLabel.replace('Status: ', '');

            const btnSelesai = document.getElementById('btnKonfirmasiSelesai');
            if (p.grup === 'berlangsung') {
                document.getElementById('areaKonfirmasiTerima').style.display = 'block';
                btnSelesai.onclick = function () {
                    p.grup = 'selesai';
                    p.statusLabel = 'Status: Selesai Diterima';

                    if (p.dbId) {
                        fetch(`/pesanan-saya/${p.dbId}/selesai`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            }
                        }).catch(err => console.log('Update status pesanan:', err));
                    }

                    bootstrap.Modal.getInstance(document.getElementById('modalLacakPesanan')).hide();
                    renderPesanan();
                    tampilkanToast(`Pesanan #${p.id} telah dikonfirmasi selesai.`);
                };
            } else {
                document.getElementById('areaKonfirmasiTerima').style.display = 'none';
            }

            new bootstrap.Modal(document.getElementById('modalLacakPesanan')).show();
        }

        function pesanLagi(idPesanan) {
            const p = dataPesanan.find(item => item.id === idPesanan);
            if (!p || !p.itemsUlang) return;

            let keranjang = JSON.parse(localStorage.getItem('syelad_cart')) || [];
            p.itemsUlang.forEach(itemBaru => {
                const idx = keranjang.findIndex(k => k.nama === itemBaru.nama);
                if (idx > -1) {
                    keranjang[idx].qty += itemBaru.qty;
                } else {
                    keranjang.push({ nama: itemBaru.nama, harga: itemBaru.harga, qty: itemBaru.qty });
                }
            });

            localStorage.setItem('syelad_cart', JSON.stringify(keranjang));
            perbaruiBadgeKeranjang();
            tampilkanToast(`Item dari Pesanan #${p.id} ditambahkan kembali ke Keranjang!`);
        }

        function perbaruiBadgeKeranjang() {
            // Badge keranjang disinkronkan dari database melalui controller
        }

        function tampilkanToast(pesan) {
            document.getElementById('toastPesananText').innerText = pesan;
            new bootstrap.Toast(document.getElementById('toastPesanan')).show();
        }

        document.addEventListener('DOMContentLoaded', function () {
            renderPesanan();
            perbaruiBadgeKeranjang();
        });
    </script>
</body>
</html>
