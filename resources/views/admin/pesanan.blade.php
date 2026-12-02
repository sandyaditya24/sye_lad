@extends('layouts.admin')

@section('title', 'Kelola Pesanan Masuk')
@section('page-title', 'Kelola Pesanan Masuk')
@section('page-subtitle', 'Verifikasi bukti pembayaran QRIS dan pantau progres pemrosesan pesanan pelanggan')

@section('content')
    <!-- FILTER TABS & SEARCH -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <!-- Status Tabs -->
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.pesanan') }}" 
               class="btn btn-sm rounded-pill px-3 py-2 fw-semibold {{ empty($status) ? 'btn-terracotta' : 'btn-light border' }}">
                Semua <span class="badge bg-secondary rounded-pill ms-1">{{ $counts['semua'] ?? 0 }}</span>
            </a>
            <a href="{{ route('admin.pesanan', ['status' => 'Menunggu Konfirmasi']) }}" 
               class="btn btn-sm rounded-pill px-3 py-2 fw-semibold {{ $status === 'Menunggu Konfirmasi' ? 'btn-warning text-dark' : 'btn-light border' }}">
                Menunggu Konfirmasi <span class="badge bg-warning text-dark rounded-pill ms-1">{{ $counts['menunggu'] ?? 0 }}</span>
            </a>
            <a href="{{ route('admin.pesanan', ['status' => 'Diproses']) }}" 
               class="btn btn-sm rounded-pill px-3 py-2 fw-semibold {{ $status === 'Diproses' ? 'btn-primary' : 'btn-light border' }}">
                Diproses <span class="badge bg-primary rounded-pill ms-1">{{ $counts['diproses'] ?? 0 }}</span>
            </a>
            <a href="{{ route('admin.pesanan', ['status' => 'Siap Dikirim']) }}" 
               class="btn btn-sm rounded-pill px-3 py-2 fw-semibold {{ $status === 'Siap Dikirim' ? 'btn-info text-dark' : 'btn-light border' }}">
                Siap Dikirim <span class="badge bg-info text-dark rounded-pill ms-1">{{ $counts['dikirim'] ?? 0 }}</span>
            </a>
            <a href="{{ route('admin.pesanan', ['status' => 'Selesai']) }}" 
               class="btn btn-sm rounded-pill px-3 py-2 fw-semibold {{ $status === 'Selesai' ? 'btn-success' : 'btn-light border' }}">
                Selesai <span class="badge bg-success rounded-pill ms-1">{{ $counts['selesai'] ?? 0 }}</span>
            </a>
        </div>

        <!-- Search Box -->
        <form method="GET" action="{{ route('admin.pesanan') }}" class="d-flex gap-2" style="min-width: 280px;">
            @if(!empty($status))
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 rounded-start-pill ps-3">
                    <i class="bi bi-search text-muted"></i>
                </span>
                <input type="text" name="q" value="{{ $search ?? '' }}" class="form-control border-start-0 border-end-0" placeholder="Cari No. Order / Nama Pelanggan...">
                <button type="submit" class="btn btn-terracotta rounded-end-pill px-3">
                    Cari
                </button>
            </div>
        </form>
    </div>

    <!-- TABEL UTAMA PESANAN MASUK -->
    <div class="admin-card">
        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0" style="font-size: 13.5px;">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3" style="width: 110px;">Kode Pesanan</th>
                        <th style="min-width: 170px;">Pelanggan & Kontak</th>
                        <th style="min-width: 220px;">Rincian Item & Varian Cup</th>
                        <th style="min-width: 130px;">Total Bayar</th>
                        <th style="min-width: 160px;">Bukti Bayar QRIS</th>
                        <th style="min-width: 150px;">Status Pesanan</th>
                        <th class="text-center" style="width: 180px;">Aksi Admin</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesanans as $order)
                        <tr>
                            <td class="ps-3">
                                <strong class="text-dark fs-6">#{{ $order->id }}</strong>
                                <div class="text-muted small" style="font-size: 11px;">
                                    {{ \Carbon\Carbon::parse($order->tgl_pesanan ?? $order->created_at)->format('d/m/Y H:i') }}
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $order->user->name ?? 'Pelanggan SYE_LAD' }}</div>
                                <div class="small text-muted mb-1">
                                    <i class="bi bi-telephone text-danger me-1"></i>{{ $order->user->no_telp ?? '-' }}
                                </div>
                                <div class="small text-secondary text-truncate" style="max-width: 200px;" title="{{ $order->alamat_kirim ?? $order->alamat_pengiriman ?? 'Ambil di Toko' }}">
                                    <i class="bi bi-geo-alt me-1"></i>{{ $order->alamat_kirim ?? $order->alamat_pengiriman ?? 'Ambil di Toko' }}
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-column gap-1">
                                    @forelse($order->detailPesanans as $item)
                                        <div class="small">
                                            <span class="fw-semibold text-dark">{{ $item->menu->nama_menu ?? 'Menu' }}</span>
                                            <span class="badge bg-light text-dark border px-2 py-0" style="font-size: 10px;">{{ $item->varian_ukuran ?? 'Medium 350ml' }}</span>
                                            <span class="text-muted">x{{ $item->jumlah }}</span>
                                        </div>
                                    @empty
                                        <span class="text-muted fst-italic small">Tidak ada item tercatat</span>
                                    @endforelse

                                    @if($order->catatan)
                                        <div class="small text-muted fst-italic bg-light p-1 rounded mt-1" style="font-size: 11px;">
                                            <i class="bi bi-chat-left-quote me-1 text-primary"></i>"{{ $order->catatan }}"
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold fs-6 text-danger">
                                    Rp {{ number_format($order->total_bayar, 0, ',', '.') }}
                                </div>
                                <small class="text-muted text-uppercase" style="font-size: 10.5px;">Metode: QRIS</small>
                            </td>
                            <td>
                                @if($order->pembayaranQris)
                                    @if($order->pembayaranQris->status_bayar === 'Terverifikasi')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 rounded-pill small mb-1 d-inline-block">
                                            <i class="bi bi-patch-check-fill me-1"></i> Terverifikasi
                                        </span>
                                    @else
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2.5 py-1 rounded-pill small mb-1 d-inline-block">
                                            <i class="bi bi-clock-history me-1"></i> Menunggu Verifikasi
                                        </span>
                                    @endif

                                    @if($order->pembayaranQris->bukti_bayar)
                                        @php
                                            $buktiSrc = Str::startsWith($order->pembayaranQris->bukti_bayar, 'http')
                                                ? $order->pembayaranQris->bukti_bayar
                                                : asset('storage/' . $order->pembayaranQris->bukti_bayar);
                                        @endphp
                                        <div>
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-danger py-0 px-2 rounded-pill d-inline-flex align-items-center gap-1" 
                                                    style="font-size: 11.5px;" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#modalBukti{{ $order->id }}">
                                                <i class="bi bi-receipt"></i>
                                                <span>Lihat Bukti Bayar</span>
                                            </button>
                                        </div>
                                    @else
                                        <div class="small text-muted fst-italic" style="font-size: 11px;">
                                            <i class="bi bi-info-circle me-1"></i>Belum upload bukti
                                        </div>
                                    @endif
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary px-2.5 py-1 rounded-pill small">Non-QRIS</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $st = $order->status_pesanan;
                                    $badgeClass = match($st) {
                                        'Menunggu Konfirmasi' => 'badge-menunggu',
                                        'Diproses'            => 'badge-diproses',
                                        'Siap Dikirim'        => 'badge-dikirim',
                                        'Selesai'             => 'badge-selesai',
                                        'Dibatalkan'          => 'badge-batal',
                                        default               => 'badge-menunggu'
                                    };
                                @endphp
                                <span class="badge-status {{ $badgeClass }}">{{ $st }}</span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center align-items-center gap-1 flex-wrap">
                                    <!-- Tombol Verifikasi Cepat (Hanya jika belum terverifikasi) -->
                                    @if($order->pembayaranQris && $order->pembayaranQris->status_bayar !== 'Terverifikasi')
                                        <form action="{{ route('admin.pesanan.verifikasi', $order->id) }}" method="POST" onsubmit="return confirm('Verifikasi pembayaran pesanan #{{ $order->id }} dan mulai proses pesanan ini?')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success rounded-pill px-2.5 py-1" style="font-size: 11.5px;" title="Verifikasi Pembayaran QRIS">
                                                <i class="bi bi-check-lg me-1"></i> Verifikasi
                                            </button>
                                        </form>
                                    @endif

                                    <!-- Dropdown Ubah Status Progres -->
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-secondary rounded-pill px-2.5 py-1 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 11.5px;">
                                            Ubah Status
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
                                            <li><h6 class="dropdown-header small">Perbarui Status Pesanan:</h6></li>
                                            @foreach(['Menunggu Konfirmasi', 'Diproses', 'Siap Dikirim', 'Selesai', 'Dibatalkan'] as $opt)
                                                <li>
                                                    <form action="{{ route('admin.pesanan.status', $order->id) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="status_pesanan" value="{{ $opt }}">
                                                        <button type="submit" class="dropdown-item small d-flex justify-content-between align-items-center {{ $order->status_pesanan === $opt ? 'fw-bold text-danger bg-light' : '' }}">
                                                            <span>{{ $opt }}</span>
                                                            @if($order->status_pesanan === $opt)
                                                                <i class="bi bi-check-lg text-danger"></i>
                                                            @endif
                                                        </button>
                                                    </form>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>

                                    <!-- Tombol Detail Modal -->
                                    <button type="button" 
                                            class="btn btn-sm btn-light border rounded-pill px-2 py-1" 
                                            style="font-size: 11.5px;" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalDetail{{ $order->id }}"
                                            title="Rincian Lengkap">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>

                                <!-- MODAL LIHAT BUKTI BAYAR QRIS -->
                                @if($order->pembayaranQris && $order->pembayaranQris->bukti_bayar)
                                    <div class="modal fade" id="modalBukti{{ $order->id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content text-start">
                                                <div class="modal-header">
                                                    <h6 class="modal-title fw-bold" style="color: var(--primary-terracotta);">
                                                        <i class="bi bi-receipt-cutoff me-2"></i> Bukti Pembayaran QRIS #{{ $order->id }}
                                                    </h6>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body text-center p-4">
                                                    <div class="mb-3">
                                                        <img src="{{ $buktiSrc }}" 
                                                             class="img-fluid rounded-3 shadow-sm border" 
                                                             style="max-height: 380px; object-fit: contain;" 
                                                             alt="Bukti Bayar #{{ $order->id }}"
                                                             onerror="this.src='https://placehold.co/400x500/A34E54/ffffff?text=Bukti+Bayar+Tidak+Dapat+Dimuat'">
                                                    </div>
                                                    <div class="bg-light p-3 rounded-3 text-start small">
                                                        <div class="d-flex justify-content-between mb-1">
                                                            <span class="text-muted">Pelanggan:</span>
                                                            <strong>{{ $order->user->name ?? '-' }}</strong>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-1">
                                                            <span class="text-muted">Total Tagihan:</span>
                                                            <strong class="text-danger">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</strong>
                                                        </div>
                                                        <div class="d-flex justify-content-between">
                                                            <span class="text-muted">Status Pembayaran:</span>
                                                            <span class="badge {{ $order->pembayaranQris->status_bayar === 'Terverifikasi' ? 'bg-success' : 'bg-warning text-dark' }}">
                                                                {{ $order->pembayaranQris->status_bayar }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="modal-footer justify-content-between">
                                                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
                                                    @if($order->pembayaranQris->status_bayar !== 'Terverifikasi')
                                                        <form action="{{ route('admin.pesanan.verifikasi', $order->id) }}" method="POST">
                                                            @csrf
                                                            <button type="submit" class="btn btn-success rounded-pill px-4">
                                                                <i class="bi bi-check-circle me-1"></i> Verifikasi Pembayaran Sekarang
                                                            </button>
                                                        </form>
                                                    @else
                                                        <span class="text-success small fw-semibold">
                                                            <i class="bi bi-check-all fs-5 me-1 align-middle"></i> Sudah Diverifikasi
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- MODAL RINCIAN LENGKAP PESANAN -->
                                <div class="modal fade" id="modalDetail{{ $order->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg">
                                        <div class="modal-content text-start">
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold" style="color: var(--primary-terracotta);">
                                                    <i class="bi bi-info-circle me-2"></i> Rincian Pesanan #{{ $order->id }}
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="row g-3 mb-4">
                                                    <div class="col-md-6">
                                                        <div class="p-3 bg-light rounded-3 h-100">
                                                            <h6 class="fw-bold text-dark mb-2">Informasi Pemesan</h6>
                                                            <div class="small text-muted mb-1">Nama: <strong class="text-dark">{{ $order->user->name ?? '-' }}</strong></div>
                                                            <div class="small text-muted mb-1">Email: <span class="text-dark">{{ $order->user->email ?? '-' }}</span></div>
                                                            <div class="small text-muted mb-1">WhatsApp / HP: <span class="text-dark">{{ $order->user->no_telp ?? '-' }}</span></div>
                                                            <div class="small text-muted">Waktu Pesan: <span class="text-dark">{{ \Carbon\Carbon::parse($order->tgl_pesanan ?? $order->created_at)->format('d F Y, H:i') }} WIB</span></div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="p-3 bg-light rounded-3 h-100">
                                                            <h6 class="fw-bold text-dark mb-2">Alamat & Pengiriman</h6>
                                                            <p class="small text-dark mb-2">
                                                                <i class="bi bi-geo-alt-fill text-danger me-1"></i>
                                                                {{ $order->alamat_kirim ?? $order->alamat_pengiriman ?? 'Pengambilan langsung di outlet SYE_LAD' }}
                                                            </p>
                                                            @if($order->catatan)
                                                                <div class="small p-2 bg-white rounded border">
                                                                    <strong class="text-muted d-block" style="font-size: 11px;">Catatan Khusus Pelanggan:</strong>
                                                                    <span class="fst-italic text-dark">"{{ $order->catatan }}"</span>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                <h6 class="fw-bold text-dark mb-3">Item Menu yang Dipesan:</h6>
                                                <div class="table-responsive mb-3">
                                                    <table class="table table-bordered table-sm align-middle mb-0" style="font-size: 13px;">
                                                        <thead class="table-light">
                                                            <tr>
                                                                <th>Nama Menu</th>
                                                                <th>Varian Ukuran</th>
                                                                <th class="text-center">Jumlah</th>
                                                                <th class="text-end">Subtotal</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($order->detailPesanans as $detail)
                                                                <tr>
                                                                    <td class="fw-semibold">{{ $detail->menu->nama_menu ?? 'Menu Produk' }}</td>
                                                                    <td>
                                                                        <span class="badge bg-light text-dark border">{{ $detail->varian_ukuran ?? 'Medium 350ml' }}</span>
                                                                    </td>
                                                                    <td class="text-center">{{ $detail->jumlah }} porsi</td>
                                                                    <td class="text-end fw-bold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                                                </tr>
                                                            @endforeach
                                                            <tr class="table-light">
                                                                <td colspan="3" class="text-end fw-bold">Total Pembayaran:</td>
                                                                <td class="text-end fw-bold text-danger fs-6">Rp {{ number_format($order->total_bayar, 0, ',', '.') }}</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary opacity-50"></i>
                                <span class="fw-semibold">Tidak ada pesanan masuk dalam status ini.</span>
                                <p class="small text-muted mb-0">Pesanan dari pelanggan yang masuk akan tercatat otomatis di tabel ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- PAGINATION -->
        <div class="mt-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <small class="text-muted">Menampilkan {{ $pesanans->count() }} pesanan</small>
            <div>
                {{ $pesanans->withQueryString()->links() }}
            </div>
        </div>
    </div>
@endsection
