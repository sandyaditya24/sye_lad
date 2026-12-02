<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Penjualan - UMKM SYE_LAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        @page {
            size: A4 portrait;
            margin: 18mm 16mm;
        }

        html, body {
            background-color: #525659;
            color: #111111;
            font-family: "Times New Roman", Times, serif;
            margin: 0;
            padding: 0;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .screen-container {
            max-width: 900px;
            margin: 20px auto;
            padding: 0 15px;
        }

        .accounting-report-box {
            background-color: #ffffff;
            padding: 18mm 16mm;
            box-sizing: border-box;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.35);
            margin: 0 auto;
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
            color: #111111;
        }

        .kop-tagline {
            font-size: 10.5pt;
            font-weight: bold;
            margin: 0 0 2px 0;
            color: #111111;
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
            color: #111111;
        }

        .subjudul-kategori {
            font-size: 10.5pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0;
            color: #111111;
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
            font-family: "Times New Roman", Times, serif;
        }

        .pdf-table th, .pdf-table td {
            border: 1px solid #333333;
            padding: 6px 7px;
            vertical-align: top;
            color: #111111;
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

        @media print {
            html, body {
                background-color: #ffffff !important;
                background: #ffffff !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .no-print {
                display: none !important;
            }

            .screen-container {
                max-width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .accounting-report-box {
                box-shadow: none !important;
                padding: 0 !important;
                width: 100% !important;
            }
        }
    </style>
</head>
<body>
    @php
        $daftarLaporan = $pesanans ?? collect();
        $totalOmsetSelesai = $totalPendapatan ?? $daftarLaporan->where('status_pesanan', 'Selesai')->sum('total_bayar');
        if (!$totalOmsetSelesai) {
            $totalOmsetSelesai = $daftarLaporan->sum(function ($item) {
                return $item->total_bayar ?? ($item->total_harga ?? ($item->total ?? 0));
            });
        }
        $tglMulai = request('tanggal_mulai', request('tgl_mulai', $tglMulai ?? date('Y-m-01')));
        $tglSelesai = request('tanggal_selesai', request('tgl_selesai', $tglSelesai ?? date('Y-m-d')));
        $statusFilter = request('status', $statusFilter ?? 'Selesai');
    @endphp

    <div class="screen-container">
        <div class="no-print mb-3 p-3 bg-white rounded-3 d-flex justify-content-between align-items-center border shadow-sm" style="font-family: system-ui, sans-serif;">
            <div>
                <strong class="text-dark"><i class="bi bi-printer me-1"></i> Pratinjau Cetak PDF &mdash; Laporan Penjualan UMKM SYE_LAD</strong>
                <div class="small text-muted">Siap cetak atau simpan sebagai PDF (A4 Portrait)</div>
            </div>
            <div class="d-flex gap-2">
                <button type="button" onclick="window.print()" class="btn btn-dark btn-sm px-4 fw-bold">
                    <i class="bi bi-printer"></i> Cetak / Simpan PDF
                </button>
                <button type="button" onclick="window.close()" class="btn btn-outline-secondary btn-sm px-3">
                    Tutup Jendela
                </button>
            </div>
        </div>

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
    </div>

    <script>
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 400);
        };
    </script>
</body>
</html>
