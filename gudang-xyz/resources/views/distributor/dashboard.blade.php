@extends('layouts.app')

@section('title', 'Portal Distributor — Gudang XYZ')
@section('page-title', 'Portal Mitra Distributor')

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card-gudang p-4 h-100">
                <div class="text-muted fw-semibold mb-1">Produk Tersedia</div>
                <div class="fs-2 fw-bold" style="color: #0f5c53;">{{ $jumlahProdukTersedia }} Produk</div>
                <small class="text-muted">Siap dipesan dari Gudang XYZ</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-gudang p-4 h-100">
                <div class="text-muted fw-semibold mb-1">Pesanan Dalam Proses</div>
                <div class="fs-2 fw-bold text-primary">{{ $totalDalamProses }} Paket</div>
                <small class="text-muted">Menunggu, diverifikasi, atau dikirim</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-gudang p-4 h-100">
                <div class="text-muted fw-semibold mb-1">Pesanan Selesai</div>
                <div class="fs-2 fw-bold text-success">{{ $totalSelesai }} Paket</div>
                <small class="text-muted">Telah diterima di tujuan</small>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-5">
            <div class="card-gudang p-4 h-100">
                <h2 class="h5 fw-bold mb-3">Buat Permintaan Barang Keluar</h2>

                @if($errors->any())
                    <div class="alert alert-danger border-2 mb-3">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('distributor.pesan.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="id_barang" class="form-label">Pilih Produk Gudang</label>
                        <select id="id_barang" name="id_barang" class="form-select" required>
                            <option value="">Pilih Produk</option>
                            @foreach($katalogBarang as $item)
                                <option value="{{ $item->id_barang }}" {{ old('id_barang') == $item->id_barang ? 'selected' : '' }} {{ $item->jumlah_stok <= 0 ? 'disabled' : '' }}>
                                    {{ $item->nama_barang }} (Tersedia: {{ $item->jumlah_stok }} {{ $item->satuan_barang }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="jumlah_transaksi" class="form-label">Jumlah Pesanan</label>
                        <input type="number" id="jumlah_transaksi" name="jumlah_transaksi" class="form-control" min="1" value="{{ old('jumlah_transaksi') }}" placeholder="Contoh: 50" required>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-tosca btn-icon" title="Kirim Permintaan Barang" aria-label="Kirim Permintaan Barang">
                            <i class="bi bi-cart-check-fill"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card-gudang p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 fw-bold mb-0">Katalog Stok Gudang XYZ</h2>
                    <a href="{{ route('distributor.lacak') }}" class="btn btn-outline-dark btn-icon" title="Buka Pelacakan Paket" aria-label="Buka Pelacakan Paket">
                        <i class="bi bi-geo-alt-fill"></i>
                    </a>
                </div>

                <div class="table-responsive" style="max-height: 360px; overflow-y: auto;">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th class="text-end">Harga</th>
                                <th class="text-end">Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($katalogBarang as $item)
                                <tr>
                                    <td class="fw-semibold">{{ $item->nama_barang }}</td>
                                    <td>
                                        <span class="badge-kategori {{ $item->kategori->jenis_kategori === 'Makanan' ? 'badge-makanan' : 'badge-minuman' }}">
                                            {{ $item->kategori->jenis_kategori }}
                                        </span>
                                    </td>
                                    <td class="angka-nominal">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                    <td class="angka-nominal fw-bold {{ $item->jumlah_stok < 50 ? 'text-danger' : '' }}">
                                        {{ number_format($item->jumlah_stok, 0, ',', '.') }} {{ $item->satuan_barang }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="card-gudang p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 fw-bold mb-0">Pesanan Terbaru Saya</h2>
            <a href="{{ route('distributor.lacak') }}" class="btn btn-outline-primary btn-icon" title="Lacak Semua Pengiriman" aria-label="Lacak Semua Pengiriman">
                <i class="bi bi-truck"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Produk</th>
                        <th class="text-end">Jumlah</th>
                        <th>Status Pesanan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pesananTerbaru as $item)
                        <tr>
                            <td>#{{ $item->id_transaksi }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d M Y') }}</td>
                            <td class="fw-semibold">{{ $item->barang->nama_barang }}</td>
                            <td class="angka-nominal fw-bold">{{ $item->jumlah_transaksi }} {{ $item->barang->satuan_barang }}</td>
                            <td>
                                <span class="badge-kategori badge-{{ $item->status }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada permintaan barang yang tercatat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection