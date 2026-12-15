<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupplierController extends Controller
{
    public function dashboard()
    {
        $idSupplier = Auth::id();

        $produkSaya = Barang::with(['kategori', 'subKategori'])
            ->where('id_supplier', $idSupplier)
            ->orderBy('nama_barang', 'asc')
            ->get();

        $riwayatPengajuan = Transaksi::with('barang')
            ->where('id_partner', $idSupplier)
            ->orderBy('tanggal_transaksi', 'desc')
            ->orderBy('id_transaksi', 'desc')
            ->take(10)
            ->get();

        $totalMenunggu = Transaksi::where('id_partner', $idSupplier)
            ->where('status', 'menunggu')
            ->count();

        $totalDiverifikasi = Transaksi::where('id_partner', $idSupplier)
            ->where('status', 'diverifikasi')
            ->count();

        return view('supplier.dashboard', compact(
            'produkSaya',
            'riwayatPengajuan',
            'totalMenunggu',
            'totalDiverifikasi'
        ));
    }

    public function stok()
    {
        $idSupplier = Auth::id();

        $produkSaya = Barang::with(['kategori', 'subKategori'])
            ->where('id_supplier', $idSupplier)
            ->orderBy('nama_barang', 'asc')
            ->get();

        $riwayatPengajuan = Transaksi::with(['barang', 'admin'])
            ->where('id_partner', $idSupplier)
            ->orderBy('tanggal_transaksi', 'desc')
            ->orderBy('id_transaksi', 'desc')
            ->paginate(10);

        return view('supplier.stok', compact('produkSaya', 'riwayatPengajuan'));
    }

    public function storeStok(Request $request)
    {
        $validated = $request->validate([
            'id_barang' => 'required|exists:barang,id_barang',
            'tipe_transaksi' => 'required|in:masuk,tarik',
            'jumlah_transaksi' => 'required|integer|min:1',
            'tanggal_expired' => 'nullable|date',
        ], [
            'id_barang.required' => 'Produk wajib dipilih.',
            'tipe_transaksi.required' => 'Jenis pengajuan wajib dipilih.',
            'jumlah_transaksi.required' => 'Jumlah unit wajib diisi.',
            'jumlah_transaksi.min' => 'Jumlah unit minimal 1.',
        ]);

        $barang = Barang::where('id_barang', $validated['id_barang'])
            ->where('id_supplier', Auth::id())
            ->firstOrFail();

        if ($validated['tipe_transaksi'] === 'tarik' && $barang->jumlah_stok < $validated['jumlah_transaksi']) {
            return back()
                ->with('error', 'Penarikan melebihi stok gudang. Sisa stok ' . $barang->nama_barang . ': ' . $barang->jumlah_stok . ' ' . $barang->satuan_barang . '.')
                ->withInput();
        }

        Transaksi::create([
            'id_barang' => $barang->id_barang,
            'id_partner' => Auth::id(),
            'id_user' => null,
            'tipe_transaksi' => $validated['tipe_transaksi'],
            'jumlah_transaksi' => $validated['jumlah_transaksi'],
            'tanggal_expired' => $validated['tipe_transaksi'] === 'masuk'
                ? ($validated['tanggal_expired'] ?? $barang->tanggal_expired)
                : null,
            'status' => 'menunggu',
            'tanggal_transaksi' => now()->toDateString(),
            'tanggal_admin_verifikasi' => null,
        ]);

        $labelTipe = $validated['tipe_transaksi'] === 'masuk' ? 'pasokan stok masuk' : 'penarikan stok';

        return back()->with('success', 'Pengajuan ' . $labelTipe . ' untuk ' . $barang->nama_barang . ' berhasil dikirim dan menunggu verifikasi Admin.');
    }
}