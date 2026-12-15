<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DistributorController extends Controller
{
    public function dashboard()
    {
        $idDistributor = Auth::id();

        $katalogBarang = Barang::with(['kategori', 'subKategori'])
            ->orderBy('nama_barang', 'asc')
            ->get();

        $pesananTerbaru = Transaksi::with('barang')
            ->where('id_partner', $idDistributor)
            ->where('tipe_transaksi', 'keluar')
            ->orderBy('tanggal_transaksi', 'desc')
            ->orderBy('id_transaksi', 'desc')
            ->take(8)
            ->get();

        $totalDalamProses = Transaksi::where('id_partner', $idDistributor)
            ->where('tipe_transaksi', 'keluar')
            ->whereIn('status', ['menunggu', 'diverifikasi', 'dikirim'])
            ->count();

        $totalSelesai = Transaksi::where('id_partner', $idDistributor)
            ->where('tipe_transaksi', 'keluar')
            ->where('status', 'diterima')
            ->count();
        
        $jumlahProdukTersedia = $katalogBarang->where('jumlah_stok', '>', 0)->count();
            return view ('distributor.dashboard', compact(
                'katalogBarang',
                'jumlahProdukTersedia',
                'pesananTerbaru',
                'totalDalamProses',
                'totalSelesai'
            ));

        return view('distributor.dashboard', compact(
            'katalogBarang',
            'pesananTerbaru',
            'totalDalamProses',
            'totalSelesai'
        ));
    }

    public function lacak(Request $request)
    {
        $idDistributor = Auth::id();

        $query = Transaksi::with(['barang', 'admin'])
            ->where('id_partner', $idDistributor)
            ->where('tipe_transaksi', 'keluar');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pengiriman = $query->orderBy('tanggal_transaksi', 'desc')
            ->orderBy('id_transaksi', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('distributor.lacak', compact('pengiriman'));
    }

    public function storePesanan(Request $request)
    {
        $validated = $request->validate([
            'id_barang' => 'required|exists:barang,id_barang',
            'jumlah_transaksi' => 'required|integer|min:1',
        ], [
            'id_barang.required' => 'Produk yang dipesan wajib dipilih.',
            'jumlah_transaksi.required' => 'Jumlah pesanan wajib diisi.',
            'jumlah_transaksi.min' => 'Jumlah pesanan minimal 1.',
        ]);

        $barang = Barang::findOrFail($validated['id_barang']);

        if ($barang->jumlah_stok < $validated['jumlah_transaksi']) {
            return back()
                ->with('error', 'Stok ' . $barang->nama_barang . ' tidak mencukupi. Tersedia: ' . $barang->jumlah_stok . ' ' . $barang->satuan_barang . '.')
                ->withInput();
        }

        Transaksi::create([
            'id_barang' => $barang->id_barang,
            'id_partner' => Auth::id(),
            'id_user' => null,
            'tipe_transaksi' => 'keluar',
            'jumlah_transaksi' => $validated['jumlah_transaksi'],
            'tanggal_expired' => $barang->tanggal_expired,
            'status' => 'menunggu',
            'tanggal_transaksi' => now()->toDateString(),
            'tanggal_admin_verifikasi' => null,
        ]);

        return back()->with('success', 'Permintaan barang ' . $barang->nama_barang . ' (' . $validated['jumlah_transaksi'] . ' ' . $barang->satuan_barang . ') berhasil diajukan ke Admin.');
    }
}