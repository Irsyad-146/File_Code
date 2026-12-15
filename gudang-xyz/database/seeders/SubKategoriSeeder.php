<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SubKategoriBarang;

class SubKategoriSeeder extends Seeder
{
    public function run(): void
    {
        $subKategori = [
            ['id_kategori' => 1, 'nama_sub_kategori' => 'Snack'],
            ['id_kategori' => 1, 'nama_sub_kategori' => 'Makanan Instan'],
            ['id_kategori' => 1, 'nama_sub_kategori' => 'Bahan Pokok'],
            ['id_kategori' => 2, 'nama_sub_kategori' => 'Minuman Kemasan Siap Minum (Ready-to-go)'],
            ['id_kategori' => 2, 'nama_sub_kategori' => 'Minuman Serbuk'],
            ['id_kategori' => 2, 'nama_sub_kategori' => 'Minuman Konsentrat / Sirup'],
        ];

        foreach ($subKategori as $item) {
            SubKategoriBarang::create($item);
        }
    }
}