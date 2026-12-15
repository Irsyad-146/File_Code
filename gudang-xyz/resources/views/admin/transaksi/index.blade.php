@extends('layouts.app')

@section('title', 'Transaksi & Verifikasi — Gudang XYZ')
@section('page-title', 'Data Transaksi & Antrean Verifikasi')

@section('content')
    <div class="card-gudang p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div>
                <h2 class="h5 fw-bold mb-1">Antrean Verifikasi Pengajuan Mitra ({{ $antrean->count() }})</h2>
                <p class="text-muted mb-0">Pengajuan masuk, keluar, atau penarikan stok yang menunggu persetujuan Admin.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.transaksi.create', ['tipe' => 'masuk']) }}" class="btn btn-tosca btn-icon" title="Input Barang Masuk" aria-label="Input Barang Masuk">
                    <i class="bi bi-box-arrow-in-down"></i>
                </a>
                <a href="{{ route('admin.transaksi.create', ['tipe' => 'keluar']) }}" class="btn btn-outline-dark btn-icon" title="Input Barang Keluar" aria-label="Input Barang Keluar">
                    <i class="bi bi-box-arrow-up"></i>
                </a>
            </div>
        </div>

        @if($antrean->isEmpty())
            <div class="alert alert-light border mb-0 text-muted">
                Tidak ada pengajuan transaksi yang menunggu verifikasi saat ini.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jenis Transaksi</th>
                            <th>Produk</th>
                            <th>Mitra</th>
                            <th class="text-end">Jumlah</th>
                            <th class="text-center">Keputusan Admin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($antrean as $item)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d M Y') }}</td>
                                <td class="fw-bold text-uppercase">{{ $item->tipe_transaksi }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $item->barang->nama_barang }}</div>
                                    <small class="text-muted">Stok gudang: {{ $item->barang->jumlah_stok }} {{ $item->barang->satuan_barang }}</small>
                                </td>
                                <td>{{ $item->partner->nama_perusahaan }}</td>
                                <td class="angka-nominal fw-bold">{{ $item->jumlah_transaksi }} {{ $item->barang->satuan_barang }}</td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <form action="{{ route('admin.transaksi.verifikasi', $item->id_transaksi) }}" method="POST" onsubmit="return confirm('Setujui dan perbarui stok untuk transaksi #{{ $item->id_transaksi }}?')">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-icon" title="Setujui Pengajuan" aria-label="Setujui Pengajuan">
                                            <i class="bi bi-check-lg"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.transaksi.tolak', $item->id_transaksi) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menolak pengajuan #{{ $item->id_transaksi }}?')">
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-icon" title="Tolak Pengajuan" aria-label="Tolak Pengajuan">
                                             <i class="bi bi-x-lg"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="card-gudang p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <h2 class="h5 fw-bold mb-0">Riwayat Mutasi Transaksi</h2>
            <div class="d-flex flex-wrap gap-2">
                <input type="text" id="input-cari-ajax" class="form-control" style="min-width: 280px;" value="{{ request('cari') }}" placeholder="Ketik nama barang, mitra, atau status...">
                <select id="filter-tipe-ajax" class="form-select" style="width: 180px;">
                    <option value="">Semua Jenis</option>
                    <option value="masuk" {{ request('tipe') === 'masuk' ? 'selected' : '' }}>Barang Masuk</option>
                    <option value="keluar" {{ request('tipe') === 'keluar' ? 'selected' : '' }}>Barang Keluar</option>
                    <option value="tarik" {{ request('tipe') === 'tarik' ? 'selected' : '' }}>Penarikan Stok</option>
                </select>
            </div>
        </div>

        <div id="wadah-tabel-transaksi">
            @include('admin.transaksi._table')
        </div>
    </div>
@endsection

@push('scripts')
<script>
    var timerCari = null;
    var inputCari = document.getElementById('input-cari-ajax');
    var selectTipe = document.getElementById('filter-tipe-ajax');
    var wadahTabel = document.getElementById('wadah-tabel-transaksi');

    function muatDataTransaksi() {
        var params = new URLSearchParams({
            cari: inputCari.value,
            tipe: selectTipe.value
        });

        fetch("{{ route('admin.transaksi.cari') }}?" + params.toString(), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (response) {
            return response.text();
        })
        .then(function (html) {
            wadahTabel.innerHTML = html;
        });
    }

    inputCari.addEventListener('input', function () {
        clearTimeout(timerCari);
        timerCari = setTimeout(muatDataTransaksi, 250);
    });

    selectTipe.addEventListener('change', muatDataTransaksi);
</script>
@endpush