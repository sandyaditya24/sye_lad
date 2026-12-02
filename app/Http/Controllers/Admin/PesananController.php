<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\PembayaranQris;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    // Tampilkan Daftar Seluruh Pesanan Pelanggan
    public function index(Request $request)
    {
        $status = $request->get('status');
        $search = $request->get('q');

        $query = Pesanan::with(['user', 'detailPesanans.menu', 'pembayaranQris'])->latest();

        if ($status && in_array($status, ['Menunggu Konfirmasi', 'Diproses', 'Siap Dikirim', 'Selesai', 'Dibatalkan'])) {
            $query->where('status_pesanan', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%")
                         ->orWhere('no_telp', 'like', "%{$search}%");
                  });
            });
        }

        $pesanans = $query->paginate(12);

        $counts = [
            'semua'     => Pesanan::count(),
            'menunggu'  => Pesanan::where('status_pesanan', 'Menunggu Konfirmasi')->count(),
            'diproses'  => Pesanan::where('status_pesanan', 'Diproses')->count(),
            'dikirim'   => Pesanan::where('status_pesanan', 'Siap Dikirim')->count(),
            'selesai'   => Pesanan::where('status_pesanan', 'Selesai')->count(),
        ];

        return view('admin.pesanan', compact('pesanans', 'status', 'search', 'counts'));
    }

    // Verifikasi Pembayaran QRIS oleh Admin
    public function verifikasiPembayaran(Request $request, $id)
    {
        $pesanan = Pesanan::with('pembayaranQris')->findOrFail($id);

        if ($pesanan->pembayaranQris) {
            $pesanan->pembayaranQris->update([
                'status_bayar' => 'Terverifikasi',
            ]);
        }

        // Otomatis ubah status pesanan menjadi Diproses jika masih Menunggu Konfirmasi
        if ($pesanan->status_pesanan === 'Menunggu Konfirmasi') {
            $pesanan->update([
                'status_pesanan' => 'Diproses',
            ]);
        }

        return back()->with('success', "Pembayaran QRIS pesanan #{$pesanan->id} berhasil diverifikasi. Pesanan kini sedang diproses.");
    }

    // Perbarui Status Progres Pesanan
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status_pesanan' => 'required|in:Menunggu Konfirmasi,Diproses,Siap Dikirim,Selesai,Dibatalkan',
        ]);

        $pesanan = Pesanan::findOrFail($id);
        $pesanan->update([
            'status_pesanan' => $request->status_pesanan,
        ]);

        return back()->with('success', "Status pesanan #{$pesanan->id} berhasil diubah menjadi {$request->status_pesanan}.");
    }
}
