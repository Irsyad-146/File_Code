@extends('layouts.app')

@section('title', 'Pengajuan Stok Supplier — Gudang XYZ')
@section('page-title', 'Riwayat & Pengajuan Stok Supplier')

@section('content')
    <div class="card-gudang p-4 mb-4">
        <h2 class="h5 fw-bold mb-3">Ajukan Pasokan atau Penarikan Stok</h2>

        @if($errors->any())
            <div class="alert alert-danger border-2 mb-3">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('supplier.stok.store') }}" method="POST" class="row g-3 align-items-end">
            @csrf

            <div class="col-md-4">
                <label for="id_barang" class="form-label">Produk</label>
                <select id="id_barang" name="id_barang" class="form-select" required>
                    <option value="">Pilih Produk</option>
                    @foreach($produkSaya as $item)
                        <option value="{{ $item->id_barang }}" {{ old('id_barang') == $item->id_barang ? 'selected' : '' }}>
                            {{ $item->nama_barang }} ({{ $item->jumlah_stok }} {{ $item->satuan_barang }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label for="tipe_transaksi" class="form-label">Jenis Pengajuan</label>
                <select id="tipe_transaksi" name="tipe_transaksi" class="form-select" required>
                    <option value="masuk" {{ old('tipe_transaksi', 'masuk') === 'masuk' ? 'selected' : '' }}>Pasok Stok (Masuk)</option>
                    <option value="tarik" {{ old('tipe_transaksi') === 'tarik' ? 'selected' : '' }}>Tarik Stok</option>
                </select>
            </div>

            <div class="col-md-2">
                <label for="jumlah_transaksi" class="form-label">Jumlah</label>
                <input type="number" id="jumlah_transaksi" name="jumlah_transaksi" class="form-control" min="1" value="{{ old('jumlah_transaksi') }}" required>
            </div>

            <div class="col-md-2">
                <label for="tanggal_expired" class="form-label">Kedaluwarsa</label>
                <input type="date" id="tanggal_expired" name="tanggal_expired" class="form-control" value="{{ old('tanggal_expired') }}">
            </div>

            <div class="col-md-1 d-flex justify-content-end">
                <button type="submit" class="btn btn-tosca btn-icon" title="Kirim Pengajuan" aria-label="Kirim Pengajuan">
                    <i class="bi bi-send-fill"></i>
                </button>
            </div>
        </form>
    </div>

    <div class="card-gudang p-4">
        <h2 class="h5 fw-bold mb-3">Seluruh Riwayat Pengajuan Stok Saya</h2>
        <div class="table-responsive">
            <table class="table table-hover mb-3">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Jenis</th>
                        <th>Nama Produk</th>
                        <th class="text-end">Jumlah</th>
                        <th>Status Pengajuan</th>
                        <th>Tanggal Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayatPengajuan as $item)
                        <tr>
                            <td>#{{ $item->id_transaksi }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d M Y') }}</td>
                            <td class="text-uppercase fw-semibold">{{ $item->tipe_transaksi }}</td>
                            <td class="fw-semibold">{{ $item->barang->nama_barang }}</td>
                            <td class="angka-nominal fw-bold">{{ $item->jumlah_transaksi }} {{ $item->barang->satuan_barang }}</td>
                            <td>
                                <span class="badge-kategori badge-{{ $item->status }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td>
                                {{ $item->tanggal_admin_verifikasi ? \Carbon\Carbon::parse($item->tanggal_admin_verifikasi)->format('d M Y') : '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Belum ada data pengajuan stok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">
            <small class="text-muted">
                Menampilkan {{ $riwayatPengajuan->firstItem() ?? 0 }}–{{ $riwayatPengajuan->lastItem() ?? 0 }} dari {{ $riwayatPengajuan->total() }} pengajuan
            </small>
            <div class="paginasi-rapi">
                {{ $riwayatPengajuan->links() }}
            </div>
        </div>
    </div>
@endsection