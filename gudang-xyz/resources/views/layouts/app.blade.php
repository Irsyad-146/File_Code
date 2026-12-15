<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gudang XYZ')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --tosca-gelap: #0f5c53;
            --tosca-hover: #0a443d;
            --tosca-muda: #e6f4f1;
            --latar-utama: #f3f7f6;
            --teks-gelap: #1e293b;
        }
        body {
            background-color: var(--latar-utama);
            background-image: linear-gradient(rgba(255, 255, 255, 0.55), rgba(255, 255, 255, 0.55)), url("{{ asset('images/9711527.jpg') }}");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;

            color: var(--teks-gelap);
            font-size: 16px;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .sidebar {
            width: 270px;
            min-height: 100vh;
            background-color: var(--tosca-gelap);
            color: #ffffff;
            position: fixed;
            top: 0;
            left: 0;
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }
        .sidebar-brand {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 0.3px;
            padding: 0 12px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.18);
            margin-bottom: 20px;
        }
        .sidebar .nav-link {
            color: #e2f1ef;
            font-size: 16px;
            font-weight: 500;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 6px;
            min-height: 46px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.18);
            color: #ffffff;
            font-weight: 600;
        }
        .main-wrapper {
            margin-left: 270px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .topbar {
            background-color: #ffffff;
            border-bottom: 1px solid #dce7e5;
            padding: 16px 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .content-area {
            padding: 28px;
            flex: 1;
        }
        .card-gudang {
            background-color: #ffffff;
            border: 1px solid #e2ecea;
            border-radius: 14px;
            box-shadow: 0 2px 8px rgba(15, 92, 83, 0.05);
        }
        .btn-tosca {
            background-color: var(--tosca-gelap);
            border-color: var(--tosca-gelap);
            color: #ffffff;
            min-height: 44px;
            font-size: 16px;
            font-weight: 600;
            padding: 8px 20px;
            border-radius: 10px;
        }
        .btn-tosca:hover {
            background-color: var(--tosca-hover);
            border-color: var(--tosca-hover);
            color: #ffffff;
        }
        .btn {
            min-height: 44px;
            font-size: 15px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border-radius: 10px;
        }
        .form-control, .form-select {
            min-height: 46px;
            font-size: 16px;
            border-radius: 10px;
            border-color: #cbd5e1;
            color: var(--teks-gelap);
        }
        .form-label {
            font-weight: 600;
            font-size: 15px;
            margin-bottom: 6px;
            color: #0f172a;
        }
        .table {
            font-size: 15px;
            vertical-align: middle;
        }
        .table thead th {
            background-color: #f0f7f6;
            color: #0f172a;
            font-weight: 700;
            border-bottom: 2px solid #cbd5e1;
            padding: 14px 12px;
        }
        .table tbody td {
            padding: 14px 12px;
            border-bottom: 1px solid #e2e8f0;
        }
        .table-hover tbody tr:hover {
            background-color: #f0fdfa;
        }
        .angka-nominal {
            text-align: right;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }
        .badge-kategori {
            font-size: 14px;
            font-weight: 700;
            padding: 6px 12px;
            border-radius: 8px;
        }
        .badge-makanan {
            background-color: #fef3c7;
            color: #92400e;
        }
        .badge-minuman {
            background-color: #dbeafe;
            color: #1e40af;
        }
        .badge-menunggu {
            background-color: #fef9c3;
            color: #854d0e;
        }
        .badge-diverifikasi {
            background-color: #e0f2fe;
            color: #075985;
        }
        .badge-dikirim {
            background-color: #ede9fe;
            color: #5b21b6;
        }
        .badge-diterima {
            background-color: #dcfce7;
            color: #166534;
        }
        .badge-ditolak {
            background-color: #fee2e2;
            color: #991b1b;
        }
        @media (max-width: 991px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }
            .main-wrapper {
                margin-left: 0;
            }
        }
        .paginasi p.small.text-muted {
            display: none;
        }
        .paginasi .pagination {
            margin-bottom: 0;
        }
    </style>
    @stack('styles')
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-box-seam-fill me-2"></i>Gudang XYZ
        </div>

        <nav class="nav flex-column flex-grow-1">
            @if(Auth::user()->peran_user === 'admin')
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
                <a href="{{ route('admin.barang.index') }}" class="nav-link {{ request()->routeIs('admin.barang.*') ? 'active' : '' }}">
                    <i class="bi bi-boxes"></i> Data Barang
                </a>
                <a href="{{ route('admin.transaksi.index') }}" class="nav-link {{ request()->routeIs('admin.transaksi.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-left-right"></i> Transaksi & Verifikasi
                </a>
            @elseif(Auth::user()->peran_user === 'manajer')
                <a href="{{ route('manajer.analitik') }}" class="nav-link {{ request()->routeIs('manajer.analitik') ? 'active' : '' }}">
                    <i class="bi bi-bar-chart-line-fill"></i> Dashboard Analitik
                </a>
                <a href="{{ route('manajer.prediksi') }}" class="nav-link {{ request()->routeIs('manajer.prediksi') ? 'active' : '' }}">
                    <i class="bi bi-graph-up-arrow"></i> Prediksi Stok SMA
                </a>
                <a href="{{ route('manajer.laporan') }}" class="nav-link {{ request()->routeIs('manajer.laporan') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-spreadsheet-fill"></i> Laporan & Ekspor
                </a>
            @elseif(Auth::user()->peran_user === 'supplier')
                <a href="{{ route('supplier.dashboard') }}" class="nav-link {{ request()->routeIs('supplier.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-shop"></i> Portal Supplier
                </a>
                <a href="{{ route('supplier.stok') }}" class="nav-link {{ request()->routeIs('supplier.stok') ? 'active' : '' }}">
                    <i class="bi bi-truck"></i> Pengajuan Stok
                </a>
            @elseif(Auth::user()->peran_user === 'distributor')
                <a href="{{ route('distributor.dashboard') }}" class="nav-link {{ request()->routeIs('distributor.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-building"></i> Portal Distributor
                </a>
                <a href="{{ route('distributor.lacak') }}" class="nav-link {{ request()->routeIs('distributor.lacak') ? 'active' : '' }}">
                    <i class="bi bi-geo-alt-fill"></i> Lacak Paket
                </a>
            @endif
        </nav>

        <div class="pt-3 border-top border-light border-opacity-25">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light w-100">
                    <i class="bi bi-box-arrow-left"></i> Keluar Sistem
                </button>
            </form>
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="topbar">
            <div>
                <h1 class="h4 fw-bold mb-0">@yield('page-title', 'Sistem Inventaris Gudang XYZ')</h1>
            </div>
            <div class="d-flex align-items-center gap-3">
                <div class="text-end">
                    <div class="fw-bold">{{ Auth::user()->nama }}</div>
                    <small class="text-muted">
                        {{ strtoupper(Auth::user()->peran_user) }} &middot; {{ Auth::user()->nama_perusahaan }}
                    </small>
                </div>
            </div>
        </header>

        <main class="content-area">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show fs-6 fw-semibold border-2 mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show fs-6 fw-semibold border-2 mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    @stack('scripts')
</body>
</html>