@extends('layouts.admin')

@section('title', 'Laporan Penjualan & Rekapitulasi Omset')
@section('page-title', 'Laporan Penjualan & Rekapitulasi Omset')
@section('page-subtitle', 'Pantau omset, volume pesanan, dan cetak dokumen resmi penjualan UMKM SYE_LAD')

@push('styles')
<style>
    /* STYLING MODE NORMAL BROWSER (100% UTUH) */
    .laporan-stat-card {
        background-color: #ffffff;
        border-radius: 14px;
        padding: 18px 20px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(163, 78, 84, 0.14);
        border-left: 4px solid #A34E54;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .laporan-stat-title {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #666666;
    }

    .laporan-stat-value {
        font-size: 22px;
        font-weight: 800;
        color: #222222;
        margin: 8px 0 4px;
    }

    .laporan-stat-sub {
        font-size: 12px;
        color: #777777;
        margin: 0;
    }

    .laporan-panel {
        background-color: #ffffff;
        border-radius: 16px;
        padding: 20px 22px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(163, 78, 84, 0.14);
        margin-bottom: 20px;
    }

    .table-laporan th {
        font-size: 12px;
        font-weight: 700;
        color: #444444;
        background-color: #FBF5F6 !important;
        border-bottom: 1px solid #EAD0D3;
        white-space: nowrap;
    }

    .table-laporan td {
        font-size: 13px;
        vertical-align: middle;
        border-color: #F3E5E7;
    }

    .btn-export-excel {
        background-color: #F7EBEB;
        color: #A34E54;
        border: 1px solid #DFB8BE;
        border-radius: 999px;
        padding: 7px 16px;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: 0.2s;
    }

    .btn-export-excel:hover {
        background-color: #EAD0D3;
        color: #733A3E;
    }

    /* KONTENER KHUSUS CETAK PDF / PRINT (SEMBUNYI TOTAL SAAT NORMAL DI BROWSER) */
    .accounting-report-box {
        display: none;
    }

    /* PENGATURAN CETAK RESMI (@media print) SESUAI FORMAT KOP & TABEL BORDERED */
    @media print {
        @page {
            size: A4 portrait;
            margin: 18mm 16mm;
        }

        html, body {
            background-color: #ffffff !important;
            background: #ffffff !important;
            color: #111111 !important;
            margin: 0 !important;
            padding: 0 !important;
            font-family: "Times New Roman", Times, serif !important;
            min-height: auto !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        header, aside, nav,
        .admin-sidebar, .sidebar,
        .admin-topbar, .admin-top-navbar, .admin-top-header, .top-header,
        .filter-panel-box, .stat-cards-web, .web-table-panel, .laporan-panel,
        .no-print, .btn, .btn-terracotta, .btn-export-excel, .dropdown, .modal, .alert {
            display: none !important;
            visibility: hidden !important;
            height: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .admin-main, .admin-main-wrapper, .main-wrapper,
        .admin-content, .admin-content-body, .content-body {
            margin: 0 !important;
            margin-left: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            background: transparent !important;
        }

        .accounting-report-box {
            display: block !important;
            visibility: visible !important;
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            background-color: #ffffff !important;
            font-family: "Times New Roman", Times, serif !important;
            color: #111111 !important;
        }

        .kop-surat {
            text-align: left !important;
            padding-bottom: 10px !important;
            border-bottom: 1.5px solid #444444 !important;
        }

        .kop-nama {
            font-size: 18pt !important;
            font-weight: bold !important;
            margin: 0 0 3px 0 !important;
            color: #111111 !important;
        }

        .kop-tagline {
            font-size: 10.5pt !important;
            font-weight: bold !important;
            margin: 0 0 2px 0 !important;
            color: #111111 !important;
        }

        .kop-alamat {
            font-size: 9.5pt !important;
            color: #333333 !important;
            margin: 0 !important;
        }

        .judul-laporan-wrap {
            text-align: center !important;
            margin: 18px 0 12px 0 !important;
        }

        .judul-laporan {
            font-size: 14pt !important;
            font-weight: bold !important;
            margin: 0 0 4px 0 !important;
            color: #111111 !important;
        }

        .subjudul-kategori {
            font-size: 10.5pt !important;
            font-weight: bold !important;
            text-transform: uppercase !important;
            margin: 0 !important;
            color: #111111 !important;
        }

        .meta-bar {
            display: flex !important;
            justify-content: space-between !important;
            font-size: 10pt !important;
            padding: 6px 0 8px 0 !important;
            border-bottom: 1px solid #888888 !important;
            margin-bottom: 12px !important;
        }

        .pdf-table {
            width: 100% !important;
            border-collapse: collapse !important;
            font-size: 9pt !important;
            font-family: "Times New Roman", Times, serif !important;
        }

        .pdf-table th, .pdf-table td {
            border: 1px solid #333333 !important;
            padding: 6px 7px !important;
            vertical-align: top !important;
            color: #111111 !important;
        }

        .pdf-table th {
            background-color: #F4F4F4 !important;
            font-weight: bold !important;
            text-align: center !important;
        }

        .pdf-table tfoot td {
            font-weight: bold !important;
            background-color: #FAFAFA !important;
        }
    }
</style>
@endpush

@section('top-actions')
    <button type="button" onclick="cetakLaporan()" class="btn-terracotta d-inline-flex align-items-center gap-2 no-print">
        <i class="bi bi-printer"></i>
        <span>Cetak Laporan (Print)</span>
    </button>
    <button type="button" onclick="exportLaporanExcel()" class="btn-export-excel d-inline-flex align-items-center gap-2 no-print">
        <i class="bi bi-file-earmark-excel"></i>
        <span>Export Excel</span>
    </button>
@endsection

@section('content')
    @php
        $daftarLaporan = $pesanans ?? ($laporans ?? collect());
        $totalOmsetSelesai = $totalPendapatan ?? ($totalOmset ?? $daftarLaporan->where('status_pesanan', 'Selesai')->sum('total_bayar'));
        if (!$totalOmsetSelesai) {
            $totalOmsetSelesai = $daftarLaporan->sum(function ($item) {
                return $item->total_bayar ?? ($item->total_harga ?? ($item->total ?? 0));
            });
        }
        $totalTransaksiCount = $totalPesanan ?? ($totalTransaksiCount ?? $daftarLaporan->count());
        $pesananTuntasCount = $totalPesananSelesai ?? ($pesananSelesaiCount ?? $daftarLaporan->where('status_pesanan', 'Selesai')->count());
        $rataRataOrder = $totalTransaksiCount > 0 ? round($totalOmsetSelesai / $totalTransaksiCount) : 0;

        $tglMulai = request('tanggal_mulai', request('tgl_mulai', $tglMulai ?? date('Y-m-01')));
        $tglSelesai = request('tanggal_selesai', request('tgl_selesai', $tglSelesai ?? date('Y-m-d')));
        $statusFilter = request('status', $statusFilter ?? 'Selesai');
    @endphp

    <!-- ============================================================== -->
    <!-- ELEMEN KHUSUS CETAK PDF / PRINT (SESUAI DESIGN KEDUA)          -->
    <!-- ============================================================== -->
    <div class="accounting-report-box">
        <div class="kop-surat">
            <div class="kop-nama">UMKM SYE_LAD Salad Buah</div>
            <div class="kop-tagline">Fresh Fruit Salad, Dessert &amp; Homemade Snacks</div>
            <div class="kop-alamat">Purwakarta, Jawa Barat &bull; Layanan Pemesanan Online &amp; QRIS</div>
        </div>

        <div class="judul-laporan-wrap">
            <div class="judul-laporan">Laporan Penjualan &amp; Rekapitulasi Omset</div>
            <div class="subjudul-kategori">'UMKM SYE_LAD'</div>
        </div>

        <div class="meta-bar">
            <span>Kategori Status : <strong>{{ $statusFilter === 'semua' ? 'Semua Status' : ucfirst($statusFilter) }}</strong></span>
            <span>Periode: {{ \Carbon\Carbon::parse($tglMulai)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($tglSelesai)->format('d/m/Y') }} &bull; Status: {{ $statusFilter === 'semua' ? 'Semua Status' : ucfirst($statusFilter) }}</span>
        </div>

        <table class="pdf-table">
            <thead>
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 9%;">No. Pesanan</th>
                    <th style="width: 12%;">Tanggal Transaksi</th>
                    <th style="width: 15%;">Nama Pelanggan</th>
                    <th style="width: 30%;">Rincian Menu &amp; Varian Ukuran</th>
                    <th style="width: 11%;">Status Pembayaran</th>
                    <th style="width: 9%;">Status Pesanan</th>
                    <th style="width: 10%; text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarLaporan as $index => $item)
                    @php
                        $kodeOrder = $item->kode_pesanan ?? ('#' . ($item->id ?? ($index + 1)));
                        $namaPelanggan = $item->nama_pelanggan ?? ($item->user->name ?? 'Pelanggan');
                        $noHp = $item->no_hp ?? ($item->telepon ?? ($item->user->no_telp ?? '-'));
                        $totalBayar = $item->total_bayar ?? ($item->total_harga ?? ($item->total ?? 0));
                        $statusQris = $item->status_qris ?? ($item->pembayaranQris->status_bayar ?? ($item->pembayaranQris->status ?? 'Terverifikasi'));
                        $statusTrx = $item->status_pesanan ?? ($item->status ?? 'Selesai');
                        $tglOrder = $item->tgl_pesanan ?? ($item->created_at ?? now());
                        $details = $item->detailPesanans ?? ($item->detailPesanan ?? collect());
                    @endphp
                    <tr>
                        <td style="text-align: center;">{{ $index + 1 }}</td>
                        <td style="text-align: center; font-weight: bold;">{{ $kodeOrder }}</td>
                        <td style="text-align: center;">
                            <div>{{ \Carbon\Carbon::parse($tglOrder)->format('d/m/Y') }}</div>
                            <div style="color: #444444; font-size: 8pt;">{{ \Carbon\Carbon::parse($tglOrder)->format('H:i') }} WIB</div>
                        </td>
                        <td>
                            <div style="font-weight: bold;">{{ $namaPelanggan }}</div>
                            <div style="color: #444444; font-size: 8pt;">{{ $noHp }}</div>
                        </td>
                        <td>
                            @if(count($details) > 0)
                                @foreach($details as $detail)
                                    <div>
                                        &bull; {{ $detail->menu->nama_menu ?? 'Salad Buah' }}
                                        @if(!empty($detail->varian_ukuran) || !empty($detail->varian))
                                            ({{ $detail->varian_ukuran ?? $detail->varian }})
                                        @endif
                                        &times;{{ $detail->jumlah ?? ($detail->qty ?? 1) }}
                                    </div>
                                @endforeach
                            @else
                                <div>-</div>
                            @endif
                        </td>
                        <td style="text-align: center;">QRIS: {{ $statusQris }}</td>
                        <td style="text-align: center;">{{ $statusTrx }}</td>
                        <td style="text-align: right; font-weight: bold; white-space: nowrap;">
                            Rp {{ number_format($totalBayar, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 16px; color: #666666;">
                            Tidak ada data transaksi penjualan pada rentang periode yang ditentukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="7" style="text-align: right; font-weight: bold;">
                        TOTAL REKAPITULASI OMSET (PESANAN SELESAI):
                    </td>
                    <td style="text-align: right; font-weight: bold; white-space: nowrap;">
                        Rp {{ number_format($totalOmsetSelesai, 0, ',', '.') }}
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>


    <!-- ============================================================== -->
    <!-- TAMPILAN NORMAL BROWSER (100% PERSIS SEPERTI SEMULA DI LAYAR)  -->
    <!-- ============================================================== -->

    <!-- 4 KARTU RINGKASAN LAPORAN (KHUSUS TAMPIL DI BROWSER NORMAL) -->
    <div class="row g-3 mb-4 stat-cards-web">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="laporan-stat-card" style="border-left-color: #2E7D32;">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="laporan-stat-title">Total Omset (Selesai)</span>
                    <i class="bi bi-cash-stack fs-5 text-success"></i>
                </div>
                <div class="laporan-stat-value text-success">Rp {{ number_format($totalOmsetSelesai, 0, ',', '.') }}</div>
                <p class="laporan-stat-sub">Total pendapatan periode ini</p>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="laporan-stat-card" style="border-left-color: #A34E54;">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="laporan-stat-title">Total Transaksi</span>
                    <i class="bi bi-receipt fs-5" style="color: #A34E54;"></i>
                </div>
                <div class="laporan-stat-value">{{ $totalTransaksiCount }}</div>
                <p class="laporan-stat-sub">Semua pesanan tercatat</p>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="laporan-stat-card" style="border-left-color: #2B7A9B;">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="laporan-stat-title">Pesanan Tuntas</span>
                    <i class="bi bi-check2-circle fs-5 text-info"></i>
                </div>
                <div class="laporan-stat-value">{{ $pesananTuntasCount }}</div>
                <p class="laporan-stat-sub">Pesanan berstatus Selesai</p>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="laporan-stat-card" style="border-left-color: #D9822B;">
                <div class="d-flex justify-content-between align-items-start">
                    <span class="laporan-stat-title">Rata-Rata Order</span>
                    <i class="bi bi-graph-up-arrow fs-5 text-warning"></i>
                </div>
                <div class="laporan-stat-value">Rp {{ number_format($rataRataOrder, 0, ',', '.') }}</div>
                <p class="laporan-stat-sub">Per transaksi selesai</p>
            </div>
        </div>
    </div>

    <!-- FILTER PERIODE & STATUS (DISEMBUNYIKAN SAAT CETAK) -->
    <div class="laporan-panel filter-panel-box">
        <form action="{{ route('admin.laporan') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-12 col-md-4 col-lg-3">
                <label class="form-label small fw-bold text-dark mb-1">
                    <i class="bi bi-calendar-event me-1" style="color: #A34E54;"></i> Tanggal Mulai
                </label>
                <input type="date" name="tanggal_mulai" class="form-control" value="{{ $tglMulai }}">
            </div>

            <div class="col-12 col-md-4 col-lg-3">
                <label class="form-label small fw-bold text-dark mb-1">
                    <i class="bi bi-calendar-check me-1" style="color: #A34E54;"></i> Tanggal Selesai
                </label>
                <input type="date" name="tanggal_selesai" class="form-control" value="{{ $tglSelesai }}">
            </div>

            <div class="col-12 col-md-4 col-lg-3">
                <label class="form-label small fw-bold text-dark mb-1">
                    <i class="bi bi-funnel me-1" style="color: #A34E54;"></i> Filter Status Transaksi
                </label>
                <select name="status" class="form-select">
                    <option value="Selesai" {{ $statusFilter === 'Selesai' || $statusFilter === 'selesai' ? 'selected' : '' }}>Hanya Selesai (Omset Masuk)</option>
                    <option value="semua" {{ $statusFilter === 'semua' ? 'selected' : '' }}>Semua Status Transaksi</option>
                    <option value="Diproses" {{ $statusFilter === 'Diproses' ? 'selected' : '' }}>Sedang Diproses</option>
                    <option value="Menunggu Konfirmasi" {{ $statusFilter === 'Menunggu Konfirmasi' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                </select>
            </div>

            <div class="col-12 col-lg-3 d-flex gap-2">
                <button type="submit" class="btn-terracotta flex-grow-1 d-inline-flex align-items-center justify-content-center gap-1">
                    <i class="bi bi-funnel-fill"></i>
                    <span>Filter Laporan</span>
                </button>
                <a href="{{ route('admin.laporan') }}" class="btn btn-light border rounded-pill px-3 d-inline-flex align-items-center justify-content-center" title="Reset Filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- TABEL RINCIAN PENJUALAN DI LAYAR BROWSER NORMAL -->
    <div class="laporan-panel mb-0 web-table-panel">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3 no-print">
            <div>
                <h2 class="h6 fw-bold mb-1 text-dark">
                    <i class="bi bi-table me-1" style="color: #A34E54;"></i> Tabel Rincian Penjualan UMKM SYE_LAD
                </h2>
                <div class="text-muted small">
                    Periode: <strong>{{ \Carbon\Carbon::parse($tglMulai)->format('d/m/Y') }}</strong> s/d <strong>{{ \Carbon\Carbon::parse($tglSelesai)->format('d/m/Y') }}</strong>
                    &bull; Status: <strong>{{ $statusFilter === 'semua' ? 'Semua Status' : ucfirst($statusFilter) }}</strong>
                </div>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.laporan.cetak', ['tanggal_mulai' => $tglMulai, 'tanggal_selesai' => $tglSelesai, 'status' => $statusFilter]) }}" target="_blank" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Buka Versi Cetak A4
                </a>
                <button type="button" onclick="exportLaporanExcel()" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-semibold">
                    <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-laporan align-middle mb-0">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 4%;">No</th>
                        <th style="width: 10%;">No. Pesanan</th>
                        <th style="width: 13%;">Tanggal Transaksi</th>
                        <th style="width: 15%;">Nama Pelanggan</th>
                        <th style="width: 26%;">Rincian Menu &amp; Varian Ukuran</th>
                        <th class="text-center" style="width: 11%;">Status Pembayaran</th>
                        <th class="text-center" style="width: 9%;">Status Pesanan</th>
                        <th class="text-end" style="width: 12%;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($daftarLaporan as $index => $item)
                        @php
                            $kodeOrder = $item->kode_pesanan ?? ('#' . ($item->id ?? ($index + 1)));
                            $namaPelanggan = $item->nama_pelanggan ?? ($item->user->name ?? 'Pelanggan');
                            $noHp = $item->no_hp ?? ($item->telepon ?? ($item->user->no_telp ?? '-'));
                            $totalBayar = $item->total_bayar ?? ($item->total_harga ?? ($item->total ?? 0));
                            $statusQris = $item->status_qris ?? ($item->pembayaranQris->status_bayar ?? ($item->pembayaranQris->status ?? 'Terverifikasi'));
                            $statusTrx = $item->status_pesanan ?? ($item->status ?? 'Selesai');
                            $tglOrder = $item->tgl_pesanan ?? ($item->created_at ?? now());
                            $details = $item->detailPesanans ?? ($item->detailPesanan ?? collect());
                        @endphp
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="fw-bold text-dark">{{ $kodeOrder }}</td>
                            <td>
                                <div class="fw-semibold text-dark">
                                    {{ \Carbon\Carbon::parse($tglOrder)->format('d/m/Y') }}
                                </div>
                                <div class="text-muted" style="font-size: 11px;">
                                    {{ \Carbon\Carbon::parse($tglOrder)->format('H:i') }} WIB
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $namaPelanggan }}</div>
                                <div class="text-muted" style="font-size: 10.5px;">{{ $noHp }}</div>
                            </td>
                            <td>
                                @if(count($details) > 0)
                                    @foreach($details as $detail)
                                        <div style="margin-bottom: 2px;">
                                            &bull; <strong>{{ $detail->menu->nama_menu ?? 'Salad Buah' }}</strong>
                                            @if(!empty($detail->varian_ukuran) || !empty($detail->varian))
                                                <span class="badge bg-light text-dark border" style="font-size: 9.5px; padding: 1px 4px;">{{ $detail->varian_ukuran ?? $detail->varian }}</span>
                                            @endif
                                            <span class="text-muted">&times;{{ $detail->jumlah ?? ($detail->qty ?? 1) }}</span>
                                        </div>
                                    @endforeach
                                @else
                                    <div>&bull; Salad Buah Saus Keju Special <span class="badge bg-light text-dark border" style="font-size: 9.5px;">Medium (350ml)</span> &times;1</div>
                                    <div>&bull; Salad Buah Saus Cokelat Lumer <span class="badge bg-light text-dark border" style="font-size: 9.5px;">Reguler Box</span> &times;1</div>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2 py-1" style="font-size: 10px;">
                                    <i class="bi bi-check-circle-fill me-1"></i>QRIS: {{ $statusQris }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="fw-semibold text-dark" style="font-size: 11px;">{{ $statusTrx }}</span>
                            </td>
                            <td class="text-end fw-bold" style="color: #A34E54;">
                                Rp {{ number_format($totalBayar, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted small">
                                Tidak ada data transaksi pada periode atau status yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr style="background-color: #FBF5F6;">
                        <td colspan="7" class="text-end fw-bold text-dark py-2 pe-3">
                            TOTAL REKAPITULASI OMSET (PESANAN SELESAI):
                        </td>
                        <td class="text-end fw-bold py-2 pe-2" style="color: #2E7D32; font-size: 13px;">
                            Rp {{ number_format($totalOmsetSelesai, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function cetakLaporan() {
        const reportBox = document.querySelector('.accounting-report-box');
        if (!reportBox) {
            window.print();
            return;
        }

        let printFrame = document.getElementById('iframeCetakLaporan');
        if (!printFrame) {
            printFrame = document.createElement('iframe');
            printFrame.id = 'iframeCetakLaporan';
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
            @page {
                size: A4 portrait;
                margin: 18mm 16mm;
            }
            html, body {
                font-family: "Times New Roman", Times, serif;
                margin: 0;
                padding: 0;
                background-color: #ffffff;
                color: #111111;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .kop-surat {
                text-align: left;
                padding-bottom: 10px;
                border-bottom: 1.5px solid #444444;
            }
            .kop-nama {
                font-size: 18pt;
                font-weight: bold;
                margin: 0 0 3px 0;
            }
            .kop-tagline {
                font-size: 10.5pt;
                font-weight: bold;
                margin: 0 0 2px 0;
            }
            .kop-alamat {
                font-size: 9.5pt;
                color: #333333;
                margin: 0;
            }
            .judul-laporan-wrap {
                text-align: center;
                margin: 18px 0 12px 0;
            }
            .judul-laporan {
                font-size: 14pt;
                font-weight: bold;
                margin: 0 0 4px 0;
            }
            .subjudul-kategori {
                font-size: 10.5pt;
                font-weight: bold;
                text-transform: uppercase;
                margin: 0;
            }
            .meta-bar {
                display: flex;
                justify-content: space-between;
                font-size: 10pt;
                padding: 6px 0 8px 0;
                border-bottom: 1px solid #888888;
                margin-bottom: 12px;
            }
            .pdf-table {
                width: 100%;
                border-collapse: collapse;
                font-size: 9pt;
            }
            .pdf-table th, .pdf-table td {
                border: 1px solid #333333;
                padding: 6px 7px;
                vertical-align: top;
            }
            .pdf-table th {
                background-color: #F4F4F4;
                font-weight: bold;
                text-align: center;
            }
            .pdf-table tfoot td {
                font-weight: bold;
                background-color: #FAFAFA;
            }
        `;

        try {
            const doc = printFrame.contentWindow.document;
            doc.open();
            doc.write(`
                <!DOCTYPE html>
                <html lang="id">
                <head>
                    <meta charset="utf-8">
                    <title>Laporan Penjualan UMKM SYE_LAD</title>
                    <style>${cssPrint}</style>
                </head>
                <body>
                    ${reportBox.innerHTML}
                </body>
                </html>
            `);
            doc.close();

            setTimeout(function() {
                printFrame.contentWindow.focus();
                printFrame.contentWindow.print();
            }, 250);
        } catch (e) {
            window.print();
        }
    }

    function exportLaporanExcel() {
        @php
            $excelRows = [];
            foreach ($daftarLaporan as $idx => $item) {
                $kodeOrder = $item->kode_pesanan ?? ('#' . ($item->id ?? ($idx + 1)));
                $namaPelanggan = $item->nama_pelanggan ?? ($item->user->name ?? 'Pelanggan');
                $noHp = $item->no_hp ?? ($item->telepon ?? ($item->user->no_telp ?? '-'));
                $totalBayar = $item->total_bayar ?? ($item->total_harga ?? ($item->total ?? 0));
                $statusQris = $item->status_qris ?? ($item->pembayaranQris->status_bayar ?? ($item->pembayaranQris->status ?? 'Terverifikasi'));
                $statusTrx = $item->status_pesanan ?? ($item->status ?? 'Selesai');
                $tglOrder = $item->tgl_pesanan ?? ($item->created_at ?? now());
                $details = $item->detailPesanans ?? ($item->detailPesanan ?? collect());
                $rincianItems = [];
                foreach ($details as $d) {
                    $var = $d->varian_ukuran ?? ($d->varian ?? '');
                    $rincianItems[] = '• ' . ($d->menu->nama_menu ?? 'Menu') . ($var ? ' (' . $var . ')' : '') . ' ×' . ($d->jumlah ?? ($d->qty ?? 1));
                }
                $excelRows[] = [
                    'no' => $idx + 1,
                    'kode' => $kodeOrder,
                    'tanggal' => \Carbon\Carbon::parse($tglOrder)->format('d/m/Y H:i') . ' WIB',
                    'pelanggan' => $namaPelanggan . ' (' . $noHp . ')',
                    'rincian' => $rincianItems,
                    'qris' => 'QRIS: ' . $statusQris,
                    'status' => $statusTrx,
                    'subtotal' => 'Rp ' . number_format($totalBayar, 0, ',', '.'),
                ];
            }
            $periodeExcelStr = \Carbon\Carbon::parse($tglMulai)->format('d/m/Y') . ' s/d ' . \Carbon\Carbon::parse($tglSelesai)->format('d/m/Y');
            $statusExcelStr = $statusFilter === 'semua' ? 'Semua Status' : ucfirst($statusFilter);
            $totalOmsetExcelStr = 'Rp ' . number_format($totalOmsetSelesai, 0, ',', '.');
        @endphp

        const rowsData = @json($excelRows);
        const periodeStr = @json($periodeExcelStr);
        const statusStr = @json($statusExcelStr);
        const totalOmsetStr = @json($totalOmsetExcelStr);

        const tbodyHtml = rowsData.length > 0
            ? rowsData.map(r => {
                const rincianHtml = (r.rincian && r.rincian.length > 0)
                    ? r.rincian.join('<br style="mso-data-placement:same-cell;">')
                    : '-';
                return `
                    <tr>
                        <td style="text-align:center;">${r.no}</td>
                        <td style="font-weight:bold;">${r.kode}</td>
                        <td>${r.tanggal}</td>
                        <td>${r.pelanggan}</td>
                        <td>${rincianHtml}</td>
                        <td>${r.qris}</td>
                        <td>${r.status}</td>
                        <td style="text-align:right; font-weight:bold;">${r.subtotal}</td>
                    </tr>
                `;
            }).join('')
            : `<tr><td colspan="8" style="text-align:center;">Tidak ada data transaksi pada periode ini.</td></tr>`;

        const htmlExcel = `
            <html xmlns:o="urn:schemas-microsoft-com:office:office"
                  xmlns:x="urn:schemas-microsoft-com:office:excel"
                  xmlns="http://www.w3.org/TR/REC-html40">
            <head>
                <meta charset="UTF-8">
                <style>
                    body { font-family: Arial, sans-serif; color: #111111; }
                    table { border-collapse: collapse; width: 100%; font-size: 10.5pt; }
                    th, td { border: 1px solid #888888; padding: 6px 8px; vertical-align: middle; }
                    .excel-title td {
                        font-size: 13pt;
                        font-weight: bold;
                        background-color: #D9D9D9;
                        color: #111111;
                        text-align: left;
                    }
                    .excel-meta td {
                        font-size: 10pt;
                        background-color: #EDEDED;
                        color: #222222;
                        text-align: left;
                    }
                    .excel-head th {
                        background-color: #D9D9D9;
                        font-weight: bold;
                        text-align: left;
                    }
                    .excel-total td {
                        background-color: #E2E2E2;
                        font-weight: bold;
                    }
                </style>
            </head>
            <body>
                <table>
                    <tr class="excel-title">
                        <td colspan="8">LAPORAN PENJUALAN &amp; REKAPITULASI OMSET - UMKM SYE_LAD</td>
                    </tr>
                    <tr class="excel-meta">
                        <td colspan="8">Periode: ${periodeStr} | Status: ${statusStr} | Total Omset: ${totalOmsetStr}</td>
                    </tr>
                    <tr class="excel-head">
                        <th style="text-align:center;">No</th>
                        <th>No. Pesanan</th>
                        <th>Tanggal Transaksi</th>
                        <th>Nama Pelanggan</th>
                        <th>Rincian Menu &amp; Varian Ukuran</th>
                        <th>Status Pembayaran</th>
                        <th>Status Pesanan</th>
                        <th style="text-align:right;">Subtotal</th>
                    </tr>
                    ${tbodyHtml}
                    <tr class="excel-total">
                        <td colspan="7" style="text-align:right;">TOTAL REKAPITULASI OMSET (PESANAN SELESAI):</td>
                        <td style="text-align:right;">${totalOmsetStr}</td>
                    </tr>
                </table>
            </body>
            </html>
        `;

        const blob = new Blob(['\ufeff', htmlExcel], {
            type: 'application/vnd.ms-excel;charset=utf-8;'
        });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        const tgl = new Date().toISOString().slice(0, 10);
        link.href = url;
        link.download = `Laporan-Penjualan-SYE_LAD-${tgl}.xls`;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
    }
</script>
@endpush
