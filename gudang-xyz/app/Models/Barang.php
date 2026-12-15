<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id_barang';

    protected $fillable = [
        'id_sub_kategori',
        'id_kategori',
        'id_supplier',
        'nama_barang',
        'satuan_barang',
        'harga',
        'jumlah_stok',
        'tanggal_expired',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriBarang::class, 'id_kategori', 'id_kategori');
    }

    public function subKategori()
    {
        return $this->belongsTo(SubKategoriBarang::class, 'id_sub_kategori', 'id_sub_kategori');
    }

    public function supplier()
    {
        return $this->belongsTo(User::class, 'id_supplier', 'id_user');
    }

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'id_barang', 'id_barang');
    }
}