@extends('layouts.admin')

@section('title', 'Pratinjau Katalog Menu')
@section('page-title', 'Pratinjau Katalog Menu')
@section('page-subtitle', 'Simulasi tampilan katalog menu pelanggan tanpa keluar dari panel Administrator')

@push('styles')
<style>
    .preview-banner-card {
        background-color: #ffffff;
        border-radius: 16px;
        padding: 20px 24px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(163, 78, 84, 0.14);
        margin-bottom: 20px;
    }

    .filter-pill-btn {
        border: 1px solid #E2C0C4;
        background-color: #ffffff;
        color: #444444;
        border-radius: 999px;
        padding: 6px 16px;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: 0.2s;
        cursor: pointer;
    }

    .filter-pill-btn.active,
    .filter-pill-btn:hover {
        background-color: #A34E54;
        border-color: #A34E54;
        color: #ffffff;
    }

    .catalog-preview-card {
        background-color: #ffffff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(163, 78, 84, 0.12);
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .catalog-thumb-wrap {
        position: relative;
        height: 175px;
        background-color: #F7EBEB;
        overflow: hidden;
    }

    .catalog-thumb-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .catalog-cat-badge {
        position: absolute;
        top: 10px;
        left: 10px;
        background-color: #ffffff;
        color: #A34E54;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 999px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }

    .catalog-stok-badge {
        position: absolute;
        bottom: 10px;
        right: 10px;
        background-color: #198754;
        color: #ffffff;
        font-size: 11px;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 999px;
    }

    .cup-size-pill {
        font-size: 10.5px;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 6px;
        background-color: #FBF3F4;
        color: #6E3B40;
        border: 1px solid #EAD0D3;
    }
</style>
@endpush

@section('top-actions')
    <a href="{{ route('admin.produk') }}" class="btn-terracotta d-inline-flex align-items-center gap-2">
        <i class="bi bi-box-seam"></i>
        <span>Buka Kelola Menu</span>
    </a>
@endsection

@section('content')
    @php
        $daftarMenu = $menus ?? ($produks ?? collect());
        $kategoriAktif = request('kategori', request('kategori_id', 'semua'));
        $kataKunci = request('q', '');

        // Jaga-jaga jika variabel $menus dikirim tanpa filter dari controller
        if ($kategoriAktif && !in_array(strtolower($kategoriAktif), ['semua', 'semua menu', 'all'])) {
            $daftarMenu = $daftarMenu->filter(function ($item) use ($kategoriAktif) {
                $namaKat = $item->kategori->nama_kategori ?? ($item->kategori ?? '');
                $katId = $item->kategori_id ?? '';
                if (is_numeric($kategoriAktif)) {
                    return $katId == $kategoriAktif;
                }
                return strcasecmp(trim($namaKat), trim($kategoriAktif)) === 0;
            });
        }

        if ($kataKunci) {
            $daftarMenu = $daftarMenu->filter(function ($item) use ($kataKunci) {
                $nama = $item->nama_menu ?? ($item->nama ?? '');
                $desk = $item->deskripsi ?? '';
                return stripos($nama, $kataKunci) !== false || stripos($desk, $kataKunci) !== false;
            });
        }
    @endphp

    <!-- BANNER MODE PRATINJAU -->
    <div class="preview-banner-card">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                    <h2 class="h6 fw-bold mb-0 text-dark">Mode Pratinjau Katalog Admin</h2>
                    <span class="badge rounded-pill bg-danger text-white" style="font-size: 11px;">Simulasi Pelanggan</span>
                </div>
                <p class="text-muted small mb-3">
                    Anda sedang melihat visualisasi kartu menu persis seperti yang tampil pada katalog beranda pembeli. Sidebar dan kontrol administrator tetap aktif.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.produk') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
                        <i class="bi bi-pencil-square me-1"></i> Edit Data Menu
                    </a>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-semibold">
                        <i class="bi bi-speedometer2 me-1"></i> Kembali ke Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- FILTER KATEGORI & PENCARIAN -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div class="d-flex flex-wrap align-items-center gap-2" id="kategoriPillGroup">
            <a href="{{ route('admin.pratinjau', ['kategori' => 'semua', 'q' => $kataKunci]) }}"
               class="filter-pill-btn {{ in_array(strtolower($kategoriAktif), ['semua', 'semua menu', 'all']) ? 'active' : '' }}"
               data-kategori="semua">
                <i class="bi bi-grid-fill"></i>
                <span>Semua Menu</span>
            </a>
            <a href="{{ route('admin.pratinjau', ['kategori' => 'Salad Buah', 'q' => $kataKunci]) }}"
               class="filter-pill-btn {{ strcasecmp($kategoriAktif, 'Salad Buah') === 0 ? 'active' : '' }}"
               data-kategori="Salad Buah">
                <i class="bi bi-basket2-fill"></i>
                <span>Salad Buah</span>
            </a>
            <a href="{{ route('admin.pratinjau', ['kategori' => 'Dessert', 'q' => $kataKunci]) }}"
               class="filter-pill-btn {{ strcasecmp($kategoriAktif, 'Dessert') === 0 ? 'active' : '' }}"
               data-kategori="Dessert">
                <i class="bi bi-cake2-fill"></i>
                <span>Dessert</span>
            </a>
            <a href="{{ route('admin.pratinjau', ['kategori' => 'Cemilan', 'q' => $kataKunci]) }}"
               class="filter-pill-btn {{ strcasecmp($kategoriAktif, 'Cemilan') === 0 ? 'active' : '' }}"
               data-kategori="Cemilan">
                <i class="bi bi-fire"></i>
                <span>Cemilan</span>
            </a>
        </div>

        <form action="{{ route('admin.pratinjau') }}" method="GET" class="d-flex align-items-center gap-2">
            @if(!in_array(strtolower($kategoriAktif), ['semua', 'semua menu', 'all']))
                <input type="hidden" name="kategori" value="{{ $kategoriAktif }}" id="inputKategoriHidden">
            @endif
            <div class="input-group input-group-sm" style="width: 250px;">
                <span class="input-group-text bg-white border-end-0 rounded-start-pill">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input type="text" name="q" class="form-control border-start-0" placeholder="Cari sajian menu..." value="{{ $kataKunci }}">
            </div>
            <button type="submit" class="btn-terracotta btn-sm px-3">Cari</button>
            @if($kataKunci || !in_array(strtolower($kategoriAktif), ['semua', 'semua menu', 'all']))
                <a href="{{ route('admin.pratinjau') }}" class="btn btn-light border btn-sm rounded-pill px-2.5" title="Reset Filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            @endif
        </form>
    </div>

    <!-- GRID KARTU PRODUK -->
    <div class="row g-3" id="catalogGrid">
        @forelse($daftarMenu as $menu)
            @php
                $namaMenu = $menu->nama_menu ?? ($menu->nama ?? 'Menu SYE_LAD');
                $namaKategori = $menu->kategori->nama_kategori ?? ($menu->kategori ?? 'Salad Buah');
                $deskripsiMenu = $menu->deskripsi ?? 'Sajian segar pilihan UMKM SYE_LAD.';
                $stokMenu = $menu->stok ?? 20;
                $hargaMenu = $menu->harga ?? ($menu->harga_medium ?? 15000);
                $fotoMenu = $menu->foto_url ?? (!empty($menu->foto) ? asset('storage/' . $menu->foto) : asset('images/logo.png'));
            @endphp
            <div class="col-12 col-sm-6 col-lg-3 menu-card-item" data-category="{{ $namaKategori }}">
                <div class="catalog-preview-card">
                    <div>
                        <div class="catalog-thumb-wrap">
                            <img src="{{ $fotoMenu }}"
                                 onerror="this.src='https://placehold.co/400x240/F7EBEB/A34E54?text=SYE_LAD'"
                                 alt="{{ $namaMenu }}">
                            <span class="catalog-cat-badge">{{ $namaKategori }}</span>
                            <span class="catalog-stok-badge">
                                <i class="bi bi-check-circle-fill me-1"></i>{{ $stokMenu }} porsi
                            </span>
                        </div>

                        <div class="p-3 pb-2">
                            <div class="fw-bold text-dark small mb-1">{{ $namaMenu }}</div>
                            <p class="text-muted mb-2" style="font-size: 11.5px; line-height: 1.4;">
                                {{ \Illuminate\Support\Str::limit($deskripsiMenu, 78) }}
                            </p>
                            <div class="d-flex flex-wrap gap-1 mb-2">
                                <span class="cup-size-pill">Small 200ml</span>
                                <span class="cup-size-pill">Medium 350ml</span>
                                <span class="cup-size-pill">Large 500ml</span>
                            </div>
                        </div>
                    </div>

                    <div class="px-3 pb-3 pt-2 border-top d-flex align-items-end justify-content-between" style="border-color: #F3E5E7 !important;">
                        <div>
                            <div class="text-muted" style="font-size: 10px;">Harga Dasar (Medium):</div>
                            <div class="fw-bold" style="color: #A34E54; font-size: 14px;">
                                Rp {{ number_format($hargaMenu, 0, ',', '.') }}
                            </div>
                        </div>
                        <span class="text-muted fw-semibold" style="font-size: 11px;">ID: #{{ $menu->id ?? '' }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="preview-banner-card text-center py-5 text-muted small mb-0">
                    <i class="bi bi-inbox fs-2 d-block mb-2 text-muted"></i>
                    Belum ada menu yang cocok dengan filter kategori <strong>{{ $kategoriAktif !== 'semua' ? $kategoriAktif : '' }}</strong>.
                </div>
            </div>
        @endforelse
    </div>
@endsection
