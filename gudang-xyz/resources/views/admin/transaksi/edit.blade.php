@extends('layouts.app')

@section('title', 'Ubah Transaksi — Gudang XYZ')
@section('page-title', 'Ubah Data Transaksi #' . $transaksi->id_transaksi)

@section('content')
    <div class="card-gudang p-4" style="max-width: 760px;">
        <div class="mb-3 p-3 rounded-3" style="background-color: #f0f7f6;">
            <div><strong>Produk:</strong> {{ $transaksi->barang->nama_barang }}</div>
            <div><strong>Mitra:</strong> {{ $transaksi->partner->nama_perusahaan }}</div>
            <div><strong>Jenis Transaksi:</strong> {{ strtoupper($transaksi->tipe_transaksi) }}</div>
        </div>

        <form action="{{ route('admin.transaksi.update', $transaksi->id_transaksi) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="jumlah_transaksi" class="form-label">Jumlah Transaksi</label>
                    <input type="number" id="jumlah_transaksi" name="jumlah_transaksi" class="form-control" min="1" value="{{ old('jumlah_transaksi', $transaksi->jumlah_transaksi) }}" required>
                </div>

                <div class="col-md-6">
                    <label for="tanggal_transaksi" class="form-label">Tanggal Transaksi</label>
                    <input type="date" id="tanggal_transaksi" name="tanggal_transaksi" class="form-control" value="{{ old('tanggal_transaksi', $transaksi->tanggal_transaksi) }}" required>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="tanggal_expired" class="form-label">Tanggal Kedaluwarsa</label>
                    <input type="date" id="tanggal_expired" name="tanggal_expired" class="form-control" value="{{ old('tanggal_expired', $transaksi->tanggal_expired) }}">
                </div>

                <div class="col-md-6">
                    <label for="status" class="form-label">Status Transaksi</label>
                    <select id="status" name="status" class="form-select" required>
                        @foreach(['menunggu', 'diverifikasi', 'dikirim', 'diterima', 'ditolak'] as $st)
                            <option value="{{ $st }}" {{ old('status', $transaksi->status) === $st ? 'selected' : '' }}>
                                {{ ucfirst($st) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="d-flex gap-3">
                <button type="submit" class="btn btn-tosca px-4">
                    <i class="bi bi-check-lg"></i> Simpan Perubahan
                </button>
                <a href="{{ route('admin.transaksi.index') }}" class="btn btn-outline-secondary px-4">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection