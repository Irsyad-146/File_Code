<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KategoriBarang;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        KategoriBarang::create(['jenis_kategori' => 'Makanan']);
        KategoriBarang::create(['jenis_kategori' => 'Minuman']);
    }
}