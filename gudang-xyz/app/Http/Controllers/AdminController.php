<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalProduk = Barang::count();
        $totalStok = Barang::sum('jumlah_stok');
        $totalAset = Barang::all()->sum(fn ($item) => $item->harga * $item->jumlah_stok);
        $antreanMenunggu = Transaksi::where('status', 'menunggu')->count();
        $restok = Barang::with(['kategori', 'supplier'])
            ->where('jumlah_stok','<', 100)
            ->orderBy('jumlah_stok', 'asc')
            ->get();

        return view('admin.dashboard', compact('totalProduk', 'totalStok', 'totalAset', 'antreanMenunggu', 'restok'));
    }
}
