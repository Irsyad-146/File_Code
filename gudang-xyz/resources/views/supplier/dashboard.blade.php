@extends('layouts.app')

@section('title', 'Portal Supplier — Gudang XYZ')
@section('page-title', 'Portal Mitra Supplier')

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card-gudang p-4 h-100">
                <div class="text-muted fw-semibold mb-1">Produk Dipasok</div>
                <div class="fs-2 fw-bold" style="color: #0f5c53;">{{ $produkSaya->count() }} Produk</div>
                <small class="text-muted">Aktif di katalog Gudang XYZ</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-gudang p-4 h-100">
                <div class="text-muted fw-semibold mb-1">Menunggu Verifikasi</div>
                <div class="fs-2 fw-bold text-warning">{{ $totalMenunggu }} Pengajuan</div>
                <small class="text-muted">Sedang ditinjau Admin</small>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-gudang p-4 h-100">
                <div class="text-muted fw-semibold mb-1">Pengajuan Diverifikasi</div>
                <div class="fs-2 fw-bold text-success">{{ $totalDiverifikasi }} Transaksi</div>
                <small class="text-muted">Telah masuk pencatatan stok</small>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-5">
            <div class="card-gudang p-4 h-100">
                <h2 class="h5 fw-bold mb-3">Formulir Pengajuan Stok</h2>

                @if($errors->any())
                    <div class="alert alert-danger border-2 mb-3">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('supplier.stok.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="id_barang" class="form-label">Pilih Produk Anda</label>
                        <select id="id_barang" name="id_barang" class="form-select" required>
                            <option value="">Pilih Produk</option>
                            @foreach($produkSaya as $item)
                                <option value="{{ $item->id_barang }}" {{ old('id_barang') == $item->id_barang ? 'selected' : '' }}>
                                    {{ $item->nama_barang }} (Stok: {{ $item->jumlah_stok }} {{ $item->satuan_barang }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="tipe_transaksi" class="form-label">Jenis Pengajuan</label>
                        <select id="tipe_transaksi" name="tipe_transaksi" class="form-select" required onchange="aturKolomExpired()">
                            <option value="masuk" {{ old('tipe_transaksi', 'masuk') === 'masuk' ? 'selected' : '' }}>Pasok Stok Baru (Barang Masuk)</option>
                            <option value="tarik" {{ old('tipe_transaksi') === 'tarik' ? 'selected' : '' }}>Tarik Stok Retur / Expired</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="jumlah_transaksi" class="form-label">Jumlah Unit</label>
                        <input type="number" id="jumlah_transaksi" name="jumlah_transaksi" class="form-control" min="1" value="{{ old('jumlah_transaksi') }}" placeholder="Contoh: 100" required>
                    </div>

                    <div class="mb-4" id="blok-expired">
                        <label for="tanggal_expired" class="form-label">Tanggal Kedaluwarsa Batch (Opsional)</label>
                        <input type="date" id="tanggal_expired" name="tanggal_expired" class="form-control" value="{{ old('tanggal_expired') }}">
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-tosca btn-icon" title="Kirim Pengajuan Stok" aria-label="Kirim Pengajuan Stok">
                            <i class="bi bi-send-fill"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card-gudang p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h5 fw-bold mb-0">Stok Produk Anda di Gudang</h2>
                    <a href="{{ route('supplier.stok') }}" class="btn btn-outline-dark btn-icon" title="Lihat Riwayat Lengkap" aria-label="Lihat Riwayat Lengkap">
                        <i class="bi bi-clock-history"></i>
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th class="text-end">Stok Saat Ini</th>
                                <th>Kedaluwarsa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($produkSaya as $item)
                                <tr>
                                    <td class="fw-semibold">{{ $item->nama_barang }}</td>
                                    <td>
                                        <span class="badge-kategori {{ $item->kategori->jenis_kategori === 'Makanan' ? 'badge-makanan' : 'badge-minuman' }}">
                                            {{ $item->kategori->jenis_kategori }}
                                        </span>
                                    </td>
                                    <td class="angka-nominal fw-bold {{ $item->jumlah_stok < 50 ? 'text-danger' : '' }}">
                                        {{ number_format($item->jumlah_stok, 0, ',', '.') }} {{ $item->satuan_barang }}
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($item->tanggal_expired)->format('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Belum ada produk terdaftar untuk akun Anda.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="card-gudang p-4">
        <h2 class="h5 fw-bold mb-3">Riwayat Pengajuan Stok Saya</h2>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Jenis</th>
                        <th>Produk</th>
                        <th class="text-end">Jumlah</th>
                        <th>Status Pengajuan</th>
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Belum ada riwayat pengajuan stok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function aturKolomExpired() {
        var tipe = document.getElementById('tipe_transaksi').value;
        var blok = document.getElementById('blok-expired');
        blok.style.display = tipe === 'masuk' ? 'block' : 'none';
    }
    aturKolomExpired();
</script>
@endpush