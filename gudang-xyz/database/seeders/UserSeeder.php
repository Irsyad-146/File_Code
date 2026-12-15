<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'nama' => 'Andika Alif Rachmanto',
                'email' => 'dikaAlif@gmail.com',
                'username' => 'andika_admin',
                'password' => Hash::make('admin123'),
                'kode_akses' => 'ADM-XYZ-2026',
                'peran_user' => 'admin',
                'nama_perusahaan' => 'Gudang XYZ',
            ],
            [
                'nama' => 'Sastia Rahmadani Azzahra',
                'email' => 'rarawr@gmail.com',
                'username' => 'manajerara091',
                'password' => Hash::make('manajer123'),
                'kode_akses' => 'MJR-XYZ-2026',
                'peran_user' => 'manajer',
                'nama_perusahaan' => 'Gudang XYZ',
            ],
            [
                'nama' => 'Muhammad Irsyad Athala Pasya',
                'email' => 'irsyadpasya@gmail.com',
                'username' => 'AdminIrsyad091',
                'password' => Hash::make('Akuadmin123'),
                'kode_akses' => 'ADM-XYZ-2026',
                'peran_user' => 'admin',
                'nama_perusahaan' => 'Gudang XYZ',
            ],
            [
                'nama' => 'Admin PT Indofood',
                'email' => 'indofoodcbpsuksesmakmur@yahoo.com',
                'username' => 'indofoodmaster1',
                'password' => Hash::make('supplier123'),
                'kode_akses' => 'SUP-INDF-2026',
                'peran_user' => 'supplier',
                'nama_perusahaan' => 'PT Indofood CBP Sukses Makmur Tbk',
            ],
            [
                'nama' => 'Admin PT Garudafood',
                'email' => 'garudafood@supplier.com',
                'username' => 'garudafood1',
                'password' => Hash::make('supplier123'),
                'kode_akses' => 'SUP-GRDF-2026',
                'peran_user' => 'supplier',
                'nama_perusahaan' => 'PT Garudafood Putra Putri Jaya Tbk',
            ],
            [
                'nama' => 'Admin PT Mayora Indah',
                'email' => 'mayora@supplier.com',
                'username' => 'mayoraindah1',
                'password' => Hash::make('supplier123'),
                'kode_akses' => 'SUP-MYOR-2026',
                'peran_user' => 'supplier',
                'nama_perusahaan' => 'PT Mayora Indah Tbk',
            ],
            [
                'nama' => 'Admin PT Ultra Prima Abadi',
                'email' => 'ultraprima@supplier.com',
                'username' => 'ultraprima1',
                'password' => Hash::make('supplier123'),
                'kode_akses' => 'SUP-ULTR-2026',
                'peran_user' => 'supplier',
                'nama_perusahaan' => 'PT Ultra Prima Abadi',
            ],
            [
                'nama' => 'Admin PT Sinar Sosro',
                'email' => 'sinarsosro@supplier.com',
                'username' => 'sinarsosro1',
                'password' => Hash::make('supplier123'),
                'kode_akses' => 'SUP-SOSR-2026',
                'peran_user' => 'supplier',
                'nama_perusahaan' => 'PT Sinar Sosro',
            ],
            [
                'nama' => 'Admin PT Santos Jaya Abadi',
                'email' => 'santosjaya@supplier.com',
                'username' => 'santosjaya1',
                'password' => Hash::make('supplier123'),
                'kode_akses' => 'SUP-SNTS-2026',
                'peran_user' => 'supplier',
                'nama_perusahaan' => 'PT Santos Jaya Abadi',
            ],
            [
                'nama' => 'Admin PT Lasallefood',
                'email' => 'lasallefood@supplier.com',
                'username' => 'lasallefood1',
                'password' => Hash::make('supplier123'),
                'kode_akses' => 'SUP-LSFD-2026',
                'peran_user' => 'supplier',
                'nama_perusahaan' => 'PT Lasallefood Indonesia',
            ],
            [
                'nama' => 'Admin PT Enseval',
                'email' => 'ensevalputeramegatrading@gmail.com',
                'username' => 'ensevalmaster01',
                'password' => Hash::make('distributor123'),
                'kode_akses' => 'DST-ENSV-2026',
                'peran_user' => 'distributor',
                'nama_perusahaan' => 'PT Enseval Putera Megatrading Tbk',
            ],
            [
                'nama' => 'Admin PT Tigaraksa',
                'email' => 'tigaraksa@distributor.com',
                'username' => 'tigaraksa01',
                'password' => Hash::make('distributor123'),
                'kode_akses' => 'DST-TGRS-2026',
                'peran_user' => 'distributor',
                'nama_perusahaan' => 'PT Tigaraksa Satria Tbk',
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}