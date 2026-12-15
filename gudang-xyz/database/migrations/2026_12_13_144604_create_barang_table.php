<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barang', function (Blueprint $table) {
            $table->id('id_barang');
            $table->foreignId('id_sub_kategori')->constrained('sub_kategori_barang', 'id_sub_kategori')->onDelete('cascade');
            $table->foreignId('id_kategori')->constrained('kategori_barang', 'id_kategori')->onDelete('cascade');
            $table->foreignId('id_supplier')->constrained('users', 'id_user')->onDelete('cascade');
            $table->string('nama_barang', 100);
            $table->string('satuan_barang', 20);
            $table->decimal('harga', 12, 2);
            $table->integer('jumlah_stok')->default(0);
            $table->date('tanggal_expired');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang');
    }
};