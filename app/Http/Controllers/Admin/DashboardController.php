<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Tampilkan Dashboard Utama Admin
    public function index()
    {
        $totalMenu = Menu::count();
        $totalPelanggan = User::where('role', 'pelanggan')->count();
        $pesananMasuk = Pesanan::where('status_pesanan', 'Menunggu Konfirmasi')->count();
        $pesananDiproses = Pesanan::whereIn('status_pesanan', ['Diproses', 'Siap Dikirim'])->count();
        $totalOmset = Pesanan::where('status_pesanan', 'Selesai')->sum('total_bayar');

        $pesananTerbaru = Pesanan::with(['user', 'pembayaranQris', 'detailPesanans.menu'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'totalMenu',
            'totalPelanggan',
            'pesananMasuk',
            'pesananDiproses',
            'totalOmset',
            'pesananTerbaru'
        ));
    }

    // Pratinjau Katalog Menu Sisi Admin (Tetap dalam Panel Admin)
    public function pratinjau(Request $request)
    {
        $kategoriParam = $request->get('kategori', $request->get('kategori_id'));
        $search = $request->get('q');

        $query = Menu::with('kategori');

        // Filter berdasarkan kategori (baik via nama kategori maupun ID kategori)
        if ($kategoriParam && !in_array(strtolower($kategoriParam), ['semua', 'semua menu', 'all'])) {
            if (is_numeric($kategoriParam)) {
                $query->where('kategori_id', $kategoriParam);
            } else {
                $query->whereHas('kategori', function ($q) use ($kategoriParam) {
                    $q->where('nama_kategori', $kategoriParam);
                });
            }
        }

        // Filter pencarian nama menu atau deskripsi
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_menu', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $menus = $query->latest()->get();
        $kategoris = Kategori::all();
        $kategoriId = is_numeric($kategoriParam) ? $kategoriParam : null;

        return view('admin.pratinjau', compact('menus', 'kategoris', 'kategoriId', 'kategoriParam', 'search'));
    }

    // Update Profil Akun Administrator
    public function updateProfil(Request $request)
    {
        $admin = auth()->user() ?? User::where('role', 'admin')->first();

        if ($admin) {
            $request->validate([
                'name'     => 'required|string|max:255',
                'email'    => 'required|email|max:255',
                'no_telp'  => 'nullable|string|max:20',
                'password' => 'nullable|string|min:6',
            ]);

            $admin->name = $request->name;
            $admin->email = $request->email;
            if ($request->has('no_telp')) {
                $admin->no_telp = $request->no_telp;
            }
            if (!empty($request->password)) {
                $admin->password = bcrypt($request->password);
            }
            $admin->save();

            return back()->with('success', 'Profil Administrator berhasil diperbarui.');
        }

        return back()->with('error', 'Akun Administrator tidak ditemukan.');
    }
}
