@extends('layouts.admin')

@section('title', 'Dashboard Utama Administrator')
@section('page-title', 'Dashboard Utama Administrator')
@section('page-subtitle', 'Ikhtisar penjualan, katalog menu salad & aktivitas operasional UMKM SYE_LAD')

@push('styles')
<style>
    .stat-card {
        background-color: #ffffff;
        border-radius: 14px;
        padding: 18px 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(163, 78, 84, 0.12);
        border-left: 4px solid #A34E54;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .stat-card-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #666;
    }

    .stat-card-value {
        font-size: 24px;
        font-weight: 800;
        color: #222;
        margin: 6px 0 4px;
    }

    .stat-card-sub {
        font-size: 12px;
        color: #777;
        margin-bottom: 10px;
    }

    .stat-card-link {
        font-size: 12px;
        font-weight: 600;
        color: #A34E54;
        text-decoration: none;
    }

    .stat-card-link:hover {
        color: #8B3E43;
        text-decoration: underline;
    }

    .panel-card {
        background-color: #ffffff;
        border-radius: 16px;
        padding: 20px 22px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(163, 78, 84, 0.1);
        margin-bottom: 20px;
    }

    .quick-action-btn {
        border-radius: 999px;
        padding: 7px 16px;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .table-pesanan th {
        font-size: 12px;
        font-weight: 700;
        color: #555;
        background-color: #FBF5F6 !important;
        border-bottom: 1px solid #EAD0D3;
        white-space: nowrap;
    }

    .table-pesanan td {
        font-size: 13px;
        vertical-align: middle;
        border-color: #F3E5E7;
    }
</style>
@endpush

@section('top-actions')
    <a href="{{ route('admin.produk.create') }}" class="btn-terracotta d-inline-flex align-items-center gap-2">
        <i class="bi bi-plus-circle"></i>
        <span>Tambah Menu Baru</span>
    </a>
@endsection

@section('content')
    @php
        $totalMenuAktif = $totalMenu ?? ($menus->count() ?? 0);
        $totalPesananMasuk = $pesananMasuk ?? 0;
        $totalSedangDiproses = $pesananDiproses ?? ($sedangDiproses ?? 0);
        $totalOmsetSelesai = $totalOmset ?? 0;
        $listPesananTerbaru = $pesananTerbaru ?? ($pesanans ?? collect());
    @endphp

    <!-- 4 KARTU STATISTIK UTAMA -->
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card" style="border-left-color: #A34E54;">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="stat-card-label">Total Menu Aktif</span>
                    <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle" style="font-size: 10px;">Katalog</span>
                </div>
                <div class="stat-card-value">{{ $totalMenuAktif }}</div>
                <div class="stat-card-sub">Varian salad, dessert &amp; cemilan</div>
                <a href="{{ route('admin.produk') }}" class="stat-card-link">Kelola menu produk &rarr;</a>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card" style="border-left-color: #D9822B;">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="stat-card-label">Pesanan Masuk</span>
                    <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle" style="font-size: 10px;">Perlu Verifikasi</span>
                </div>
                <div class="stat-card-value">{{ $totalPesananMasuk }}</div>
                <div class="stat-card-sub">Menunggu konfirmasi admin</div>
                <a href="{{ route('admin.pesanan') }}" class="stat-card-link">Cek pesanan masuk &rarr;</a>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card" style="border-left-color: #2B7A9B;">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="stat-card-label">Sedang Diproses</span>
                    <span class="badge rounded-pill bg-info-subtle text-info-emphasis border border-info-subtle" style="font-size: 10px;">Operasional</span>
                </div>
                <div class="stat-card-value">{{ $totalSedangDiproses }}</div>
                <div class="stat-card-sub">Dapur penyiapan &amp; pengiriman</div>
                <a href="{{ route('admin.pesanan') }}" class="stat-card-link">Lihat progres pesanan &rarr;</a>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="stat-card" style="border-left-color: #2E7D32;">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="stat-card-label">Total Omset (Selesai)</span>
                    <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle" style="font-size: 10px;">Pendapatan</span>
                </div>
                <div class="stat-card-value" style="color: #2E7D32;">Rp {{ number_format($totalOmsetSelesai, 0, ',', '.') }}</div>
                <div class="stat-card-sub">Dari pesanan terverifikasi tuntas</div>
                <a href="{{ route('admin.laporan') }}" class="stat-card-link">Lihat laporan omset &rarr;</a>
            </div>
        </div>
    </div>

    <!-- AKSI CEPAT MANAJEMEN -->
    <div class="panel-card">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <h2 class="h6 fw-bold mb-1 text-dark">Aksi Cepat Manajemen SYE_LAD</h2>
                <div class="text-muted small">Akses cepat menu pengelolaan utama tanpa berpindah antar halaman</div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.produk') }}" class="btn btn-outline-secondary quick-action-btn">
                    <i class="bi bi-box-seam"></i> Manajemen Menu
                </a>
                <a href="{{ route('admin.pesanan') }}" class="btn btn-outline-secondary quick-action-btn">
                    <i class="bi bi-receipt-cutoff"></i> Verifikasi Pesanan
                </a>
                <a href="{{ route('admin.laporan') }}" class="btn btn-outline-secondary quick-action-btn">
                    <i class="bi bi-printer"></i> Cetak Laporan
                </a>
                <a href="{{ route('admin.pratinjau') }}" class="btn-terracotta quick-action-btn">
                    <i class="bi bi-eye"></i> Pratinjau Katalog
                </a>
            </div>
        </div>
    </div>

    <!-- DAFTAR PESANAN TERBARU MASUK -->
    <div class="panel-card mb-0">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <div>
                <h2 class="h6 fw-bold mb-1 text-dark">
                    <i class="bi bi-clock-history me-1" style="color: #A34E54;"></i> Daftar Pesanan Terbaru Masuk
                </h2>
                <div class="text-muted small">Transaksi terkini dari pelanggan website SYE_LAD</div>
            </div>
            <a href="{{ route('admin.pesanan') }}" class="btn btn-sm btn-light border rounded-pill px-3 small fw-semibold">
                Lihat Seluruh Pesanan &rarr;
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-pesanan align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3" style="width: 55px;">No</th>
                        <th style="width: 90px;">No. Pesanan</th>
                        <th style="width: 130px;">Tanggal &amp; Waktu</th>
                        <th style="width: 165px;">Pelanggan</th>
                        <th>Rincian Menu &amp; Varian</th>
                        <th style="width: 120px;">Total Tagihan</th>
                        <th style="width: 135px;">Pembayaran QRIS</th>
                        <th style="width: 145px;">Status Pesanan</th>
                        <th class="text-center" style="width: 90px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($listPesananTerbaru as $index => $pesanan)
                        @php
                            $kodePesanan = $pesanan->kode_pesanan ?? ('#' . ($pesanan->id ?? ($index + 1)));
                            $namaPelanggan = $pesanan->nama_pelanggan ?? ($pesanan->user->name ?? 'Pelanggan SYE_LAD');
                            $noHpPelanggan = $pesanan->no_hp ?? ($pesanan->user->no_telp ?? '-');
                            $totalBayar = $pesanan->total_bayar ?? ($pesanan->total_harga ?? ($pesanan->total ?? 0));
                            $statusQris = $pesanan->status_qris ?? ($pesanan->pembayaranQris->status_bayar ?? ($pesanan->pembayaranQris->status ?? 'Belum Upload'));
                            $statusOrder = $pesanan->status_pesanan ?? ($pesanan->status ?? 'Menunggu Konfirmasi');
                            $tglOrder = $pesanan->tgl_pesanan ?? $pesanan->created_at;
                            $details = $pesanan->detailPesanans ?? ($pesanan->detailPesanan ?? collect());
                        @endphp
                        <tr>
                            <td class="ps-3 text-muted">{{ $index + 1 }}</td>
                            <td class="fw-bold text-dark">{{ $kodePesanan }}</td>
                            <td>
                                <div class="fw-semibold text-dark small">
                                    {{ optional($tglOrder)->format('d M Y') ?? '-' }}
                                </div>
                                <div class="text-muted" style="font-size: 11px;">
                                    {{ $tglOrder ? $tglOrder->format('H:i') . ' WIB' : '-' }}
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark small">{{ $namaPelanggan }}</div>
                                <div class="text-muted" style="font-size: 11px;">
                                    <i class="bi bi-telephone me-1"></i>{{ $noHpPelanggan }}
                                </div>
                            </td>
                            <td>
                                @if(!empty($details) && count($details) > 0)
                                    @foreach($details as $detail)
                                        <div class="small">
                                            <span class="fw-semibold text-dark">{{ $detail->menu->nama_menu ?? 'Menu SYE_LAD' }}</span>
                                            @php $var = $detail->varian_ukuran ?? $detail->varian ?? null; @endphp
                                            @if(!empty($var))
                                                <span class="text-muted">({{ $var }})</span>
                                            @endif
                                            <span class="text-muted">&times;{{ $detail->jumlah ?? 1 }}</span>
                                        </div>
                                    @endforeach
                                @else
                                    <span class="text-muted fst-italic small">-</span>
                                @endif
                            </td>
                            <td class="fw-bold" style="color: #A34E54;">
                                Rp {{ number_format($totalBayar, 0, ',', '.') }}
                            </td>
                            <td>
                                @if(str_contains(strtolower($statusQris), 'terverifikasi'))
                                    <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2 py-1" style="font-size: 11px;">
                                        <i class="bi bi-check-circle-fill me-1"></i>Terverifikasi
                                    </span>
                                @elseif(str_contains(strtolower($statusQris), 'menunggu'))
                                    <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1" style="font-size: 11px;">
                                        <i class="bi bi-clock-history me-1"></i>{{ $statusQris }}
                                    </span>
                                @else
                                    <span class="badge rounded-pill bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1" style="font-size: 11px;">
                                        {{ $statusQris }}
                                    </span>
                                @endif
                            </td>
                            <td>
                                <span class="badge rounded-pill bg-light text-dark border px-2 py-1" style="font-size: 11px;">
                                    {{ $statusOrder }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.pesanan') }}" class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1" style="font-size: 11.5px;">
                                    Kelola
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted small">
                                Belum ada pesanan terbaru masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
