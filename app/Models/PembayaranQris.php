<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PembayaranQris extends Model
{
    use HasFactory;

    protected $table = 'pembayaran_qris';

    protected $fillable = [
        'pesanan_id',
        'kode_qris',
        'bukti_bayar',
        'nominal',
        'status_bayar',
        'tgl_bayar',
    ];

    protected $casts = [
        'tgl_bayar' => 'datetime',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }
}
