@extends('layouts.app')

@section('title', 'Data Barang — Gudang XYZ')
@section('page-title', 'Data Barang Gudang')

@section('content')
    <div class="card-gudang p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <form action="{{ route('admin.barang.index') }}" method="GET" class="d-flex flex-wrap gap-2 flex-grow-1">
                <input type="text" name="cari" class="form-control" style="max-width: 300px;" value="{{ request('cari') }}" placeholder="Cari nama produk...">
                <select name="kategori" class="form-select" style="max-width: 220px;" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ $kat->id_kategori }}" {{ request('kategori') == $kat->id_kategori ? 'selected' : '' }}>
                            {{ $kat->jenis_kategori }}
                        </option>
                    @endforeach
                </select>
                    <button type="submit" class="btn btn-outline-dark btn-icon" title="Filter Data" aria-label="Filter Data">
                        <i class="bi bi-search"></i>
                    </button>
                @if(request('cari') || request('kategori'))
                    <a href="{{ route('admin.barang.index') }}" class="btn btn-outline-secondary btn-icon" title="Reset Pencarian" aria-label="Reset Pencarian">
                    <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </form>

            <a href="{{ route('admin.barang.create') }}" class="btn btn-tosca btn-icon" title="Tambah Barang Baru" aria-label="Tambah Barang Baru">
                 <i class="bi bi-plus-lg"></i>
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Kategori & Sub-Kategori</th>
                        <th>Supplier</th>
                        <th class="text-end">Harga Satuan</th>
                        <th class="text-end">Stok</th>
                        <th>Kedaluwarsa</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barang as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-bold">{{ $item->nama_barang }}</td>
                            <td>
                                <span class="badge-kategori {{ $item->kategori->jenis_kategori === 'Makanan' ? 'badge-makanan' : 'badge-minuman' }}">
                                    {{ $item->kategori->jenis_kategori }}
                                </span>
                                <div class="small text-muted mt-1">{{ $item->subKategori->nama_sub_kategori }}</div>
                            </td>
                            <td>{{ $item->supplier->nama_perusahaan }}</td>
                            <td class="angka-nominal fw-semibold">Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                            <td class="angka-nominal fw-bold {{ $item->jumlah_stok < 50 ? 'text-danger' : '' }}">
                                {{ number_format($item->jumlah_stok, 0, ',', '.') }} {{ $item->satuan_barang }}
                            </td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_expired)->format('d M Y') }}</td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('admin.barang.edit', $item->id_barang) }}" class="btn btn-outline-primary btn-icon" title="Ubah Barang" aria-label="Ubah Barang">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('admin.barang.destroy', $item->id_barang) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus barang {{ $item->nama_barang }}? Seluruh riwayat transaksi terkait juga akan terhapus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-icon" title="Hapus Barang" aria-label="Hapus Barang">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                     </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                Tidak ada data barang yang sesuai dengan pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection