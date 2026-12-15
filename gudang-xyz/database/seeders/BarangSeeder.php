<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barang;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $barang = [
            [
                'id_kategori' => 1,
                'id_sub_kategori' => 1,
                'id_supplier' => 3,
                'nama_barang' => 'Chitato Sapi Panggang 68g',
                'satuan_barang' => 'dus',
                'harga' => 144000,
                'jumlah_stok' => 240,
                'tanggal_expired' => '2027-05-12',
            ],
            [
                'id_kategori' => 1,
                'id_sub_kategori' => 2,
                'id_supplier' => 3,
                'nama_barang' => 'Indomie Goreng Original 85g',
                'satuan_barang' => 'dus',
                'harga' => 116000,
                'jumlah_stok' => 320,
                'tanggal_expired' => '2027-08-18',
            ],
            [
                'id_kategori' => 1,
                'id_sub_kategori' => 3,
                'id_supplier' => 3,
                'nama_barang' => 'Minyak Goreng Bimoli Pouch 2L',
                'satuan_barang' => 'dus',
                'harga' => 210000,
                'jumlah_stok' => 220,
                'tanggal_expired' => '2027-11-18',
            ],
            [
                'id_kategori' => 1,
                'id_sub_kategori' => 2,
                'id_supplier' => 3,
                'nama_barang' => 'Pop Mie Rasa Ayam Bawang 75g',
                'satuan_barang' => 'dus',
                'harga' => 124000,
                'jumlah_stok' => 190,
                'tanggal_expired' => '2027-06-30',
            ],
            [
                'id_kategori' => 1,
                'id_sub_kategori' => 1,
                'id_supplier' => 4,
                'nama_barang' => 'Garuda Kacang Panggang 140g',
                'satuan_barang' => 'dus',
                'harga' => 118000,
                'jumlah_stok' => 180,
                'tanggal_expired' => '2027-04-03',
            ],
            [
                'id_kategori' => 1,
                'id_sub_kategori' => 1,
                'id_supplier' => 5,
                'nama_barang' => 'Roma Biskuit Kelapa 300g',
                'satuan_barang' => 'karton',
                'harga' => 132000,
                'jumlah_stok' => 95,
                'tanggal_expired' => '2027-03-21',
            ],
            [
                'id_kategori' => 1,
                'id_sub_kategori' => 1,
                'id_supplier' => 6,
                'nama_barang' => 'Tango Wafer Cokelat 110g',
                'satuan_barang' => 'karton',
                'harga' => 108000,
                'jumlah_stok' => 18,
                'tanggal_expired' => '2027-01-14',
            ],
            [
                'id_kategori' => 2,
                'id_sub_kategori' => 4,
                'id_supplier' => 7,
                'nama_barang' => 'Teh Botol Sosro Kotak 250ml',
                'satuan_barang' => 'dus',
                'harga' => 82000,
                'jumlah_stok' => 275,
                'tanggal_expired' => '2027-07-10',
            ],
            [
                'id_kategori' => 2,
                'id_sub_kategori' => 5,
                'id_supplier' => 8,
                'nama_barang' => 'Kapal Api Special Mix 24g',
                'satuan_barang' => 'karton',
                'harga' => 165000,
                'jumlah_stok' => 145,
                'tanggal_expired' => '2027-10-05',
            ],
            [
                'id_kategori' => 2,
                'id_sub_kategori' => 6,
                'id_supplier' => 9,
                'nama_barang' => 'Marjan Boudoin Cocopandan 460ml',
                'satuan_barang' => 'karton',
                'harga' => 240000,
                'jumlah_stok' => 130,
                'tanggal_expired' => '2027-09-09',
            ],
        ];

        foreach ($barang as $item) {
            Barang::create($item);
        }
    }
}