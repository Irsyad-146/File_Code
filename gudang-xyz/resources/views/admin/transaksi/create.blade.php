@extends('layouts.app')

@section('title', 'Catat Transaksi Manual — Gudang XYZ')
@section('page-title', $tipe === 'masuk' ? 'Input Manual Barang Masuk' : 'Input Manual Barang Keluar')

@section('content')
    <div class="card-gudang p-4" style="max-width: 760px;">
        @if($errors->any())
            <div class="alert alert-danger border-2 mb-4">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.transaksi.store') }}" method="POST">
            @csrf
            <input type="hidden" name="tipe_transaksi" value="{{ $tipe }}">

            <div class="mb-3">
                <label for="id_barang" class="form-label">Pilih Produk</label>
                <select id="id_barang" name="id_barang" class="form-select" required>
                    <option value="">Pilih Barang</option>
                    @foreach($barangList as $item)
                        <option value="{{ $item->id_barang }}" {{ old('id_barang') == $item->id_barang ? 'selected' : '' }}>
                            {{ $item->nama_barang }} (Stok: {{ $item->jumlah_stok }} {{ $item->satuan_barang }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="id_partner" class="form-label">
                    {{ $tipe === 'masuk' ? 'Perusahaan Supplier' : 'Perusahaan Distributor' }}
                </label>
                <select id="id_partner" name="id_partner" class="form-select" required>
                    <option value="">Pilih Mitra</option>
                    @foreach($partnerList as $partner)
                        <option value="{{ $partner->id_user }}" {{ old('id_partner') == $partner->id_user ? 'selected' : '' }}>
                            {{ $partner->nama_perusahaan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="jumlah_transaksi" class="form-label">Jumlah Transaksi</label>
                    <input type="number" id="jumlah_transaksi" name="jumlah_transaksi" class="form-control" min="1" value="{{ old('jumlah_transaksi') }}" required>
                </div>

                <div class="col-md-6">
                    <label for="tanggal_transaksi" class="form-label">Tanggal Transaksi</label>
                    <input type="date" id="tanggal_transaksi" name="tanggal_transaksi" class="form-control" value="{{ old('tanggal_transaksi', date('Y-m-d')) }}" required>
                </div>
            </div>

            <div class="mb-4">
                <label for="tanggal_expired" class="form-label">Tanggal Kedaluwarsa Batch (Opsional)</label>
                <input type="date" id="tanggal_expired" name="tanggal_expired" class="form-control" value="{{ old('tanggal_expired') }}">
            </div>

            <div class="d-flex gap-3">
                <button type="submit" class="btn btn-tosca px-4">
                    <i class="bi bi-save"></i> Simpan & Perbarui Stok
                </button>
                <a href="{{ route('admin.transaksi.index') }}" class="btn btn-outline-secondary px-4">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection