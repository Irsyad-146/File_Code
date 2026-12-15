@extends('layouts.app')

@section('title', 'Lacak Paket — Gudang XYZ')
@section('page-title', 'Pelacakan Status Pengiriman Paket')

@section('content')
    <div class="card-gudang p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h2 class="h5 fw-bold mb-1">Daftar Pengiriman {{ Auth::user()->nama_perusahaan }}</h2>
                <p class="text-muted mb-0">Status diperbarui secara langsung mengikuti verifikasi dan pengiriman Admin.</p>
            </div>

            <form action="{{ route('distributor.lacak') }}" method="GET" class="d-flex align-items-center gap-2">
                <select name="status" class="form-select" style="width: 210px;" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    @foreach(['menunggu', 'diverifikasi', 'dikirim', 'diterima', 'ditolak'] as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>
                            {{ ucfirst($st) }}
                        </option>
                    @endforeach
                </select>
                @if(request('status'))
                    <a href="{{ route('distributor.lacak') }}" class="btn btn-outline-secondary btn-icon" title="Reset Filter" aria-label="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-3">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Produk</th>
                        <th class="text-end">Jumlah</th>
                        <th>Status Pesanan</th>
                        <th style="min-width: 240px;">Progres Pengiriman</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengiriman as $item)
                        @php
                            $persen = match($item->status) {
                                'menunggu' => 25,
                                'diverifikasi' => 50,
                                'dikirim' => 75,
                                'diterima' => 100,
                                default => 100,
                            };
                            $warnaBar = match($item->status) {
                                'menunggu' => 'bg-warning',
                                'diverifikasi' => 'bg-info',
                                'dikirim' => 'bg-primary',
                                'diterima' => 'bg-success',
                                default => 'bg-danger',
                            };
                            $keteranganTahap = match($item->status) {
                                'menunggu' => '1/4 · Menunggu verifikasi Admin',
                                'diverifikasi' => '2/4 · Disetujui, disiapkan di gudang',
                                'dikirim' => '3/4 · Paket sedang dalam perjalanan',
                                'diterima' => '4/4 · Paket telah diterima',
                                default => 'Pengajuan ditolak oleh Admin',
                            };
                        @endphp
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
                            <td>
                                <div class="progress mb-1" style="height: 10px; border-radius: 6px;">
                                    <div class="progress-bar {{ $warnaBar }}" role="progressbar" style="width: {{ $persen }}%;"></div>
                                </div>
                                <small class="text-muted">{{ $keteranganTahap }}</small>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Tidak ada data pengiriman pada status ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">
            <small class="text-muted">
                Menampilkan {{ $pengiriman->firstItem() ?? 0 }}–{{ $pengiriman->lastItem() ?? 0 }} dari {{ $pengiriman->total() }} pengiriman
            </small>
            <div class="paginasi-rapi">
                {{ $pengiriman->links() }}
            </div>
        </div>
    </div>
@endsection