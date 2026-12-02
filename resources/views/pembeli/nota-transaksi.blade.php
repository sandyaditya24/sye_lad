<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Transaksi - SYE_LAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background-color: #EAD0D3;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            margin: 0;
            padding: 24px 14px 40px;
            color: #1F1F1F;
        }

        .struk-top-bar {
            max-width: 410px;
            margin: 0 auto 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .btn-struk-kembali {
            background-color: #FFFFFF;
            color: #2B2B2B;
            border: 1px solid #D8B4B8;
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-struk-kembali:hover {
            background-color: #F7EBEB;
            color: #A34E54;
        }

        .btn-struk-cetak {
            background-color: #A34E54;
            color: #FFFFFF;
            border: none;
            border-radius: 8px;
            padding: 6px 14px;
            font-size: 12px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
        }

        .btn-struk-cetak:hover {
            background-color: #863B40;
        }

        /* KERTAS STRUK / NOTA VERTIKAL */
        .struk-sheet {
            max-width: 410px;
            margin: 0 auto;
            background-color: #FFFFFF;
            border-radius: 12px;
            box-shadow: 0 10px 26px rgba(102, 42, 47, 0.12);
            border: 1px solid #E5C5C9;
            padding: 26px 24px 28px;
        }

        .struk-brand-header {
            text-align: center;
            margin-bottom: 14px;
        }

        .struk-logo-circle {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background-color: #F7EBEB;
            border: 1.5px solid #DFB8BE;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            overflow: hidden;
        }

        .struk-logo-circle img {
            width: 44px;
            height: 44px;
            object-fit: contain;
        }

        .struk-store-title {
            font-size: 16px;
            font-weight: 800;
            color: #1F1F1F;
            margin: 0 0 2px;
        }

        .struk-store-sub {
            font-size: 12px;
            color: #666666;
            margin-bottom: 10px;
        }

        .struk-order-type {
            font-size: 12.5px;
            font-weight: 700;
            color: #A34E54;
            margin-bottom: 14px;
        }

        .struk-dash-divider {
            border-top: 1px dashed #CCCCCC;
            margin: 14px 0;
        }

        .struk-meta-pair {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            font-size: 12px;
            margin-bottom: 10px;
        }

        .struk-meta-pair:last-child {
            margin-bottom: 0;
        }

        .struk-meta-key {
            font-size: 11px;
            color: #777777;
            margin-bottom: 2px;
        }

        .struk-meta-val {
            font-size: 12.5px;
            font-weight: 600;
            color: #1F1F1F;
        }

        .struk-item-row {
            margin-bottom: 10px;
        }

        .struk-item-row:last-child {
            margin-bottom: 0;
        }

        .struk-item-top {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            gap: 10px;
            font-size: 12.5px;
            font-weight: 600;
            color: #1F1F1F;
        }

        .struk-item-sub {
            font-size: 11.5px;
            color: #666666;
            margin-top: 2px;
        }

        .struk-section-label {
            font-size: 12px;
            font-weight: 700;
            color: #1F1F1F;
            margin-bottom: 8px;
        }

        .struk-summary-line {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            font-size: 12.5px;
            color: #333333;
            margin-bottom: 6px;
        }

        .struk-summary-line.grand {
            margin-top: 8px;
            padding-top: 8px;
            border-top: 1px dashed #CCCCCC;
            font-size: 14px;
            font-weight: 800;
            color: #A34E54;
            margin-bottom: 0;
        }

        .struk-footer-note {
            text-align: center;
            font-size: 11.5px;
            color: #666666;
            margin-top: 14px;
            line-height: 1.5;
        }

        @media print {
            body {
                background-color: #FFFFFF !important;
                padding: 0 !important;
            }

            .no-print,
            .struk-top-bar {
                display: none !important;
            }

            .struk-sheet {
                box-shadow: none !important;
                border: none !important;
                border-radius: 0 !important;
                max-width: 100% !important;
                width: 100% !important;
                padding: 12px 16px !important;
            }

            .struk-logo-circle {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    @php
        $order = $pesanan ?? null;

        $noTrx = $order->kode_pesanan
            ?? request('no_transaksi')
            ?? ('#SYE-' . date('Ymd') . '-001');

        $tglTrx = isset($order->created_at)
            ? \Carbon\Carbon::parse($order->created_at)->translatedFormat('d M Y, H:i') . ' WIB'
            : (request('tanggal') ?? \Carbon\Carbon::now()->translatedFormat('d M Y, H:i') . ' WIB');

        $namaPelanggan = $order->nama_pelanggan
            ?? ($order->user->name ?? null)
            ?? request('nama_pelanggan')
            ?? Auth::user()->name
            ?? session('nama_user')
            ?? 'Pelanggan SYE_LAD';

        $alamatPelanggan = $order->alamat
            ?? request('alamat')
            ?? 'Jl. Merdeka No. 45';

        $jenisLayanan = $order->pengiriman
            ?? request('pengiriman')
            ?? 'Diantar Kurir UMKM';

        $metodeBayar = $order->metode_pembayaran
            ?? request('metode')
            ?? 'QRIS Lunas';

        $statusTrx = $order->status
            ?? request('status')
            ?? 'Selesai';

        $itemsStruk = [];
        if (!empty($order->detailPesanan) && count($order->detailPesanan) > 0) {
            foreach ($order->detailPesanan as $detail) {
                $qty = (int) ($detail->jumlah ?? 1);
                $harga = (int) ($detail->harga_satuan ?? $detail->harga ?? 0);
                $subtotal = (int) ($detail->subtotal ?? ($qty * $harga));
                $itemsStruk[] = [
                    'nama' => $detail->menu->nama_menu ?? $detail->nama_menu ?? 'Salad Buah Saus Keju',
                    'varian' => $detail->varian ?? 'Medium 350ml',
                    'qty' => $qty,
                    'total' => $subtotal > 0 ? $subtotal : ($harga * $qty),
                ];
            }
        } else {
            $itemsStruk = [
                [
                    'nama' => 'Salad Buah Saus Keju',
                    'varian' => 'Medium 350ml',
                    'qty' => 2,
                    'total' => 36000,
                ],
                [
                    'nama' => 'Stuff Roti Keju Lumer',
                    'varian' => 'Reguler Box',
                    'qty' => 1,
                    'total' => 18000,
                ],
            ];
        }

        $subtotalStruk = collect($itemsStruk)->sum('total');
        $ongkirStruk = isset($order->ongkir) ? (int) $order->ongkir : 0;
        $totalStruk = isset($order->total_harga) && (int) $order->total_harga > 0
            ? (int) $order->total_harga
            : ($subtotalStruk + $ongkirStruk);
    @endphp

    <div class="struk-top-bar no-print">
        <a href="{{ route('pesanan') }}" class="btn-struk-kembali">
            <i class="bi bi-arrow-left"></i>
            <span>Kembali</span>
        </a>

        <button type="button" onclick="window.print()" class="btn-struk-cetak">
            <i class="bi bi-printer"></i>
            <span>Cetak Struk</span>
        </button>
    </div>

    <div class="struk-sheet">
        <div class="struk-brand-header">
            <div class="struk-logo-circle">
                <img src="{{ asset('images/logo.png') }}"
                     onerror="this.src='https://placehold.co/56x56/A34E54/ffffff?text=SYE'"
                     alt="Logo SYE_LAD">
            </div>
            <h1 class="struk-store-title">SYE_LAD</h1>
            <div class="struk-store-sub">Salad Buah &amp; Dessert Segar UMKM</div>
            <div class="struk-order-type" id="strukJenisLayanan">{{ $jenisLayanan }} &bull; {{ $statusTrx }}</div>
        </div>

        <div class="struk-dash-divider"></div>

        <div class="struk-meta-pair">
            <div>
                <div class="struk-meta-key">Tanggal &amp; Waktu</div>
                <div class="struk-meta-val" id="strukTanggal">{{ $tglTrx }}</div>
            </div>
            <div class="text-end">
                <div class="struk-meta-key">No. Transaksi</div>
                <div class="struk-meta-val" id="strukNoTrx">{{ $noTrx }}</div>
            </div>
        </div>

        <div class="struk-meta-pair">
            <div>
                <div class="struk-meta-key">Pelanggan</div>
                <div class="struk-meta-val" id="strukPelanggan">{{ $namaPelanggan }}</div>
            </div>
            <div class="text-end">
                <div class="struk-meta-key">Alamat</div>
                <div class="struk-meta-val" id="strukAlamat">{{ $alamatPelanggan }}</div>
            </div>
        </div>

        <div class="struk-dash-divider"></div>

        <div id="strukItemsList">
            @foreach($itemsStruk as $item)
                <div class="struk-item-row">
                    <div class="struk-item-top">
                        <span>{{ $item['nama'] }} x{{ $item['qty'] }}</span>
                        <span>Rp {{ number_format($item['total'], 0, ',', '.') }}</span>
                    </div>
                    @if(!empty($item['varian']))
                        <div class="struk-item-sub">Varian: {{ $item['varian'] }}</div>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="struk-dash-divider"></div>

        <div class="struk-section-label">Rincian Pembayaran</div>
        <div class="struk-summary-line">
            <span>Subtotal</span>
            <span id="strukSubtotal">Rp {{ number_format($subtotalStruk, 0, ',', '.') }}</span>
        </div>
        @if($ongkirStruk > 0)
            <div class="struk-summary-line">
                <span>Ongkos Kirim</span>
                <span id="strukOngkir">Rp {{ number_format($ongkirStruk, 0, ',', '.') }}</span>
            </div>
        @endif
        <div class="struk-summary-line grand">
            <span>Total</span>
            <span id="strukTotal">Rp {{ number_format($totalStruk, 0, ',', '.') }}</span>
        </div>

        <div class="struk-dash-divider"></div>

        <div class="struk-section-label">Metode Pembayaran</div>
        <div class="struk-summary-line" style="margin-bottom: 0;">
            <span id="strukMetode">{{ $metodeBayar }}</span>
            <span class="fw-bold" id="strukBayarNominal">Rp {{ number_format($totalStruk, 0, ',', '.') }}</span>
        </div>

        <div class="struk-footer-note">
            Terima kasih telah memesan di <strong>SYE_LAD</strong>.<br>
            Simpan struk ini sebagai bukti transaksi yang sah.
        </div>
    </div>

    <script>
        function rpStruk(angka) {
            return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
        }

        document.addEventListener('DOMContentLoaded', function () {
            const params = new URLSearchParams(window.location.search);
            const raw = params.get('data');
            if (!raw) return;

            try {
                const obj = JSON.parse(decodeURIComponent(raw));
                if (!obj || typeof obj !== 'object') return;

                if (obj.no_transaksi) document.getElementById('strukNoTrx').innerText = obj.no_transaksi;
                if (obj.tanggal) document.getElementById('strukTanggal').innerText = obj.tanggal;
                if (obj.nama_pelanggan) document.getElementById('strukPelanggan').innerText = obj.nama_pelanggan;
                if (obj.alamat) document.getElementById('strukAlamat').innerText = obj.alamat;
                if (obj.metode) document.getElementById('strukMetode').innerText = obj.metode;

                const layanan = obj.pengiriman || 'Diantar Kurir UMKM';
                const status = obj.status || 'Selesai';
                document.getElementById('strukJenisLayanan').innerText = `${layanan} • ${status}`;

                if (Array.isArray(obj.items) && obj.items.length > 0) {
                    const listEl = document.getElementById('strukItemsList');
                    let sub = 0;

                    listEl.innerHTML = obj.items.map(it => {
                        const qty = Number(it.qty || 1);
                        const harga = Number(it.harga || 0);
                        const total = Number(it.total || (harga * qty));
                        sub += total;

                        return `
                            <div class="struk-item-row">
                                <div class="struk-item-top">
                                    <span>${it.nama || 'Menu SYE_LAD'} x${qty}</span>
                                    <span>${rpStruk(total)}</span>
                                </div>
                                ${it.varian ? `<div class="struk-item-sub">Varian: ${it.varian}</div>` : ''}
                            </div>
                        `;
                    }).join('');

                    const totalFix = Number(obj.total || sub);
                    document.getElementById('strukSubtotal').innerText = rpStruk(sub);
                    document.getElementById('strukTotal').innerText = rpStruk(totalFix);
                    document.getElementById('strukBayarNominal').innerText = rpStruk(totalFix);
                } else if (obj.total) {
                    document.getElementById('strukSubtotal').innerText = rpStruk(obj.total);
                    document.getElementById('strukTotal').innerText = rpStruk(obj.total);
                    document.getElementById('strukBayarNominal').innerText = rpStruk(obj.total);
                }
            } catch (e) {}
        });
    </script>
</body>
</html>