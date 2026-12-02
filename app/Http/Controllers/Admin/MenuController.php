<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $kategoriId = $request->get('kategori_id');
        $search = $request->get('q');

        $query = Menu::with('kategori');

        if ($kategoriId) {
            $query->where('kategori_id', $kategoriId);
        }

        if ($search) {
            $query->where('nama_menu', 'like', "%{$search}%");
        }

        $menus = $query->latest()->paginate(10);
        $kategoris = Kategori::all();

        return view('admin.produk', compact('menus', 'kategoris', 'kategoriId', 'search'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.menu.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'nama_menu'   => 'required|string|max:255',
            'deskripsi'   => 'nullable|string',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'foto'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('menu', 'public');
            $this->mirrorUploadedPhoto($fotoPath);
        }

        $menu = Menu::create([
            'kategori_id' => $request->kategori_id,
            'nama_menu'   => $request->nama_menu,
            'deskripsi'   => $request->deskripsi,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
            'foto'        => $fotoPath,
        ]);

        // Sinkronisasi ke tabel produks
        Produk::create([
            'kategori_id' => $request->kategori_id,
            'nama_produk' => $request->nama_menu,
            'deskripsi'   => $request->deskripsi,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
            'foto'        => $fotoPath,
        ]);

        return redirect()->route('admin.produk')->with('success', 'Menu produk baru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $menu = Menu::findOrFail($id);
        $kategoris = Kategori::all();
        return view('admin.menu.edit', compact('menu', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $menu = Menu::findOrFail($id);
        $oldNama = $menu->nama_menu;

        $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'nama_menu'   => 'required|string|max:255',
            'deskripsi'   => 'nullable|string',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'foto'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);

        $fotoPath = $menu->foto;
        if ($request->hasFile('foto')) {
            if ($menu->foto && Storage::disk('public')->exists($menu->foto)) {
                Storage::disk('public')->delete($menu->foto);
            }
            $fotoPath = $request->file('foto')->store('menu', 'public');
            $this->mirrorUploadedPhoto($fotoPath);
        }

        $menu->update([
            'kategori_id' => $request->kategori_id,
            'nama_menu'   => $request->nama_menu,
            'deskripsi'   => $request->deskripsi,
            'harga'       => $request->harga,
            'stok'        => $request->stok,
            'foto'        => $fotoPath,
        ]);

        // Update di tabel produks
        $produk = Produk::where('nama_produk', $oldNama)->first();
        if ($produk) {
            $produk->update([
                'kategori_id' => $request->kategori_id,
                'nama_produk' => $request->nama_menu,
                'deskripsi'   => $request->deskripsi,
                'harga'       => $request->harga,
                'stok'        => $request->stok,
                'foto'        => $fotoPath,
            ]);
        } else {
            Produk::create([
                'kategori_id' => $request->kategori_id,
                'nama_produk' => $request->nama_menu,
                'deskripsi'   => $request->deskripsi,
                'harga'       => $request->harga,
                'stok'        => $request->stok,
                'foto'        => $fotoPath,
            ]);
        }

        return redirect()->route('admin.produk')->with('success', 'Data menu produk berhasil diperbarui.');
    }

    /**
     * Memastikan file foto yang diunggah Admin tersinkronisasi ke direktori public/storage
     * dan mirror workspace agar langsung dapat dibaca oleh antarmuka Pembeli.
     */
    protected function mirrorUploadedPhoto($fotoPath)
    {
        if (empty($fotoPath)) {
            return;
        }

        try {
            $filename = basename($fotoPath);
            $source = storage_path('app/public/' . $fotoPath);

            $destinations = [
                public_path('storage/menu/' . $filename),
                public_path('images/menu/' . $filename),
                'd:/xampp/htdocs/sye_lad/storage/app/public/menu/' . $filename,
                'd:/xampp/htdocs/sye_lad/public/storage/menu/' . $filename,
                'c:/Users/SYEIRA/Downloads/LKP/sye_lad/storage/app/public/menu/' . $filename,
                'c:/Users/SYEIRA/Downloads/LKP/sye_lad/public/storage/menu/' . $filename,
            ];

            foreach ($destinations as $dest) {
                $dir = dirname($dest);
                if (!is_dir($dir)) {
                    @mkdir($dir, 0777, true);
                }
                if (file_exists($source) && realpath($source) !== realpath($dest)) {
                    @copy($source, $dest);
                }
            }
        } catch (\Throwable $e) {
            // Abaikan kesalahan silent agar alur simpan tetap berjalan lancar
        }
    }

    public function destroy($id)
    {
        $menu = Menu::find($id);
        if (!$menu) {
            return redirect()->route('admin.produk')->with('success', 'Menu produk berhasil dihapus.');
        }

        if ($menu->foto && Menu::where('foto', $menu->foto)->where('id', '!=', $menu->id)->doesntExist()) {
            if (Storage::disk('public')->exists($menu->foto)) {
                Storage::disk('public')->delete($menu->foto);
            }
        }

        $namaMenu = $menu->nama_menu;
        $menu->delete();

        if (Menu::where('nama_menu', $namaMenu)->doesntExist()) {
            Produk::where('nama_produk', $namaMenu)->delete();
        }

        return redirect()->route('admin.produk')->with('success', 'Menu produk berhasil dihapus.');
    }
}
