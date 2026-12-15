<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriBarang extends Model
{
    protected $table = 'kategori_barang';
    protected $primaryKey = 'id_kategori';

    protected $fillable = [
        'jenis_kategori',
    ];

    public function subKategori()
    {
        return $this->hasMany(SubKategoriBarang::class, 'id_kategori', 'id_kategori');
    }

    public function barang()
    {
        return $this->hasMany(Barang::class, 'id_kategori', 'id_kategori');
    }
}