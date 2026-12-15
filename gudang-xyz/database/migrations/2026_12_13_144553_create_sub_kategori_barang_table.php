<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sub_kategori_barang', function (Blueprint $table) {
            $table->id('id_sub_kategori');
            $table->foreignId('id_kategori')->constrained('kategori_barang', 'id_kategori')->onDelete('cascade');
            $table->string('nama_sub_kategori', 100);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sub_kategori_barang');
    }
};