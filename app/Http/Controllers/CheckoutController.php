<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\Pesanan;
use App\Models\DetailPesanan;
use App\Models\PembayaranQris;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    // Tampilkan Formulir Pengiriman & Pembayaran QRIS (Checkout)
    public function index()
    {
        $keranjangs = Keranjang::where('user_id', Auth::id())
            ->with('menu')
            ->get();

        if ($keranjangs->isEmpty()) {
            return redirect()->route('keranjang')->with('error', 'Keranjang belanja Anda masih kosong. Silakan pilih menu terlebih dahulu.');
        }

        $totalBelanja = $keranjangs->sum('subtotal');
        $cartCount = $keranjangs->sum('jumlah');
        $user = Auth::user();

        return view('pembeli.checkout', compact('keranjangs', 'totalBelanja', 'cartCount', 'user'));
    }

    // Proses Simpan Transaksi Pesanan & Unggah Bukti Bayar QRIS
    public function proses(Request $request)
    {
        $request->validate([
            'alamat_kirim' => 'required|string|min:5',
            'no_telp'      => 'required|string|min:8|max:20',
            'catatan'      => 'nullable|string|max:500',
            'bukti_bayar'  => 'nullable|image|mimes:jpeg,png,jpg|max:3072',
        ]);

        $user = Auth::user();
        $keranjangs = Keranjang::where('user_id', $user->id)->with('menu')->get();

        if ($keranjangs->isEmpty()) {
            return redirect()->route('keranjang')->with('error', 'Keranjang belanja kosong.');
        }

        // Cek ketersediaan stok
        foreach ($keranjangs as $item) {
            if ($item->menu->stok < $item->jumlah) {
                return back()->with('error', "Maaf, stok {$item->menu->nama_menu} tidak mencukupi untuk dipesan.");
            }
        }

        $totalBayar = $keranjangs->sum('subtotal');

        // Unggah foto bukti transfer/QRIS jika ada
        $buktiPath = null;
        if ($request->hasFile('bukti_bayar')) {
            $buktiPath = $request->file('bukti_bayar')->store('bukti_qris', 'public');
        }

        DB::transaction(function () use ($user, $request, $keranjangs, $totalBayar, $buktiPath) {
            // 1. Simpan Transaksi Pesanan
            $pesanan = Pesanan::create([
                'user_id'        => $user->id,
                'tgl_pesanan'    => now(),
                'total_bayar'    => $totalBayar,
                'status_pesanan' => 'Menunggu Konfirmasi',
                'alamat_kirim'   => $request->alamat_kirim,
                'catatan'        => $request->catatan,
            ]);

            // 2. Pindahkan Item Keranjang ke Detail Pesanan & Kurangi Stok
            foreach ($keranjangs as $item) {
                DetailPesanan::create([
                    'pesanan_id'    => $pesanan->id,
                    'menu_id'       => $item->menu_id,
                    'varian_ukuran' => $item->varian_ukuran,
                    'jumlah'        => $item->jumlah,
                    'subtotal'      => $item->subtotal,
                ]);

                // Kurangi stok menu
                $item->menu->decrement('stok', $item->jumlah);
            }

            // 3. Catat Pembayaran QRIS
            $kodeQris = 'QRIS-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5));
            PembayaranQris::create([
                'pesanan_id'   => $pesanan->id,
                'kode_qris'    => $kodeQris,
                'bukti_bayar'  => $buktiPath,
                'nominal'      => $totalBayar,
                'status_bayar' => $buktiPath ? 'Menunggu Verifikasi' : 'Menunggu Pembayaran',
                'tgl_bayar'    => $buktiPath ? now() : null,
            ]);

            // 4. Update data kontak user jika belum lengkap
            if (!$user->no_telp || !$user->alamat) {
                $user->update([
                    'no_telp' => $user->no_telp ?: $request->no_telp,
                    'alamat'  => $user->alamat ?: $request->alamat_kirim,
                ]);
            }

            // 5. Kosongkan Keranjang Belanja User
            Keranjang::where('user_id', $user->id)->delete();
        });

        return redirect()->route('pesanan')->with('success', 'Pesanan Anda berhasil dibuat! Mohon menunggu verifikasi pembayaran oleh Admin SYE_LAD.');
    }
}
