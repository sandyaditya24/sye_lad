@extends('layouts.admin')

@section('title', 'Tambah Menu Produk Baru')
@section('page-title', 'Tambah Menu Produk Baru')
@section('page-subtitle', 'Lengkapi data informasi menu kuliner UMKM SYE_LAD')

@section('top-actions')
    <a href="{{ route('admin.produk') }}" class="btn btn-outline-secondary rounded-pill px-3 py-2 fw-semibold">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Menu
    </a>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="admin-card">
                <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Kategori Menu Produk <span class="text-danger">*</span></label>
                        <select name="kategori_id" class="form-select" required>
                            <option value="" disabled selected>-- Pilih Kategori Menu --</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Nama Menu Produk <span class="text-danger">*</span></label>
                        <input type="text" name="nama_menu" class="form-control" placeholder="Contoh: Salad Buah Saus Keju Special" value="{{ old('nama_menu') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Deskripsi Menu Produk</label>
                        <textarea name="deskripsi" class="form-control" rows="3" placeholder="Jelaskan isi potongan buah, saus, dan keunggulan sajian...">{{ old('deskripsi') }}</textarea>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Harga Dasar (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="harga" class="form-control" placeholder="20000" min="0" step="500" value="{{ old('harga') }}" required>
                            <small class="text-muted" style="font-size: 11px;">*Harga untuk ukuran Medium 350ml</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold text-muted">Jumlah Stok (Porsi) <span class="text-danger">*</span></label>
                            <input type="number" name="stok" class="form-control" placeholder="30" min="0" value="{{ old('stok', 20) }}" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">Foto Menu Produk (JPG, PNG, JPEG, WebP maks 3MB)</label>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('admin.produk') }}" class="btn btn-light rounded-pill px-4">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-terracotta px-4">
                            <i class="bi bi-save me-1"></i> Simpan Menu Produk
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
