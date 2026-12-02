<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Keranjang;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PembeliController extends Controller
{
    // Halaman Beranda Pembeli
    public function beranda(Request $request)
    {
        // Kategori resmi: Salad Buah, Dessert, Cemilan (tanpa Minuman)
        $kategoris = Kategori::where('nama_kategori', '!=', 'Minuman')
            ->withCount('menus')
            ->get();

        $activeKategori = $request->get('kategori');
        $search = $request->get('q');

        $query = Menu::with('kategori')->whereHas('kategori', function ($q) {
            $q->where('nama_kategori', '!=', 'Minuman');
        });

        // Filter kata kunci pencarian
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_menu', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        // Muat seluruh menu kuliner agar filter kategori instan di Beranda memiliki DOM lengkap
        $menus = $query->latest()->get();
        $cartCount = Auth::check() ? Keranjang::where('user_id', Auth::id())->sum('jumlah') : 0;

        return view('pembeli.beranda', compact('kategoris', 'menus', 'activeKategori', 'search', 'cartCount'));
    }

    // Halaman Katalog Menu Produk Lengkap & Filter Kategori
    public function produk(Request $request)
    {
        $kategoris = Kategori::where('nama_kategori', '!=', 'Minuman')->get();
        $activeKategori = $request->get('kategori');
        $search = $request->get('q');

        $query = Menu::with('kategori')->whereHas('kategori', function ($q) {
            $q->where('nama_kategori', '!=', 'Minuman');
        });

        if ($activeKategori && !in_array(strtolower($activeKategori), ['semua', 'semua menu', 'all'])) {
            $query->whereHas('kategori', function ($q) use ($activeKategori) {
                $q->where('nama_kategori', $activeKategori);
            });
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama_menu', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $menus = $query->latest()->get();
        $cartCount = Auth::check() ? Keranjang::where('user_id', Auth::id())->sum('jumlah') : 0;

        return view('pembeli.produk', compact('kategoris', 'menus', 'activeKategori', 'search', 'cartCount'));
    }

    // Halaman Profil Akun Pembeli
    public function profil()
    {
        $user = Auth::user();
        $cartCount = Keranjang::where('user_id', $user->id)->sum('jumlah');
        $totalPesanan = Pesanan::where('user_id', $user->id)->count();
        $pesananDiproses = Pesanan::where('user_id', $user->id)
            ->whereIn('status_pesanan', ['Menunggu Konfirmasi', 'Diproses', 'Siap Dikirim'])
            ->count();
        $pesananTerbaru = Pesanan::where('user_id', $user->id)
            ->with('detailPesanans.menu')
            ->latest()
            ->first();

        return view('pembeli.profil', compact('user', 'cartCount', 'totalPesanan', 'pesananDiproses', 'pesananTerbaru'));
    }

    // Update Profil Akun
    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'nullable|email|max:255|unique:users,email,' . $user->id,
            'no_telp' => 'nullable|string|max:20',
            'alamat'  => 'nullable|string|max:500',
        ]);

        $data = [
            'name'    => $request->name,
            'no_telp' => $request->no_telp,
        ];
        if ($request->filled('email')) {
            $data['email'] = $request->email;
        }
        if ($request->has('alamat')) {
            $data['alamat'] = $request->alamat;
        }

        $user->update($data);

        return back()->with('success', 'Data profil Anda berhasil diperbarui.');
    }
}
