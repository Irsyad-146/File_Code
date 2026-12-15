<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\KategoriBarang;
use App\Models\SubKategoriBarang;
use App\Models\User;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $kategoriList = KategoriBarang::all();
        $query = Barang::with(['kategori', 'subKategori', 'supplier']);

        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        if ($request->filled('cari')) {
            $kata = $request->cari;
            $query->where('nama_barang', 'like', '%' . $kata . '%');
        }

        $barang = $query->orderBy('id_barang', 'asc')->get();

        return view('admin.barang.index', compact('barang', 'kategoriList'));
    }

    public function create()
    {
        $kategoriList = KategoriBarang::all();
        $subKategoriList = SubKategoriBarang::all();
        $supplierList = User::where('peran_user', 'supplier')->orderBy('nama_perusahaan')->get();

        return view('admin.barang.create', compact('kategoriList', 'subKategoriList', 'supplierList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:100|unique:barang,nama_barang,' . $id . ',id_barang',
            'id_kategori' => 'required|exists:kategori_barang,id_kategori',
            'id_sub_kategori' => 'required|exists:sub_kategori_barang,id_sub_kategori',
            'id_supplier' => 'required|exists:users,id_user',
            'satuan_barang' => 'required|string|max:20',
            'harga' => 'required|numeric|min:0',
            'jumlah_stok' => 'required|integer|min:0',
            'tanggal_expired' => 'required|date',
        ], [
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'nama_barang.unique' => 'Nama barang sudah terdaftar di katalog.',
            'id_kategori.required' => 'Kategori wajib dipilih.',
            'id_sub_kategori.required' => 'Sub-kategori wajib dipilih.',
            'id_supplier.required' => 'Supplier wajib dipilih.',
            'satuan_barang.required' => 'Satuan barang wajib diisi.',
            'harga.required' => 'Harga satuan wajib diisi.',
            'jumlah_stok.required' => 'Jumlah stok awal wajib diisi.',
            'tanggal_expired.required' => 'Tanggal kedaluwarsa wajib diisi.',
        ]);

        Barang::create($validated);

        return redirect()->route('admin.barang.index')->with('success', 'Data barang baru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        $kategoriList = KategoriBarang::all();
        $subKategoriList = SubKategoriBarang::all();
        $supplierList = User::where('peran_user', 'supplier')->orderBy('nama_perusahaan')->get();

        return view('admin.barang.edit', compact('barang', 'kategoriList', 'subKategoriList', 'supplierList'));
    }

    public function update(Request $request, $id)
    {
        $barang = Barang::findOrFail($id);

        $validated = $request->validate([
            'nama_barang' => 'required|string|max:100|unique:barang,nama_barang.' . $id . ',id_barang',
            'id_kategori' => 'required|exists:kategori_barang,id_kategori',
            'id_sub_kategori' => 'required|exists:sub_kategori_barang,id_sub_kategori',
            'id_supplier' => 'required|exists:users,id_user',
            'satuan_barang' => 'required|string|max:20',
            'harga' => 'required|numeric|min:0',
            'jumlah_stok' => 'required|integer|min:0',
            'tanggal_expired' => 'required|date',
        ]);

        $barang->update($validated);

        return redirect()->route('admin.barang.index')->with('success', 'Perubahan data barang berhasil disimpan.');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect()->route('admin.barang.index')->with('success', 'Data barang berhasil dihapus.');
    }
}