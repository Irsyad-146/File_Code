<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id('id_transaksi');
            $table->foreignId('id_barang')->constrained('barang', 'id_barang')->onDelete('cascade');
            $table->foreignId('id_partner')->constrained('users', 'id_user')->onDelete('cascade');
            $table->foreignId('id_user')->nullable()->constrained('users', 'id_user')->nullOnDelete();
            $table->enum('tipe_transaksi', ['masuk', 'keluar', 'tarik']);
            $table->integer('jumlah_transaksi');
            $table->date('tanggal_expired')->nullable();
            $table->enum('status', ['menunggu', 'diverifikasi', 'dikirim', 'diterima', 'ditolak'])->default('menunggu');
            $table->date('tanggal_transaksi');
            $table->date('tanggal_admin_verifikasi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};