<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\PembayaranQris;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PesananSayaController extends Controller
{
    // Tampilkan Riwayat & Status Pesanan Pelanggan
    public function index(Request $request)
    {
        $status = $request->get('status');

        $query = Pesanan::where('user_id', Auth::id())
            ->with(['detailPesanans.menu', 'pembayaranQris'])
            ->latest();

        if ($status && in_array($status, ['Menunggu Konfirmasi', 'Diproses', 'Siap Dikirim', 'Selesai', 'Dibatalkan'])) {
            $query->where('status_pesanan', $status);
        }

        $pesanans = $query->get();
        $cartCount = \App\Models\Keranjang::where('user_id', Auth::id())->sum('jumlah');

        return view('pembeli.pesanan', compact('pesanans', 'status', 'cartCount'));
    }

    // Unggah / Perbarui Bukti Pembayaran QRIS susulan
    public function uploadBukti(Request $request, $id)
    {
        $request->validate([
            'bukti_bayar' => 'required|image|mimes:jpeg,png,jpg|max:3072',
        ]);

        $pesanan = Pesanan::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $path = $request->file('bukti_bayar')->store('bukti_qris', 'public');

        if ($pesanan->pembayaranQris) {
            $pesanan->pembayaranQris->update([
                'bukti_bayar'  => $path,
                'status_bayar' => 'Menunggu Verifikasi',
                'tgl_bayar'    => now(),
            ]);
        } else {
            PembayaranQris::create([
                'pesanan_id'   => $pesanan->id,
                'kode_qris'    => 'QRIS-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -5)),
                'bukti_bayar'  => $path,
                'nominal'      => $pesanan->total_bayar,
                'status_bayar' => 'Menunggu Verifikasi',
                'tgl_bayar'    => now(),
            ]);
        }

        return back()->with('success', 'Bukti pembayaran QRIS berhasil diunggah. Menunggu verifikasi admin.');
    }

    // Konfirmasi Pesanan Selesai oleh Pelanggan
    public function konfirmasiSelesai($id)
    {
        $pesanan = Pesanan::where('id', $id)
            ->where('user_id', Auth::id())
            ->first();

        if ($pesanan) {
            $pesanan->update(['status_pesanan' => 'Selesai']);
            return response()->json(['success' => true, 'message' => 'Pesanan berhasil dikonfirmasi selesai.']);
        }

        return response()->json(['success' => false, 'message' => 'Pesanan tidak ditemukan.'], 404);
    }
}
