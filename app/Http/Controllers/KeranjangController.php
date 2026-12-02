<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KeranjangController extends Controller
{
    // Hitung harga berdasarkan varian ukuran cup
    public static function hitungHargaVarian($hargaDasar, $varian)
    {
        switch ($varian) {
            case 'Small 250ml':
                return round($hargaDasar * 0.8);
            case 'Large 500ml':
                return round($hargaDasar * 1.35);
            case 'Family Pack':
                return round($hargaDasar * 2.0);
            case 'Medium 350ml':
            default:
                return $hargaDasar;
        }
    }

    // Tampilkan Halaman Keranjang Belanja
    public function index()
    {
        $keranjangs = Keranjang::where('user_id', Auth::id())
            ->with('menu.kategori')
            ->latest()
            ->get();

        $totalBelanja = $keranjangs->sum('subtotal');
        $cartCount = $keranjangs->sum('jumlah');

        return view('pembeli.keranjang', compact('keranjangs', 'totalBelanja', 'cartCount'));
    }

    // Tambah Produk ke Keranjang (dari Modal Pilihan Ukuran)
    public function store(Request $request)
    {
        $request->validate([
            'menu_id'       => 'required|exists:menus,id',
            'varian_ukuran' => 'required|in:Small 250ml,Medium 350ml,Large 500ml,Family Pack',
            'jumlah'        => 'required|integer|min:1|max:50',
        ]);

        $menu = Menu::findOrFail($request->menu_id);
        $varian = $request->varian_ukuran;
        $jumlah = (int) $request->jumlah;

        // Cek stok produk
        if ($menu->stok < $jumlah) {
            return back()->with('error', "Maaf, stok {$menu->nama_menu} tidak mencukupi (tersisa {$menu->stok}).");
        }

        $hargaVarian = self::hitungHargaVarian($menu->harga, $varian);
        $subtotal = $hargaVarian * $jumlah;

        // Cek apakah item dengan menu dan varian sama sudah ada di keranjang user
        $existing = Keranjang::where('user_id', Auth::id())
            ->where('menu_id', $menu->id)
            ->where('varian_ukuran', $varian)
            ->first();

        if ($existing) {
            $newJumlah = $existing->jumlah + $jumlah;
            $existing->update([
                'jumlah'   => $newJumlah,
                'subtotal' => $hargaVarian * $newJumlah,
            ]);
        } else {
            Keranjang::create([
                'user_id'       => Auth::id(),
                'menu_id'       => $menu->id,
                'varian_ukuran' => $varian,
                'jumlah'        => $jumlah,
                'subtotal'      => $subtotal,
            ]);
        }

        return redirect()->route('keranjang')->with('success', "{$menu->nama_menu} ({$varian}) berhasil ditambahkan ke keranjang!");
    }

    // Update Jumlah Item Keranjang (+ / -)
    public function update(Request $request, $id)
    {
        $keranjang = Keranjang::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $aksi = $request->get('aksi');

        if ($aksi === 'tambah') {
            if ($keranjang->menu->stok <= $keranjang->jumlah) {
                return back()->with('error', 'Jumlah melebihi stok yang tersedia.');
            }
            $keranjang->jumlah += 1;
        } elseif ($aksi === 'kurang') {
            $keranjang->jumlah -= 1;
        }

        if ($keranjang->jumlah <= 0) {
            $keranjang->delete();
            return back()->with('success', 'Item berhasil dihapus dari keranjang.');
        }

        $hargaVarian = self::hitungHargaVarian($keranjang->menu->harga, $keranjang->varian_ukuran);
        $keranjang->subtotal = $hargaVarian * $keranjang->jumlah;
        $keranjang->save();

        return back()->with('success', 'Kuantitas keranjang berhasil diperbarui.');
    }

    // Hapus Item dari Keranjang
    public function destroy($id)
    {
        $keranjang = Keranjang::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $keranjang->delete();

        return back()->with('success', 'Item berhasil dihapus dari keranjang.');
    }
}
