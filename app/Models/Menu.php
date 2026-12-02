<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'menus';

    protected $fillable = [
        'kategori_id',
        'nama_menu',
        'deskripsi',
        'harga',
        'stok',
        'foto'
    ];

    protected $appends = ['foto_url'];

    public function getFotoUrlAttribute()
    {
        if (empty($this->foto)) {
            return asset('images/logo.png');
        }

        // 1. URL eksternal (http:// atau https://)
        if (str_starts_with($this->foto, 'http://') || str_starts_with($this->foto, 'https://')) {
            return $this->foto;
        }

        $clean = ltrim($this->foto, '/\\');

        // 2. Berkas langsung di public/ (misal 'images/salad-buah-200ml.png')
        if (file_exists(public_path($clean))) {
            return asset($clean);
        }

        // 3. Berkas di public/images/ (misal 'salad-buah-200ml.png')
        if (file_exists(public_path('images/' . $clean))) {
            return asset('images/' . $clean);
        }

        // 4. Berkas di public/storage/ (misal hasil upload admin 'menu/xxx.png')
        if (file_exists(public_path('storage/' . $clean))) {
            return asset('storage/' . $clean);
        }

        // 5. Berkas di storage/app/public/
        if (file_exists(storage_path('app/public/' . $clean))) {
            return asset('storage/' . $clean);
        }

        // 6. Jika path diawali 'menu/' (upload admin)
        if (str_starts_with($clean, 'menu/')) {
            return asset('storage/' . $clean);
        }

        return asset('images/' . $clean);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function detailPesanans()
    {
        return $this->hasMany(DetailPesanan::class, 'menu_id');
    }

    public function keranjangs()
    {
        return $this->hasMany(Keranjang::class, 'menu_id');
    }
}
