@extends('layouts.app')

@section('title', 'Dashboard Admin — Gudang XYZ')
@section('page-title', 'Ringkasan Operasional Admin')

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card-gudang p-4 h-100">
                <div class="text-muted fw-semibold mb-1">Total Jenis Produk</div>
                <div class="fs-2 fw-bold" style="color: #0f5c53;">{{ $totalProduk }} Produk</div>
                <small class="text-muted">Tercatat di katalog gudang</small>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card-gudang p-4 h-100">
                <div class="text-muted fw-semibold mb-1">Total Stok Tersedia</div>
                <div class="fs-2 fw-bold" style="color: #0f5c53;">{{ number_format($totalStok, 0, ',', '.') }}</div>
                <small class="text-muted">Gabungan dus dan karton</small>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card-gudang p-4 h-100">
                <div class="text-muted fw-semibold mb-1">Total Nilai Aset</div>
                <div class="fs-3 fw-bold" style="color: #0f5c53;">Rp {{ number_format($totalAset, 0, ',', '.') }}</div>
                <small class="text-muted">Valuasi stok aktif</small>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card-gudang p-4 h-100">
                <div class="text-muted fw-semibold mb-1">Antrean Verifikasi</div>
                <div class="fs-2 fw-bold text-warning">{{ $antreanMenunggu }} Menunggu</div>
                <small class="text-muted">Perlu persetujuan Admin</small>
            </div>
        </div>
    </div>

    <div class="card-gudang p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h2 class="h5 fw-bold mb-1">Akses Cepat Operasional</h2>
                <p class="text-muted mb-0">Kelola katalog barang atau proses antrean verifikasi mitra.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.barang.index') }}" class="btn btn-tosca">
                    <i class="bi bi-boxes"></i> Kelola Data Barang
                </a>
                <a href="{{ route('admin.transaksi.index') }}" class="btn btn-outline-dark fw-semibold">
                    <i class="bi bi-check2-square"></i> Buka Antrean Verifikasi ({{ $antreanMenunggu }})
                </a>
            </div>
        </div>
    </div>

    <div class="card-gudang p-4">
        <h2 class="h5 fw-bold mb-3">Peringatan Stok Menipis (Di Bawah 100 Unit)</h2>
        @if($restok->empty())
            <p class="text-muted mb-0">Seluruh stok produk saat ini berada pada level aman.</p>
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Supplier</th>
                            <th class="text-end">Sisa Stok</th>
                            <th>Kedaluwarsa</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stokMenipis as $item)
                            <tr>
                                <td class="fw-semibold">{{ $item->nama_barang }}</td>
                                <td>
                                    <span class="badge-kategori {{ $item->kategori->jenis_kategori === 'Makanan' ? 'badge-makanan' : 'badge-minuman' }}">
                                        {{ $item->kategori->jenis_kategori }}
                                    </span>
                                </td>
                                <td>{{ $item->supplier->nama_perusahaan }}</td>
                                <td class="text-end fw-bold text-danger">{{ $item->jumlah_stok }} {{ $item->satuan_barang }}</td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal_expired)->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection