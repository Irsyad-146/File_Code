@extends('layouts.app')

@section('title', 'Dashboard Analitik — Gudang XYZ')
@section('page-title', 'Dashboard Analitik Bisnis')

@section('content')
    <div class="card-gudang p-4 mb-4">
        <form action="{{ route('manajer.analitik') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="dari" class="form-label">Dari Tanggal</label>
                <input type="date" id="dari" name="dari" class="form-control" value="{{ $dari }}">
            </div>
            <div class="col-md-4">
                <label for="sampai" class="form-label">Sampai Tanggal</label>
                <input type="date" id="sampai" name="sampai" class="form-control" value="{{ $sampai }}">
            </div>
            <div class="col-md-4 d-flex justify-content-end gap-2">
                <button type="submit" class="btn btn-tosca btn-icon" title="Terapkan Filter Periode" aria-label="Terapkan Filter Periode">
                    <i class="bi bi-funnel-fill"></i>
                </button>
                @if($dari || $sampai)
                    <a href="{{ route('manajer.analitik') }}" class="btn btn-outline-secondary btn-icon" title="Reset Periode" aria-label="Reset Periode">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
                <a href="{{ route('manajer.prediksi') }}" class="btn btn-outline-primary btn-icon" title="Buka Prediksi SMA" aria-label="Buka Prediksi SMA">
                    <i class="bi bi-graph-up-arrow"></i>
                </a>
                <a href="{{ route('manajer.laporan') }}" class="btn btn-outline-dark btn-icon" title="Buka Laporan & CSV" aria-label="Buka Laporan & CSV">
                    <i class="bi bi-file-earmark-spreadsheet"></i>
                </a>
            </div>
        </form>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card-gudang p-4 h-100">
                <div class="text-muted fw-semibold mb-1">Jumlah Transaksi</div>
                <div class="fs-2 fw-bold" style="color: #0f5c53;">{{ number_format($jumlahTransaksi, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card-gudang p-4 h-100">
                <div class="text-muted fw-semibold mb-1">Total Volume Mutasi</div>
                <div class="fs-2 fw-bold text-success">{{ number_format($totalVolume, 0, ',', '.') }}</div>
                <small class="text-muted">Masuk: +{{ number_format($totalMasuk, 0, ',', '.') }} · Keluar: -{{ number_format($totalKeluar, 0, ',', '.') }}</small>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card-gudang p-4 h-100">
                <div class="text-muted fw-semibold mb-1">Rata-rata per Transaksi</div>
                <div class="fs-2 fw-bold text-primary">{{ number_format($rataRataUnit, 2, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card-gudang p-4 h-100">
                <div class="text-muted fw-semibold mb-1">Produk Terlaris Keluar</div>
                <div class="fs-5 fw-bold" style="color: #0f5c53;">{{ $produkTerlarisNama }}</div>
                <small class="text-muted">
                    @if($produkTerlarisUnit > 0)
                        {{ number_format($produkTerlarisUnit, 0, ',', '.') }} {{ $produkTerlarisSatuan }} keluar
                    @else
                        Tidak ada mutasi keluar
                    @endif
                </small>
            </div>
        </div>
    </div>

    @if($dataKosong)
        <div class="card-gudang p-5 text-center">
            <i class="bi bi-calendar-x fs-1 text-muted d-block mb-3"></i>
            <h3 class="h5 fw-bold mb-2">Tidak Ada Data Transaksi pada Periode Ini</h3>
            <p class="text-muted mb-3">
                Rentang tanggal yang dipilih tidak memiliki catatan transaksi terverifikasi. Silakan pilih periode lain atau tekan tombol reset.
            </p>
            <a href="{{ route('manajer.analitik') }}" class="btn btn-tosca btn-icon" title="Tampilkan Seluruh Periode" aria-label="Tampilkan Seluruh Periode">
                <i class="bi bi-arrow-counterclockwise"></i>
            </a>
        </div>
    @else
        <div class="row g-4 mb-4">
            <div class="col-lg-8">
                <div class="card-gudang p-4 h-100">
                    <h3 class="h5 fw-bold mb-3">Tren Arus Barang Masuk vs Keluar</h3>
                    <div style="position: relative; height: 320px;">
                        <canvas id="chartArusBulanan"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card-gudang p-4 h-100">
                    <h3 class="h5 fw-bold mb-3">Komposisi Nilai Mutasi per Kategori</h3>
                    <div style="position: relative; height: 320px;">
                        <canvas id="chartKategori"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="card-gudang p-4 h-100">
                    <h3 class="h5 fw-bold mb-3">5 Produk Paling Banyak Keluar</h3>
                    <div style="position: relative; height: 300px;">
                        <canvas id="chartTopProduk"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="card-gudang p-4 h-100">
                    <h3 class="h5 fw-bold mb-3">Ringkasan Mutasi per Produk</h3>
                    <div class="table-responsive" style="max-height: 310px; overflow-y: auto;">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Kategori</th>
                                    <th class="text-end">Masuk / Keluar</th>
                                    <th class="text-end">Nilai Mutasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($ringkasanProduk as $item)
                                    <tr>
                                        <td class="fw-semibold">{{ $item['nama_barang'] }}</td>
                                        <td>
                                            <span class="badge-kategori {{ $item['kategori'] === 'Makanan' ? 'badge-makanan' : 'badge-minuman' }}">
                                                {{ $item['kategori'] }}
                                            </span>
                                        </td>
                                        <td class="angka-nominal">
                                            <span class="text-success">+{{ number_format($item['masuk'], 0, ',', '.') }}</span> /
                                            <span class="text-primary">-{{ number_format($item['keluar'], 0, ',', '.') }}</span>
                                            {{ $item['satuan'] }}
                                        </td>
                                        <td class="angka-nominal fw-bold">Rp {{ number_format($item['nilai_mutasi'], 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
@if(!$dataKosong)
<script>
    const labelBulan = @json($labelBulan);
    const dataMasuk = @json($dataMasukBulanan);
    const dataKeluar = @json($dataKeluarBulanan);
    const labelKategori = @json($labelKategori);
    const nilaiKategori = @json($nilaiKategori);
    const labelTopProduk = @json($labelTopProduk);
    const dataTopProduk = @json($dataTopProduk);

    new Chart(document.getElementById('chartArusBulanan'), {
        type: 'bar',
        data: {
            labels: labelBulan,
            datasets: [
                {
                    label: 'Barang Masuk',
                    data: dataMasuk,
                    backgroundColor: '#0f5c53',
                    borderRadius: 6
                },
                {
                    label: 'Barang Keluar',
                    data: dataKeluar,
                    backgroundColor: '#f59e0b',
                    borderRadius: 6
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top' }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });

    new Chart(document.getElementById('chartKategori'), {
        type: 'doughnut',
        data: {
            labels: labelKategori,
            datasets: [{
                data: nilaiKategori,
                backgroundColor: ['#0f5c53', '#3b82f6', '#f59e0b', '#10b981'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.label || '';
                            let value = context.raw || 0;
                            let total = context.dataset.data.reduce((acc, val) => acc + val, 0);
                            let percentage = total ? (value / total * 100).toFixed(2) : 0;
                            let formatted = 'Rp ' + value.toLocaleString('id-ID');
                            return label + ': ' + formatted + ' (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });

    new Chart(document.getElementById('chartTopProduk'), {
        type: 'bar',
        data: {
            labels: labelTopProduk,
            datasets: [{
                label: 'Total Unit Keluar',
                data: dataTopProduk,
                backgroundColor: '#14b8a6',
                borderRadius: 6
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                x: { beginAtZero: true }
            }
        }
    });
</script>
@endif
@endpush