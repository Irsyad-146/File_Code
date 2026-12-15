<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubKategoriBarang extends Model
{
    protected $table = 'sub_kategori_barang';
    protected $primaryKey = 'id_sub_kategori';

    protected $fillable = [
        'id_kategori',
        'nama_sub_kategori',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriBarang::class, 'id_kategori', 'id_kategori');
    }

    public function barang()
    {
        return $this->hasMany(Barang::class, 'id_sub_kategori', 'id_sub_kategori');
    }
}