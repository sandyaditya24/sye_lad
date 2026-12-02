@extends('layouts.admin')

@section('title', 'Perbarui Menu Produk')
@section('page-title', 'Perbarui Menu Produk')
@section('page-subtitle', 'Edit informasi, harga, stok, atau foto produk kuliner')

@section('top-actions')
    <a href="{{ route('admin.produk') }}" class="btn btn-outline-secondary rounded-pill px-3 py-2 fw-semibold">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Menu
    </a>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="admin-card">
                <form action="{{ route('admin.produk.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Kategori Menu Produk <span class="text-danger">*</span></label>
                        <select name="kategori_id" class="form-select" required>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ (old('kategori_id', $menu->kategori_id) == $kategori->id) ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Nama Menu Produk <span class="text-danger">*</span></label>
                        <input type="text" name="nama_menu" class="form-control" value="{{ old('nama_menu', $menu->nama_menu) }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Deskripsi Menu Produk</label>
                        <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $menu->deskripsi) }}</textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Harga Dasar (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="harga" class="form-control" min="0" step="500" value="{{ old('harga', $menu->harga) }}" required>
                            <small class="text-muted" style="font-size: 11px;">*Harga untuk ukuran Medium 350ml</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Jumlah Stok (Porsi) <span class="text-danger">*</span></label>
                            <input type="number" name="stok" class="form-control" min="0" value="{{ old('stok', $menu->stok) }}" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">Foto Menu Saat Ini</label>
                        <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-3 mb-2">
                            <img src="{{ $menu->foto_url }}" class="rounded-3 shadow-sm" style="width: 80px; height: 80px; object-fit: cover;" onerror="this.src='{{ asset('images/logo.png') }}'">
                            <div>
                                <span class="fw-semibold text-dark d-block mb-1">{{ $menu->nama_menu }}</span>
                                <small class="text-muted">Biarkan input di bawah kosong jika tidak ingin mengubah foto produk.</small>
                            </div>
                        </div>

                        <label class="form-label small fw-bold text-muted">Unggah Foto Pengganti (Opsional)</label>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('admin.produk') }}" class="btn btn-light rounded-pill px-4">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-terracotta px-4">
                            <i class="bi bi-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
