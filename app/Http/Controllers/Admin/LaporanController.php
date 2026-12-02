<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    // Tampilkan Halaman Rekapitulasi Laporan Penjualan
    public function index(Request $request)
    {
        $tglMulai = $request->get('tanggal_mulai', $request->get('tgl_mulai', date('Y-m-01')));
        $tglSelesai = $request->get('tanggal_selesai', $request->get('tgl_selesai', date('Y-m-d')));
        $statusFilter = $request->get('status', 'Selesai');

        $query = Pesanan::with(['user', 'detailPesanans.menu', 'pembayaranQris'])
            ->whereDate('tgl_pesanan', '>=', $tglMulai)
            ->whereDate('tgl_pesanan', '<=', $tglSelesai);

        if ($statusFilter !== 'semua') {
            $query->where('status_pesanan', $statusFilter);
        }

        $pesanans = $query->latest('tgl_pesanan')->get();

        $totalPendapatan = $pesanans->where('status_pesanan', 'Selesai')->sum('total_bayar');
        $totalPesanan = $pesanans->count();
        $totalPesananSelesai = $pesanans->where('status_pesanan', 'Selesai')->count();

        return view('admin.laporan', compact(
            'pesanans',
            'tglMulai',
            'tglSelesai',
            'statusFilter',
            'totalPendapatan',
            'totalPesanan',
            'totalPesananSelesai'
        ));
    }

    // Cetak Laporan Penjualan (Print View)
    public function cetak(Request $request)
    {
        $tglMulai = $request->get('tanggal_mulai', $request->get('tgl_mulai', date('Y-m-01')));
        $tglSelesai = $request->get('tanggal_selesai', $request->get('tgl_selesai', date('Y-m-d')));
        $statusFilter = $request->get('status', 'Selesai');

        $query = Pesanan::with(['user', 'detailPesanans.menu', 'pembayaranQris'])
            ->whereDate('tgl_pesanan', '>=', $tglMulai)
            ->whereDate('tgl_pesanan', '<=', $tglSelesai);

        if ($statusFilter !== 'semua') {
            $query->where('status_pesanan', $statusFilter);
        }

        $pesanans = $query->latest('tgl_pesanan')->get();
        $totalPendapatan = $pesanans->where('status_pesanan', 'Selesai')->sum('total_bayar');
        $totalPesanan = $pesanans->count();
        $totalPesananSelesai = $pesanans->where('status_pesanan', 'Selesai')->count();

        return view('admin.laporan.cetak', compact(
            'pesanans',
            'tglMulai',
            'tglSelesai',
            'statusFilter',
            'totalPendapatan',
            'totalPesanan',
            'totalPesananSelesai'
        ));
    }
}
