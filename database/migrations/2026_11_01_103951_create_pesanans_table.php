<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('pesanans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->dateTime('tgl_pesanan');
        $table->double('total_bayar');
        $table->enum('status_pesanan', [
            'Menunggu Konfirmasi',
            'Diproses',
            'Siap Dikirim',
            'Selesai',
            'Dibatalkan'
        ])->default('Menunggu Konfirmasi');
        $table->text('alamat_kirim');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};
