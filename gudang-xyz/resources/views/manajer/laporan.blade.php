@extends('layouts.app')

@section('title', 'Laporan & Ekspor — Gudang XYZ')
@section('page-title', 'Laporan Transaksi & Ekspor CSV')

@push('styles')
<style>
    .print-header,
    .print-signature-fixed {
        display: none;
    }

    .print-layout-table {
        width: 100%;
        border-collapse: collapse;
    }

    .print-layout-table > thead,
    .print-layout-table > tfoot {
        display: none;
    }

    .print-body-cell {
        padding: 0;
        border: none;
    }

    @media print {
        @page {
            size: A4 portrait;
            margin: 0;
        }

        body {
            background: #ffffff !important;
            background-image: none !important;
            font-size: 12px !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .sidebar,
        .topbar,
        .no-print {
            display: none !important;
        }

        .main-wrapper {
            margin-left: 0 !important;
            min-height: auto !important;
        }

        .content-area {
            padding: 0 !important;
        }

        .print-layout-table {
            width: 100% !important;
        }

        .print-layout-table > thead {
            display: table-header-group !important;
        }

        .print-layout-table > tfoot {
            display: table-footer-group !important;
        }

        .print-page-header-space {
            height: 12mm;
        }

        .print-page-footer-space {
            height: 44mm;
        }

        .print-body-cell {
            padding: 0 14mm !important;
        }

        .print-header {
            display: block !important;
            margin-bottom: 14px !important;
            padding-bottom: 8px !important;
            border-bottom: 2px solid #0f5c53 !important;
        }

        .print-header h2 {
            font-size: 20px !important;
            color: #0f172a !important;
            margin: 0 !important;
        }

        .ringkasan-cetak {
            display: grid !important;
            grid-template-columns: repeat(2, 1fr) !important;
            gap: 10px !important;
            margin: 0 0 16px 0 !important;
            break-inside: avoid;
        }

        .ringkasan-cetak > div {
            width: 100% !important;
            max-width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .ringkasan-cetak .card-gudang {
            padding: 10px 14px !important;
            border-radius: 10px !important;
        }

        .card-gudang {
            box-shadow: none !important;
            border: 1px solid #cbd5e1 !important;
        }

        .card-tabel-cetak {
            padding: 14px !important;
        }

        .table-responsive {
            overflow: visible !important;
        }

        .table-laporan-cetak {
            width: 100% !important;
            font-size: 11px !important;
        }

        .table-laporan-cetak thead {
            display: table-header-group;
        }

        .table-laporan-cetak tr {
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .table-laporan-cetak th,
        .table-laporan-cetak td {
            padding: 6px 5px !important;
        }

        .badge-kategori {
            font-size: 10px !important;
            padding: 3px 7px !important;
            white-space: nowrap;
        }

        .print-signature-fixed {
            display: block !important;
            position: fixed;
            bottom: 10mm;
            right: 14mm;
            width: 220px;
            text-align: center;
            background: #ffffff;
            color: #0f172a;
            z-index: 999;
        }

        .ttd-tanggal {
            font-size: 11px;
            margin-bottom: 6px;
        }

        .ttd-kotak {
            height: 58px;
            width: 100%;
            border: 1px solid #94a3b8;
            border-radius: 4px;
            margin-bottom: 6px;
        }

        .ttd-nama {
            font-size: 12px;
            font-weight: 700;
            text-decoration: underline;
        }

        .ttd-jabatan {
            font-size: 10px;
            color: #475569;
        }
    }
</style>
@endpush

@section('content')
    <div class="card-gudang p-4 mb-4 no-print">
        <form action="{{ route('manajer.laporan') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-2">
                <label for="dari" class="form-label">Dari Tanggal</label>
                <input type="date" id="dari" name="dari" class="form-control" value="{{ request('dari') }}">
            </div>
            <div class="col-md-2">
                <label for="sampai" class="form-label">Sampai Tanggal</label>
                <input type="date" id="sampai" name="sampai" class="form-control" value="{{ request('sampai') }}">
            </div>
            <div class="col-md-2">
                <label for="tipe" class="form-label">Jenis</label>
                <select id="tipe" name="tipe" class="form-select">
                    <option value="">Semua Jenis</option>
                    <option value="masuk" {{ request('tipe') === 'masuk' ? 'selected' : '' }}>Masuk</option>
                    <option value="keluar" {{ request('tipe') === 'keluar' ? 'selected' : '' }}>Keluar</option>
                    <option value="tarik" {{ request('tipe') === 'tarik' ? 'selected' : '' }}>Tarik</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua Status</option>
                    @foreach(['menunggu', 'diverifikasi', 'dikirim', 'diterima', 'ditolak'] as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>
                            {{ ucfirst($st) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex justify-content-end gap-2">
                <button type="submit" class="btn btn-tosca btn-icon" title="Terapkan Filter" aria-label="Terapkan Filter">
                    <i class="bi bi-funnel-fill"></i>
                </button>
                <a href="{{ route('manajer.laporan') }}" class="btn btn-outline-secondary btn-icon" title="Reset Filter" aria-label="Reset Filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
                <button type="button" class="btn btn-outline-dark btn-icon" onclick="window.print()" title="Cetak Laporan / Simpan PDF" aria-label="Cetak Laporan">
                    <i class="bi bi-printer-fill"></i>
                </button>
                <a href="{{ route('manajer.laporan.csv', request()->query()) }}" class="btn btn-success btn-icon" title="Ekspor ke CSV (Excel)" aria-label="Ekspor ke CSV">
                    <i class="bi bi-file-earmark-spreadsheet-fill"></i>
                </a>
            </div>
        </form>
    </div>

    <table class="print-layout-table">
        <thead>
            <tr>
                <td><div class="print-page-header-space"></div></td>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="print-body-cell">
                    <div class="print-header">
                        <h2 class="fw-bold">Inventory Summary</h2>
                    </div>

                    <div class="row g-4 mb-4 ringkasan-cetak">
                        <div class="col-md-3">
                            <div class="card-gudang p-3 h-100">
                                <div class="text-muted small fw-semibold">Total Transaksi</div>
                                <div class="fs-3 fw-bold" style="color: #0f5c53;">{{ number_format($totalTransaksi, 0, ',', '.') }}</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card-gudang p-3 h-100">
                                <div class="text-muted small fw-semibold">Unit Masuk / Keluar</div>
                                <div class="fs-5 fw-bold">
                                    <span class="text-success">+{{ number_format($totalMasuk, 0, ',', '.') }}</span> /
                                    <span class="text-primary">-{{ number_format($totalKeluar, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card-gudang p-3 h-100">
                                <div class="text-muted small fw-semibold">Unit Ditarik</div>
                                <div class="fs-3 fw-bold text-danger">{{ number_format($totalTarik, 0, ',', '.') }}</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card-gudang p-3 h-100">
                                <div class="text-muted small fw-semibold">Estimasi Nilai Mutasi</div>
                                <div class="fs-5 fw-bold" style="color: #0f5c53;">Rp {{ number_format($estimasiNilai, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="card-gudang p-4 card-tabel-cetak">
                        <h3 class="h5 fw-bold mb-3">Rincian Transaksi Gudang XYZ</h3>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 table-laporan-cetak">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Tanggal</th>
                                        <th>Jenis</th>
                                        <th>Produk</th>
                                        <th>Mitra</th>
                                        <th class="text-end">Jumlah</th>
                                        <th class="text-end">Estimasi Nilai</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($transaksi as $item)
                                        <tr>
                                            <td>#{{ $item->id_transaksi }}</td>
                                            <td>{{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d M Y') }}</td>
                                            <td class="text-uppercase fw-semibold">{{ $item->tipe_transaksi }}</td>
                                            <td class="fw-semibold">{{ $item->barang->nama_barang ?? '-' }}</td>
                                            <td>{{ $item->partner->nama_perusahaan ?? '-' }}</td>
                                            <td class="angka-nominal fw-bold">
                                                {{ number_format($item->jumlah_transaksi, 0, ',', '.') }} {{ $item->barang->satuan_barang ?? '' }}
                                            </td>
                                            <td class="angka-nominal">
                                                Rp {{ number_format($item->jumlah_transaksi * ($item->barang->harga ?? 0), 0, ',', '.') }}
                                            </td>
                                            <td>
                                                <span class="badge-kategori badge-{{ $item->status }}">
                                                    {{ ucfirst($item->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-4 text-muted">Tidak ada data transaksi pada rentang filter ini.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </td>
            </tr>
        </tbody>
        <tfoot>
            <tr>
                <td><div class="print-page-footer-space"></div></td>
            </tr>
        </tfoot>
    </table>

    <div class="print-signature-fixed">
        <div class="ttd-tanggal">{{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}</div>
        <div class="ttd-kotak"></div>
        <div class="ttd-nama">{{ Auth::user()->nama }}</div>
        <div class="ttd-jabatan">Manajer Operasional</div>
    </div>
@endsection