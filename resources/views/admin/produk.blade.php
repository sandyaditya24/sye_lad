@extends('layouts.admin')

@section('title', 'Kelola Menu Produk')
@section('page-title', 'Kelola Menu Produk')
@section('page-subtitle', 'Manajemen data katalog kuliner salad buah, dessert box, dan cemilan UMKM SYE_LAD')

@section('top-actions')
    <button type="button" class="btn btn-terracotta d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalTambahMenu">
        <i class="bi bi-plus-circle"></i>
        <span>Tambah Menu Baru</span>
    </button>
@endsection

@section('content')
    <div class="admin-card">
        <!-- FILTER KATEGORI, PENCARIAN & TOTAL -->
        <form action="{{ route('admin.produk') }}" method="GET" class="row g-3 align-items-center mb-4">
            <div class="col-12 col-md-4 col-lg-3">
                <label class="form-label small fw-bold text-muted mb-1">Filter Kategori</label>
                <select name="kategori_id" class="form-select rounded-pill px-3" onchange="this.form.submit()">
                    <option value="">-- Semua Kategori Menu --</option>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-12 col-md-5 col-lg-5">
                <label class="form-label small fw-bold text-muted mb-1">Pencarian Nama Menu</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 rounded-start-pill ps-3">
                        <i class="bi bi-search text-muted"></i>
                    </span>
                    <input type="text" name="q" class="form-control border-start-0 border-end-0" placeholder="Ketik nama menu..." value="{{ request('q') }}">
                    <button type="submit" class="btn btn-terracotta rounded-end-pill px-3">
                        Cari
                    </button>
                </div>
            </div>

            <div class="col-12 col-md-3 col-lg-4 text-md-end mt-md-4">
                <span class="badge bg-light text-dark border px-3 py-2 rounded-pill small">
                    <i class="bi bi-box-seam me-1 text-danger"></i>
                    Total Terdaftar: <strong>{{ $menus->total() }}</strong> Menu
                </span>
            </div>
        </form>

        <!-- TABEL DATA PRODUK MENU ADMIN -->
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 80px;">Foto</th>
                        <th>Nama Menu Produk & Deskripsi</th>
                        <th>Kategori</th>
                        <th>Harga Dasar (Medium)</th>
                        <th>Ketersediaan Stok</th>
                        <th class="text-center" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($menus as $menu)
                        <tr>
                            <td class="ps-3">
                                @php
                                    $fotoSrc = $menu->foto_url;
                                @endphp
                                <img src="{{ $fotoSrc }}" 
                                     alt="{{ $menu->nama_menu }}" 
                                     class="rounded-3 shadow-sm" 
                                     style="width: 60px; height: 60px; object-fit: cover;"
                                     onerror="this.src='{{ asset('images/logo.png') }}'">
                            </td>
                            <td>
                                <div class="fw-bold text-dark fs-6">{{ $menu->nama_menu }}</div>
                                <div class="text-muted small" style="max-width: 320px; line-height: 1.3;">
                                    {{ Str::limit($menu->deskripsi, 80) ?: 'Sajian menu kuliner higienis dan segar khas UMKM SYE_LAD.' }}
                                </div>
                            </td>
                            <td>
                                @php
                                    $namaKat = $menu->kategori->nama_kategori ?? 'Umum';
                                    $badgeKat = match($namaKat) {
                                        'Salad Buah' => 'bg-danger-subtle text-danger border-danger-subtle',
                                        'Dessert'    => 'bg-purple-subtle text-primary border-primary-subtle',
                                        'Cemilan'    => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                                        default      => 'bg-light text-dark'
                                    };
                                @endphp
                                <span class="badge {{ $badgeKat }} border px-3 py-1.5 rounded-pill fw-semibold">
                                    {{ $namaKat }}
                                </span>
                            </td>
                            <td class="fw-bold fs-6" style="color: var(--primary-terracotta);">
                                Rp {{ number_format($menu->harga, 0, ',', '.') }}
                            </td>
                            <td>
                                @if($menu->stok > 15)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1.5 rounded-pill">
                                        <i class="bi bi-check-circle me-1"></i> Ready ({{ $menu->stok }} Porsi)
                                    </span>
                                @elseif($menu->stok > 0)
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-1.5 rounded-pill">
                                        <i class="bi bi-exclamation-triangle me-1"></i> Menipis ({{ $menu->stok }} Porsi)
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-1.5 rounded-pill">
                                        <i class="bi bi-x-circle me-1"></i> Stok Habis
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <!-- Tombol Edit Modal -->
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-primary rounded-circle p-2" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalEditMenu{{ $menu->id }}"
                                            title="Edit Menu Ini">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <!-- Tombol Hapus Modal -->
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-danger rounded-circle p-2" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalHapusMenu{{ $menu->id }}"
                                            title="Hapus Menu Ini">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>

                                <!-- MODAL EDIT MENU UNTUK ITEM INI -->
                                <div class="modal fade" id="modalEditMenu{{ $menu->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content text-start">
                                            <form action="{{ route('admin.produk.update', $menu->id) }}" method="POST" enctype="multipart/form-data" onsubmit="var b=this.querySelector('button[type=submit]');if(b){if(b.disabled)return false;b.disabled=true;}">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-bold" style="color: var(--primary-terracotta);">
                                                        <i class="bi bi-pencil-square me-2"></i> Perbarui Data Menu Produk
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="row g-3">
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold">Kategori Menu <span class="text-danger">*</span></label>
                                                            <select name="kategori_id" class="form-select" required>
                                                                @foreach($kategoris as $kategori)
                                                                    <option value="{{ $kategori->id }}" {{ (old('kategori_id', $menu->kategori_id) == $kategori->id) ? 'selected' : '' }}>
                                                                        {{ $kategori->nama_kategori }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold">Nama Menu Produk <span class="text-danger">*</span></label>
                                                            <input type="text" name="nama_menu" class="form-control" value="{{ old('nama_menu', $menu->nama_menu) }}" required>
                                                        </div>

                                                        <div class="col-12">
                                                            <label class="form-label small fw-bold">Deskripsi Sajian</label>
                                                            <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold">Harga Dasar (Rp) <span class="text-danger">*</span></label>
                                                            <input type="number" name="harga" class="form-control" min="0" step="500" value="{{ old('harga', $menu->harga) }}" required>
                                                            <small class="text-muted" style="font-size: 11px;">*Harga dasar standar ukuran Medium (350ml)</small>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label class="form-label small fw-bold">Ketersediaan Stok (Porsi) <span class="text-danger">*</span></label>
                                                            <input type="number" name="stok" class="form-control" min="0" value="{{ old('stok', $menu->stok) }}" required>
                                                        </div>

                                                        <div class="col-12">
                                                            <label class="form-label small fw-bold">Foto Menu Saat Ini</label>
                                                            <div class="d-flex align-items-center gap-3 mb-2 p-2 bg-light rounded-3">
                                                                <img src="{{ $fotoSrc }}" class="rounded-2" style="width: 70px; height: 70px; object-fit: cover;">
                                                                <small class="text-muted">Biarkan kosong jika tidak ingin mengganti foto produk.</small>
                                                            </div>
                                                            <label class="form-label small fw-bold">Unggah Foto Baru (Opsional)</label>
                                                            <input type="file" name="foto" class="form-control" accept="image/*">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-terracotta px-4">
                                                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <!-- MODAL HAPUS MENU UNTUK ITEM INI -->
                                <div class="modal fade" id="modalHapusMenu{{ $menu->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content text-start">
                                            <div class="modal-header bg-danger-subtle text-danger border-0">
                                                <h5 class="modal-title fw-bold">
                                                    <i class="bi bi-exclamation-triangle me-2"></i> Konfirmasi Hapus Menu
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body text-center py-4">
                                                <img src="{{ $fotoSrc }}" class="rounded-3 mb-3 shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
                                                <h6 class="fw-bold mb-1 text-dark">{{ $menu->nama_menu }}</h6>
                                                <p class="text-muted small mb-0">
                                                    Apakah Anda yakin ingin menghapus menu produk ini dari database? Menu ini tidak akan lagi tampil di katalog pembeli.
                                                </p>
                                            </div>
                                            <div class="modal-footer border-0 justify-content-center gap-2">
                                                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                                                <form action="{{ route('admin.produk.destroy', $menu->id) }}" method="POST" class="d-inline" onsubmit="var b=this.querySelector('button[type=submit]');if(b){if(b.disabled)return false;b.disabled=true;}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger rounded-pill px-4">
                                                        <i class="bi bi-trash3 me-1"></i> Ya, Hapus Menu
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary opacity-50"></i>
                                <span class="fw-semibold">Tidak ada menu produk yang sesuai.</span>
                                <p class="small text-muted mb-3">Coba ubah filter kategori atau kata kunci pencarian Anda.</p>
                                <button type="button" class="btn btn-terracotta btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalTambahMenu">
                                    <i class="bi bi-plus-circle me-1"></i> Tambah Menu Sekarang
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PAGINATION LINKS -->
        <div class="mt-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <small class="text-muted">Menampilkan {{ $menus->count() }} dari total {{ $menus->total() }} menu produk</small>
            <div>
                {{ $menus->withQueryString()->links() }}
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH MENU PRODUK BARU -->
    <div class="modal fade" id="modalTambahMenu" tabindex="-1" aria-labelledby="modalTambahMenuLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data" onsubmit="var b=this.querySelector('button[type=submit]');if(b){if(b.disabled)return false;b.disabled=true;}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold" id="modalTambahMenuLabel" style="color: var(--primary-terracotta);">
                            <i class="bi bi-plus-circle-fill me-2"></i> Tambah Menu Produk Baru
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Kategori Menu Produk <span class="text-danger">*</span></label>
                                <select name="kategori_id" class="form-select" required>
                                    <option value="" disabled selected>-- Pilih Kategori --</option>
                                    @foreach($kategoris as $kategori)
                                        <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                            {{ $kategori->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Nama Menu Produk <span class="text-danger">*</span></label>
                                <input type="text" name="nama_menu" class="form-control" placeholder="Contoh: Salad Buah Saus Keju Special" value="{{ old('nama_menu') }}" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-bold">Deskripsi Sajian</label>
                                <textarea name="deskripsi" class="form-control" rows="3" placeholder="Jelaskan isi potongan buah, saus, dan keunggulan sajian...">{{ old('deskripsi') }}</textarea>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Harga Dasar (Rp) <span class="text-danger">*</span></label>
                                <input type="number" name="harga" class="form-control" placeholder="20000" min="0" step="500" value="{{ old('harga') }}" required>
                                <small class="text-muted" style="font-size: 11px;">*Harga standar untuk cup ukuran Medium (350ml)</small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Jumlah Stok (Porsi) <span class="text-danger">*</span></label>
                                <input type="number" name="stok" class="form-control" placeholder="25" min="0" value="{{ old('stok', 20) }}" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-bold">Foto Menu Produk (JPG, PNG, JPEG, WebP maks 3MB)</label>
                                <input type="file" name="foto" class="form-control" accept="image/*">
                                <small class="text-muted" style="font-size: 11px;">Disarankan foto dengan rasio 1:1 atau resolusi minimal 500x500px.</small>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-terracotta px-4">
                            <i class="bi bi-save me-1"></i> Simpan Menu Produk
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
