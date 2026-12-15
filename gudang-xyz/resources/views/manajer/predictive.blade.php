@extends('layouts.app')

@section('title', 'Prediksi Stok SMA — Gudang XYZ')
@section('page-title', 'Prediksi Permintaan Stok (Simple Moving Average)')

@section('content')
    <div class="card-gudang p-4 mb-4">
        <form action="{{ route('manajer.prediksi') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-6">
                <label for="id_barang" class="form-label">Cakupan Analisis Produk</label>
                <select id="id_barang" name="id_barang" class="form-select">
                    <option value="">Semua Produk (Agregat Gudang)</option>
                    @foreach($barangList as $item)
                        <option value="{{ $item->id_barang }}" {{ ($produkDipilih && $produkDipilih->id_barang == $item->id_barang) ? 'selected' : '' }}>
                            {{ $item->nama_barang }} (Stok: {{ $item->jumlah_stok }} {{ $item->satuan_barang }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label for="periode_sma" class="form-label">Periode Moving Average (n)</label>
                <select id="periode_sma" name="periode_sma" class="form-select">
                    <option value="2" {{ $periodeSma === 2 ? 'selected' : '' }}>2 Bulan (n = 2)</option>
                    <option value="3" {{ $periodeSma === 3 ? 'selected' : '' }}>3 Bulan (n = 3 · Standar)</option>
                    <option value="4" {{ $periodeSma === 4 ? 'selected' : '' }}>4 Bulan (n = 4)</option>
                </select>
            </div>

            <div class="col-md-2 d-flex justify-content-end gap-2">
                <button type="submit" class="btn btn-tosca btn-icon" title="Hitung Prediksi SMA" aria-label="Hitung Prediksi SMA">
                    <i class="bi bi-calculator-fill"></i>
                </button>
                <a href="{{ route('manajer.prediksi') }}" class="btn btn-outline-secondary btn-icon" title="Reset ke Agregat 3 Bulan" aria-label="Reset ke Agregat 3 Bulan">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </form>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="card-gudang p-4 h-100">
                <div class="text-muted fw-semibold mb-1">Prediksi {{ $labelBulanBerikutnya }}</div>
                <div class="fs-2 fw-bold" style="color: #0f5c53;">{{ number_format($prediksiBerikutnya, 2, ',', '.') }}</div>
                <small class="text-muted">Estimasi permintaan ({{ $satuan }})</small>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card-gudang p-4 h-100">
                <div class="text-muted fw-semibold mb-1">Nilai MAD</div>
                <div class="fs-2 fw-bold text-primary">{{ number_format($mad, 2, ',', '.') }}</div>
                <small class="text-muted">Mean Absolute Deviation</small>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card-gudang p-4 h-100">
                <div class="text-muted fw-semibold mb-1">Nilai MAPE</div>
                <div class="fs-2 fw-bold {{ $mape <= 20 ? 'text-success' : 'text-warning' }}">{{ number_format($mape, 2, ',', '.') }}%</div>
                <small class="text-muted">Akurasi: <strong>{{ $kategoriAkurasi }}</strong></small>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="card-gudang p-4 h-100">
                <div class="text-muted fw-semibold mb-1">Rekomendasi Pengadaan</div>
                @if($saranRestok > 0)
                    <div class="fs-3 fw-bold text-danger">+{{ number_format($saranRestok, 0, ',', '.') }} {{ $satuan }}</div>
                    <small class="text-muted">Stok saat ini ({{ number_format($stokSaatIni, 0, ',', '.') }}) di bawah proyeksi</small>
                @else
                    <div class="fs-3 fw-bold text-success">Stok Aman</div>
                    <small class="text-muted">Stok saat ini: {{ number_format($stokSaatIni, 0, ',', '.') }} {{ $satuan }}</small>
                @endif
            </div>
        </div>
    </div>

    <div class="card-gudang p-4 mb-4">
        <h3 class="h5 fw-bold mb-3">
            Grafik Perbandingan Aktual vs Prediksi SMA (n = {{ $periodeSma }}) —
            {{ $produkDipilih ? $produkDipilih->nama_barang : 'Semua Produk' }}
        </h3>
        <div style="position: relative; height: 340px;">
            <canvas id="chartSma"></canvas>
        </div>
    </div>

    <div class="card-gudang p-4">
        <h3 class="h5 fw-bold mb-3">Tabel Evaluasi Perhitungan SMA, Error Absolut, dan APE</h3>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Periode Bulan</th>
                        <th class="text-end">Permintaan Aktual (A)</th>
                        <th class="text-end">Prediksi SMA (F)</th>
                        <th class="text-end">Selisih Absolut |A - F|</th>
                        <th class="text-end">Persentase Galat (APE)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($hasilSma as $row)
                        <tr>
                            <td class="fw-semibold">{{ $row['label'] }}</td>
                            <td class="angka-nominal fw-bold">{{ number_format($row['aktual'], 0, ',', '.') }}</td>
                            <td class="angka-nominal">
                                {{ $row['prediksi'] !== null ? number_format($row['prediksi'], 2, ',', '.') : '—' }}
                            </td>
                            <td class="angka-nominal">
                                {{ $row['error_absolut'] !== null ? number_format($row['error_absolut'], 2, ',', '.') : '—' }}
                            </td>
                            <td class="angka-nominal">
                                {{ $row['ape'] !== null ? number_format($row['ape'], 2, ',', '.') . '%' : '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada data historis barang keluar untuk dihitung.</td>
                        </tr>
                    @endforelse
                    @if(count($hasilSma) > 0)
                        <tr class="table-success fw-bold">
                            <td>{{ $labelBulanBerikutnya }} (Proyeksi Berikutnya)</td>
                            <td class="angka-nominal">—</td>
                            <td class="angka-nominal" style="color: #0f5c53;">{{ number_format($prediksiBerikutnya, 2, ',', '.') }}</td>
                            <td class="angka-nominal">MAD: {{ number_format($mad, 2, ',', '.') }}</td>
                            <td class="angka-nominal">MAPE: {{ number_format($mape, 2, ',', '.') }}%</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const chartLabel = @json($chartLabel);
    const chartAktual = @json($chartAktual);
    const chartPrediksi = @json($chartPrediksi);

    new Chart(document.getElementById('chartSma'), {
        type: 'line',
        data: {
            labels: chartLabel,
            datasets: [
                {
                    label: 'Permintaan Aktual',
                    data: chartAktual,
                    borderColor: '#0f5c53',
                    backgroundColor: 'rgba(15, 92, 83, 0.12)',
                    borderWidth: 3,
                    pointRadius: 5,
                    tension: 0.25,
                    fill: true
                },
                {
                    label: 'Prediksi SMA',
                    data: chartPrediksi,
                    borderColor: '#f59e0b',
                    backgroundColor: '#f59e0b',
                    borderWidth: 3,
                    borderDash: [6, 4],
                    pointRadius: 6,
                    tension: 0.25,
                    fill: false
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
</script>
@endpush