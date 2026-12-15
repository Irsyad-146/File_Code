@extends('layouts.app')

@section('title', 'Tambah Barang — Gudang XYZ')
@section('page-title', 'Tambah Data Barang Baru')

@section('content')
    <div class="card-gudang p-4" style="max-width: 820px;">
        @if($errors->any())
            <div class="alert alert-danger border-2 mb-4">
                <div class="fw-bold mb-1">Periksa kembali isian formulir:</div>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.barang.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="nama_barang" class="form-label">Nama Barang</label>
                <input type="text" id="nama_barang" name="nama_barang" class="form-control" value="{{ old('nama_barang') }}" placeholder="Contoh: Indomie Soto Mie 70g" required>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="id_kategori" class="form-label">Kategori Barang</label>
                    <select id="id_kategori" name="id_kategori" class="form-select" required onchange="filterSubKategori()">
                        <option value="">Pilih Kategori</option>
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat->id_kategori }}" {{ old('id_kategori') == $kat->id_kategori ? 'selected' : '' }}>
                                {{ $kat->jenis_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="id_sub_kategori" class="form-label">Sub-Kategori</label>
                    <select id="id_sub_kategori" name="id_sub_kategori" class="form-select" required>
                        <option value="">Pilih Sub-Kategori</option>
                        @foreach($subKategoriList as $sub)
                            <option value="{{ $sub->id_sub_kategori }}" data-kategori="{{ $sub->id_kategori }}" {{ old('id_sub_kategori') == $sub->id_sub_kategori ? 'selected' : '' }}>
                                {{ $sub->nama_sub_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label for="id_supplier" class="form-label">Perusahaan Supplier</label>
                <select id="id_supplier" name="id_supplier" class="form-select" required>
                    <option value="">Pilih Supplier</option>
                    @foreach($supplierList as $sup)
                        <option value="{{ $sup->id_user }}" {{ old('id_supplier') == $sup->id_user ? 'selected' : '' }}>
                            {{ $sup->nama_perusahaan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-4">
                    <label for="satuan_barang" class="form-label">Satuan Barang</label>
                    <input type="text" id="satuan_barang" name="satuan_barang" class="form-control" value="{{ old('satuan_barang', 'dus') }}" placeholder="dus / karton" required>
                </div>

                <div class="col-md-4">
                    <label for="harga" class="form-label">Harga Satuan (Rp)</label>
                    <input type="number" id="harga" name="harga" class="form-control" min="0" value="{{ old('harga') }}" placeholder="Contoh: 120000" required>
                </div>

                <div class="col-md-4">
                    <label for="jumlah_stok" class="form-label">Jumlah Stok Awal</label>
                    <input type="number" id="jumlah_stok" name="jumlah_stok" class="form-control" min="0" value="{{ old('jumlah_stok', 0) }}" required>
                </div>
            </div>

            <div class="mb-4">
                <label for="tanggal_expired" class="form-label">Tanggal Kedaluwarsa</label>
                <input type="date" id="tanggal_expired" name="tanggal_expired" class="form-control" value="{{ old('tanggal_expired') }}" required>
            </div>

            <div class="d-flex gap-3">
                <button type="submit" class="btn btn-tosca btn-icon" title="Simpan Data" aria-label="Simpan Data">
                    <i class="bi bi-floppy"></i>
                </button>
                <a href="{{ route('admin.barang.index') }}" class="btn btn-outline-secondary btn-icon" title="Kembali / Batal" aria-label="Kembali / Batal">
                    <i class="bi bi-arrow-left"></i>
                </a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    function filterSubKategori() {
        var kategoriDipilih = document.getElementById('id_kategori').value;
        var selectSub = document.getElementById('id_sub_kategori');
        var opsi = selectSub.querySelectorAll('option[data-kategori]');

        opsi.forEach(function (item) {
            var cocok = !kategoriDipilih || item.getAttribute('data-kategori') === kategoriDipilih;
            item.hidden = !cocok;
            if (!cocok && item.selected) {
                selectSub.value = '';
            }
        });
    }
    filterSubKategori();
</script>
@endpush