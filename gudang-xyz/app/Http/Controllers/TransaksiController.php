<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $antrean = Transaksi::with(['barang', 'partner'])
            ->where('status', 'menunggu')
            ->orderBy('tanggal_transaksi', 'desc')
            ->get();

        $riwayat = $this->bangunQueryRiwayat($request)
            ->paginate(10)
            ->withQueryString();

        return view('admin.transaksi.index', compact('antrean', 'riwayat'));
    }

    public function cari(Request $request)
    {
        $riwayat = $this->bangunQueryRiwayat($request)
            ->paginate(10)
            ->withPath(route('admin.transaksi.index'))
            ->withQueryString();

        return view('admin.transaksi._table', compact('riwayat'));
    }

    public function create(Request $request)
    {
        $tipe = in_array($request->tipe, ['masuk', 'keluar']) ? $request->tipe : 'masuk';
        $barangList = Barang::orderBy('nama_barang')->get();
        $peranPartner = $tipe === 'masuk' ? 'supplier' : 'distributor';
        $partnerList = User::where('peran_user', $peranPartner)->orderBy('nama_perusahaan')->get();

        return view('admin.transaksi.create', compact('tipe', 'barangList', 'partnerList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_barang' => 'required|exists:barang,id_barang',
            'id_partner' => 'required|exists:users,id_user',
            'tipe_transaksi' => 'required|in:masuk,keluar,tarik',
            'jumlah_transaksi' => 'required|integer|min:1',
            'tanggal_transaksi' => 'required|date',
            'tanggal_expired' => 'nullable|date',
        ], [
            'id_barang.required' => 'Produk wajib dipilih.',
            'id_partner.required' => 'Mitra perusahaan wajib dipilih.',
            'jumlah_transaksi.required' => 'Jumlah transaksi wajib diisi.',
            'jumlah_transaksi.min' => 'Jumlah transaksi minimal 1.',
            'tanggal_transaksi.required' => 'Tanggal transaksi wajib diisi.',
        ]);

        $barang = Barang::findOrFail($validated['id_barang']);

        if (in_array($validated['tipe_transaksi'], ['keluar', 'tarik']) && $barang->jumlah_stok < $validated['jumlah_transaksi']) {
            return back()
                ->with('error', 'Stok ' . $barang->nama_barang . ' tidak mencukupi. Sisa stok saat ini: ' . $barang->jumlah_stok . ' ' . $barang->satuan_barang . '.')
                ->withInput();
        }

        if ($validated['tipe_transaksi'] === 'masuk') {
            $barang->increment('jumlah_stok', $validated['jumlah_transaksi']);
        } else {
            $barang->decrement('jumlah_stok', $validated['jumlah_transaksi']);
        }

        Transaksi::create([
            'id_barang' => $validated['id_barang'],
            'id_partner' => $validated['id_partner'],
            'id_user' => Auth::id(),
            'tipe_transaksi' => $validated['tipe_transaksi'],
            'jumlah_transaksi' => $validated['jumlah_transaksi'],
            'tanggal_expired' => $validated['tanggal_expired'] ?? $barang->tanggal_expired,
            'status' => 'diverifikasi',
            'tanggal_transaksi' => $validated['tanggal_transaksi'],
            'tanggal_admin_verifikasi' => now()->toDateString(),
        ]);

        return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi manual berhasil dicatat dan stok diperbarui.');
    }

    public function verifikasi($id)
    {
        $transaksi = Transaksi::with('barang')->findOrFail($id);

        if ($transaksi->status !== 'menunggu') {
            return back()->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
        }

        $barang = $transaksi->barang;

        if (in_array($transaksi->tipe_transaksi, ['keluar', 'tarik']) && $barang->jumlah_stok < $transaksi->jumlah_transaksi) {
            return back()->with('error', 'Verifikasi gagal: stok ' . $barang->nama_barang . ' hanya tersisa ' . $barang->jumlah_stok . ' ' . $barang->satuan_barang . '.');
        }

        if ($transaksi->tipe_transaksi === 'masuk') {
            $barang->increment('jumlah_stok', $transaksi->jumlah_transaksi);
        } else {
            $barang->decrement('jumlah_stok', $transaksi->jumlah_transaksi);
        }

        $transaksi->update([
            'status' => 'diverifikasi',
            'id_user' => Auth::id(),
            'tanggal_admin_verifikasi' => now()->toDateString(),
        ]);

        return back()->with('success', 'Pengajuan transaksi #' . $transaksi->id_transaksi . ' berhasil diverifikasi dan stok diperbarui.');
    }

    public function tolak($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        if ($transaksi->status !== 'menunggu') {
            return back()->with('error', 'Pengajuan ini sudah diproses sebelumnya.');
        }

        $transaksi->update([
            'status' => 'ditolak',
            'id_user' => Auth::id(),
            'tanggal_admin_verifikasi' => now()->toDateString(),
        ]);

        return back()->with('success', 'Pengajuan transaksi #' . $transaksi->id_transaksi . ' telah ditolak.');
    }

    public function ubahStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:dikirim,diterima',
        ]);

        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Status pengiriman transaksi #' . $transaksi->id_transaksi . ' diperbarui menjadi ' . strtoupper($request->status) . '.');
    }

    public function edit($id)
    {
        $transaksi = Transaksi::with(['barang', 'partner'])->findOrFail($id);
        $barangList = Barang::orderBy('nama_barang')->get();

        return view('admin.transaksi.edit', compact('transaksi', 'barangList'));
    }

    public function update(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);

        $validated = $request->validate([
            'jumlah_transaksi' => 'required|integer|min:1',
            'tanggal_transaksi' => 'required|date',
            'tanggal_expired' => 'nullable|date',
            'status' => 'required|in:menunggu,diverifikasi,dikirim,diterima,ditolak',
        ]);

        $transaksi->update($validated);

        return redirect()->route('admin.transaksi.index')->with('success', 'Data transaksi #' . $transaksi->id_transaksi . ' berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->delete();

        return redirect()->route('admin.transaksi.index')->with('success', 'Data riwayat transaksi berhasil dihapus.');
    }

    private function bangunQueryRiwayat(Request $request)
    {
        $query = Transaksi::with(['barang', 'partner', 'admin'])
            ->where('status', '!=', 'menunggu');

        if ($request->filled('cari')) {
            $kata = $request->cari;
            $query->where(function ($q) use ($kata) {
                $q->where('tipe_transaksi', 'like', '%' . $kata . '%')
                    ->orWhere('status', 'like', '%' . $kata . '%')
                    ->orWhere('tanggal_transaksi', 'like', '%' . $kata . '%')
                    ->orWhereHas('barang', function ($b) use ($kata) {
                        $b->where('nama_barang', 'like', '%' . $kata . '%');
                    })
                    ->orWhereHas('partner', function ($p) use ($kata) {
                        $p->where('nama_perusahaan', 'like', '%' . $kata . '%');
                    });
            });
        }

        if ($request->filled('tipe')) {
            $query->where('tipe_transaksi', $request->tipe);
        }

        return $query->orderBy('tanggal_transaksi', 'desc')->orderBy('id_transaksi', 'desc');
    }
}