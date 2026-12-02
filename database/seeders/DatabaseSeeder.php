<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kategori;
use App\Models\Menu;
use App\Models\Produk;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Pengguna (Admin & Pelanggan)
        User::updateOrCreate(
            ['email' => 'admin@syelad.com'],
            [
                'name'     => 'Admin SYE_LAD',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
                'no_telp'  => '081234567890',
                'alamat'   => 'Jl. Raya UMKM SYE_LAD No. 1, Kota Medan',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pelanggan@gmail.com'],
            [
                'name'     => 'Pelanggan Uji Coba',
                'password' => Hash::make('password123'),
                'role'     => 'pelanggan',
                'no_telp'  => '089876543210',
                'alamat'   => 'Jl. Merdeka No. 10, Kota Medan',
            ]
        );

        // 2. Bersihkan kategori dan produk Minuman agar 100% sinkron dengan Bab 4 Laporan KP
        $minumanKat = Kategori::where('nama_kategori', 'Minuman')->first();
        if ($minumanKat) {
            Menu::where('kategori_id', $minumanKat->id)->delete();
            Produk::where('kategori_id', $minumanKat->id)->delete();
            $minumanKat->delete();
        }

        // Hapus juga menu minuman berdasarkan nama jika tersisa
        Menu::whereIn('nama_menu', ['Jus Mangga Arumanis Murni', 'Alpukat Kocok Keju Spesial'])->delete();
        Produk::whereIn('nama_produk', ['Jus Mangga Arumanis Murni', 'Alpukat Kocok Keju Spesial'])->delete();

        // 3. Daftar 3 Kategori Resmi sesuai Bab 4 Laporan Kerja Praktik
        $kategoriList = [
            'Salad Buah',
            'Dessert',
            'Cemilan',
        ];

        $kategoriMap = [];
        foreach ($kategoriList as $namaKat) {
            $kat = Kategori::updateOrCreate(
                ['nama_kategori' => $namaKat],
                ['nama_kategori' => $namaKat]
            );
            $kategoriMap[$namaKat] = $kat->id;
        }

        // Hapus kategori lain yang tidak ada dalam daftar resmi
        Kategori::whereNotIn('nama_kategori', $kategoriList)->delete();

        // 4. Katalog Menu Produk Resmi UMKM SYE_LAD Sesuai Laporan Kerja Praktik
        $produkList = [
            // Kategori: Salad Buah
            [
                'kategori'  => 'Salad Buah',
                'nama'      => 'Salad Buah Saus Keju Special',
                'deskripsi' => 'Perpaduan apel fuji, melon, anggur, pir, nata de coco dengan saus keju gurih creamy dan taburan keju cheddar melimpah.',
                'harga'     => 20000,
                'stok'      => 30,
                'foto'      => 'salad-buah-300ml.png',
            ],
            [
                'kategori'  => 'Salad Buah',
                'nama'      => 'Salad Buah Creamy Yogurt Fresh',
                'deskripsi' => 'Salad buah segar alami dipadu saus yogurt manis asam menyegarkan, rendah kalori dan kaya nutrisi.',
                'harga'     => 22000,
                'stok'      => 25,
                'foto'      => 'salad-buah-200ml.png',
            ],
            [
                'kategori'  => 'Salad Buah',
                'nama'      => 'Salad Buah Saus Cokelat Lumer',
                'deskripsi' => 'Potongan buah manis segar disiram saus cokelat lumer premium dan taburan keju parut gurih.',
                'harga'     => 23000,
                'stok'      => 20,
                'foto'      => 'salad-buah-400ml.png',
            ],

            // Varian Ukuran Salad Buah (Sinkronisasi Foto public/images)
            [
                'kategori'  => 'Salad Buah',
                'nama'      => 'Salad Buah 200ml',
                'deskripsi' => 'Porsi personal praktis hemat dengan aneka potongan buah segar dan siraman saus spesial SYE_LAD.',
                'harga'     => 15000,
                'stok'      => 30,
                'foto'      => 'salad-buah-200ml.png',
            ],
            [
                'kategori'  => 'Salad Buah',
                'nama'      => 'Salad Buah 300ml',
                'deskripsi' => 'Porsi standar medium paling favorit dengan limpahan buah segar pilihan dan keju parut gurih.',
                'harga'     => 20000,
                'stok'      => 25,
                'foto'      => 'salad-buah-300ml.png',
            ],
            [
                'kategori'  => 'Salad Buah',
                'nama'      => 'Salad Buah 400ml / 450ml',
                'deskripsi' => 'Porsi besar ekstra buah segar dipadu kelezatan saus creamy spesial UMKM SYE_LAD.',
                'harga'     => 25000,
                'stok'      => 20,
                'foto'      => 'salad-buah-400ml.png',
            ],
            [
                'kategori'  => 'Salad Buah',
                'nama'      => 'Salad Buah 450ml / 500ml',
                'deskripsi' => 'Porsi jumbo puas kaya nutrisi dengan aneka potongan buah segar dan topping keju melimpah.',
                'harga'     => 30000,
                'stok'      => 20,
                'foto'      => 'salad-buah-450ml.png',
            ],

            // Varian Jelly Salad (Masuk Kategori Salad Buah)
            [
                'kategori'  => 'Salad Buah',
                'nama'      => 'Jelly Salad 200ml',
                'deskripsi' => 'Jelly aneka rasa buah kenyal segar dalam kemasan cup 200ml dengan kuah susu keju manis gurih.',
                'harga'     => 15000,
                'stok'      => 25,
                'foto'      => 'jelly-buah-200ml.png',
            ],
            [
                'kategori'  => 'Salad Buah',
                'nama'      => 'Jelly Salad 300ml',
                'deskripsi' => 'Jelly aneka buah kenyal segar dalam kemasan cup 300ml disiram saus creamy lezat khas SYE_LAD.',
                'harga'     => 18000,
                'stok'      => 25,
                'foto'      => 'jelly-buah-300ml.png',
            ],
            [
                'kategori'  => 'Salad Buah',
                'nama'      => 'Jelly Salad Creamy Cheese',
                'deskripsi' => 'Perpaduan jelly aneka rasa buah yang kenyal disiram kuah susu keju creamy manis khas SYE_LAD.',
                'harga'     => 18000,
                'stok'      => 25,
                'foto'      => 'jelly-buah-300ml.png',
            ],

            // Kategori: Dessert (Hanya Stuff Roti dan Singkong Thailand)
            [
                'kategori'  => 'Dessert',
                'nama'      => 'Stuf Roti Keju Lumer',
                'deskripsi' => 'Roti tawar lembut disiram vla santan susu kental manis harum pandan dengan taburan keju melimpah.',
                'harga'     => 18000,
                'stok'      => 20,
                'foto'      => 'https://images.unsplash.com/photo-1541781774459-bb2af2f05b55?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'kategori'  => 'Dessert',
                'nama'      => 'Singkong Thailand Manis Gurih',
                'deskripsi' => 'Singkong empuk pulen dimasak manis dengan saus vla santan kental gurih legit.',
                'harga'     => 16000,
                'stok'      => 20,
                'foto'      => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=600&q=80',
            ],

            // Kategori: Cemilan (Sesuai Bab 4 Laporan KP)
            [
                'kategori'  => 'Cemilan',
                'nama'      => 'Basreng Chilli Oil Daun Jeruk',
                'deskripsi' => 'Bakso goreng renyah bumbu chilli oil pedas gurih dengan aroma khas daun jeruk segar.',
                'harga'     => 15000,
                'stok'      => 30,
                'foto'      => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=600&q=80',
            ],
            [
                'kategori'  => 'Cemilan',
                'nama'      => 'Dimsum Ayam Udang Kukus',
                'deskripsi' => 'Dimsum homemade lezat dengan isian daging ayam dan udang cincang gurih disajikan dengan saus cocolan.',
                'harga'     => 20000,
                'stok'      => 35,
                'foto'      => 'https://images.unsplash.com/photo-1496116218417-1a781b1c416c?auto=format&fit=crop&w=600&q=80',
            ],
        ];

        foreach ($produkList as $item) {
            $katId = $kategoriMap[$item['kategori']] ?? 1;

            // Simpan ke tabel menus
            Menu::updateOrCreate(
                ['nama_menu' => $item['nama']],
                [
                    'kategori_id' => $katId,
                    'nama_menu'   => $item['nama'],
                    'deskripsi'   => $item['deskripsi'],
                    'harga'       => $item['harga'],
                    'stok'        => $item['stok'],
                    'foto'        => $item['foto'],
                ]
            );

            // Simpan juga ke tabel produks
            Produk::updateOrCreate(
                ['nama_produk' => $item['nama']],
                [
                    'kategori_id' => $katId,
                    'nama_produk' => $item['nama'],
                    'deskripsi'   => $item['deskripsi'],
                    'harga'       => $item['harga'],
                    'stok'        => $item['stok'],
                    'foto'        => $item['foto'],
                ]
            );
        }
    }
}
