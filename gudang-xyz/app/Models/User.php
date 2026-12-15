<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id_user';

    protected $fillable = [
        'nama',
        'email',
        'username',
        'password',
        'kode_akses',
        'peran_user',
        'nama_perusahaan',
    ];

    protected $hidden = [
        'password',
    ];

    public function barangDipasok()
    {
        return $this->hasMany(Barang::class, 'id_supplier', 'id_user');
    }

    public function transaksiPartner()
    {
        return $this->hasMany(Transaksi::class, 'id_partner', 'id_user');
    }

    public function transaksiVerifikasi()
    {
        return $this->hasMany(Transaksi::class, 'id_user', 'id_user');
    }
}