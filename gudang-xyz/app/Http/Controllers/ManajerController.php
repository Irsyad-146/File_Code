<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ManajerController extends Controller
{
    public function analitik(Request $request)
    {
        $dari = $request->get('dari');
        $sampai = $request->get('sampai');

        $indikator = Transaksi::indikatorAnalitik($dari, $sampai);

        $transaksi = Transaksi::queryTerverifikasiPeriode($dari, $sampai)
            ->with(['barang.kategori', 'partner'])
            ->orderBy('tanggal_transaksi', 'asc')
            ->get();

        $dataKosong = $indikator['jumlahTransaksi'] === 0;

        $perBulan = $transaksi->groupBy(function ($item) {
            return substr($item->tanggal_transaksi, 0, 7);
        })->sortKeys();

        $labelBulan = [];
        $dataMasukBulanan = [];
        $dataKeluarBulanan = [];

        foreach ($perBulan as $ym => $items) {
            $labelBulan[] = $this->formatBulanIndo($ym);
            $dataMasukBulanan[] = (int) $items->where('tipe_transaksi', 'masuk')->sum('jumlah_transaksi');
            $dataKeluarBulanan[] = (int) $items->where('tipe_transaksi', 'keluar')->sum('jumlah_transaksi');
        }

        $komposisiKategori = $transaksi->groupBy(function ($item) {
            return $item->barang->kategori->jenis_kategori ?? 'Lainnya';
        });

        $labelKategori = [];
        $nilaiKategori = [];

        foreach ($komposisiKategori as $namaKategori => $items) {
            $labelKategori[] = $namaKategori;
            $nilaiKategori[] = (float) $items->sum(function ($t) {
                return $t->jumlah_transaksi * ($t->barang->harga ?? 0);
            });
        }

        $labelTopProduk = $indikator['topKeluar']->map(function ($item) {
            return $item->barang->nama_barang ?? 'Produk';
        })->toArray();

        $dataTopProduk = $indikator['topKeluar']->pluck('total_unit')->map(function ($val) {
            return (int) $val;
        })->toArray();

        $ringkasanProduk = $transaksi->groupBy('id_barang')->map(function ($items) {
            $barang = $items->first()->barang;
            $masuk = (int) $items->where('tipe_transaksi', 'masuk')->sum('jumlah_transaksi');
            $keluar = (int) $items->where('tipe_transaksi', 'keluar')->sum('jumlah_transaksi');
            $nilai = (float) $items->sum(function ($t) {
                return $t->jumlah_transaksi * ($t->barang->harga ?? 0);
            });

            return [
                'nama_barang' => $barang->nama_barang ?? '-',
                'kategori' => $barang->kategori->jenis_kategori ?? '-',
                'satuan' => $barang->satuan_barang ?? '',
                'masuk' => $masuk,
                'keluar' => $keluar,
                'nilai_mutasi' => $nilai,
            ];
        })->sortByDesc('nilai_mutasi')->values();

        return view('manajer.analytics', [
            'dari' => $dari,
            'sampai' => $sampai,
            'dataKosong' => $dataKosong,
            'jumlahTransaksi' => $indikator['jumlahTransaksi'],
            'totalVolume' => $indikator['totalVolume'],
            'rataRataUnit' => $indikator['rataRataUnit'],
            'totalMasuk' => $indikator['totalMasuk'],
            'totalKeluar' => $indikator['totalKeluar'],
            'produkTerlarisNama' => $indikator['produkTerlarisNama'],
            'produkTerlarisUnit' => $indikator['produkTerlarisUnit'],
            'produkTerlarisSatuan' => $indikator['produkTerlarisSatuan'],
            'labelBulan' => $labelBulan,
            'dataMasukBulanan' => $dataMasukBulanan,
            'dataKeluarBulanan' => $dataKeluarBulanan,
            'labelKategori' => $labelKategori,
            'nilaiKategori' => $nilaiKategori,
            'labelTopProduk' => $labelTopProduk,
            'dataTopProduk' => $dataTopProduk,
            'ringkasanProduk' => $ringkasanProduk,
        ]);
    }

    public function prediksi(Request $request)
    {
        $barangList = Barang::orderBy('nama_barang', 'asc')->get();
        $idBarang = $request->get('id_barang');
        $periodeSma = (int) $request->get('periode_sma', 3);

        if (!in_array($periodeSma, [2, 3, 4])) {
            $periodeSma = 3;
        }

        $query = Transaksi::where('tipe_transaksi', 'keluar')
            ->whereIn('status', ['diverifikasi', 'dikirim', 'diterima']);

        $produkDipilih = null;
        if (!empty($idBarang)) {
            $produkDipilih = Barang::find($idBarang);
            if ($produkDipilih) {
                $query->where('id_barang', $produkDipilih->id_barang);
            }
        }

        $transaksiKeluar = $query->orderBy('tanggal_transaksi', 'asc')->get();

        $perBulan = $transaksiKeluar->groupBy(function ($item) {
            return substr($item->tanggal_transaksi, 0, 7);
        })->sortKeys();

        $bulanan = [];
        foreach ($perBulan as $ym => $items) {
            $bulanan[] = [
                'ym' => $ym,
                'label' => $this->formatBulanIndo($ym),
                'aktual' => (int) $items->sum('jumlah_transaksi'),
            ];
        }

        $hasilSma = [];
        $totalErrorAbsolut = 0;
        $totalApe = 0;
        $jumlahEvaluasi = 0;

        for ($i = 0; $i < count($bulanan); $i++) {
            $prediksi = null;
            $errorAbsolut = null;
            $ape = null;

            if ($i >= $periodeSma) {
                $jumlahSebelumnya = 0;
                for ($j = $i - $periodeSma; $j < $i; $j++) {
                    $jumlahSebelumnya += $bulanan[$j]['aktual'];
                }

                $prediksi = round($jumlahSebelumnya / $periodeSma, 2);
                $errorAbsolut = round(abs($bulanan[$i]['aktual'] - $prediksi), 2);
                $ape = $bulanan[$i]['aktual'] > 0
                    ? round(($errorAbsolut / $bulanan[$i]['aktual']) * 100, 2)
                    : 0;

                $totalErrorAbsolut += $errorAbsolut;
                $totalApe += $ape;
                $jumlahEvaluasi++;
            }

            $hasilSma[] = [
                'ym' => $bulanan[$i]['ym'],
                'label' => $bulanan[$i]['label'],
                'aktual' => $bulanan[$i]['aktual'],
                'prediksi' => $prediksi,
                'error_absolut' => $errorAbsolut,
                'ape' => $ape,
            ];
        }

        $mad = $jumlahEvaluasi > 0 ? round($totalErrorAbsolut / $jumlahEvaluasi, 2) : 0;
        $mape = $jumlahEvaluasi > 0 ? round($totalApe / $jumlahEvaluasi, 2) : 0;

        $prediksiBerikutnya = 0;
        $labelBulanBerikutnya = 'Bulan Berikutnya';

        if (count($bulanan) >= $periodeSma) {
            $sliceTerakhir = array_slice($bulanan, -$periodeSma);
            $totalTerakhir = array_sum(array_column($sliceTerakhir, 'aktual'));
            $prediksiBerikutnya = round($totalTerakhir / $periodeSma, 2);

            $ymTerakhir = end($bulanan)['ym'];
            $ymBerikutnya = Carbon::createFromFormat('Y-m', $ymTerakhir)->addMonth()->format('Y-m');
            $labelBulanBerikutnya = $this->formatBulanIndo($ymBerikutnya);
        } elseif (count($bulanan) > 0) {
            $prediksiBerikutnya = round(array_sum(array_column($bulanan, 'aktual')) / count($bulanan), 2);
            $ymTerakhir = end($bulanan)['ym'];
            $ymBerikutnya = Carbon::createFromFormat('Y-m', $ymTerakhir)->addMonth()->format('Y-m');
            $labelBulanBerikutnya = $this->formatBulanIndo($ymBerikutnya);
        }

        $stokSaatIni = $produkDipilih ? $produkDipilih->jumlah_stok : (int) Barang::sum('jumlah_stok');
        $satuan = $produkDipilih ? $produkDipilih->satuan_barang : 'unit';
        $saranRestok = max(0, (int) ceil($prediksiBerikutnya) - $stokSaatIni);

        if ($jumlahEvaluasi === 0) {
            $kategoriAkurasi = 'Data Belum Mencukupi';
        } elseif ($mape < 10) {
            $kategoriAkurasi = 'Sangat Akurat';
        } elseif ($mape <= 20) {
            $kategoriAkurasi = 'Baik';
        } elseif ($mape <= 50) {
            $kategoriAkurasi = 'Cukup Akurat';
        } else {
            $kategoriAkurasi = 'Perlu Penyesuaian';
        }

        $chartLabel = array_column($hasilSma, 'label');
        $chartAktual = array_column($hasilSma, 'aktual');
        $chartPrediksi = array_column($hasilSma, 'prediksi');

        if (count($bulanan) > 0) {
            $chartLabel[] = $labelBulanBerikutnya . ' (Prediksi)';
            $chartAktual[] = null;
            $chartPrediksi[] = $prediksiBerikutnya;
        }

        return view('manajer.predictive', compact(
            'barangList',
            'produkDipilih',
            'periodeSma',
            'hasilSma',
            'mad',
            'mape',
            'kategoriAkurasi',
            'prediksiBerikutnya',
            'labelBulanBerikutnya',
            'stokSaatIni',
            'satuan',
            'saranRestok',
            'chartLabel',
            'chartAktual',
            'chartPrediksi'
        ));
    }

    public function laporan(Request $request)
    {
        $transaksi = $this->bangunQueryLaporan($request)->get();

        $totalTransaksi = $transaksi->count();
        $totalMasuk = $transaksi->where('tipe_transaksi', 'masuk')->sum('jumlah_transaksi');
        $totalKeluar = $transaksi->where('tipe_transaksi', 'keluar')->sum('jumlah_transaksi');
        $totalTarik = $transaksi->where('tipe_transaksi', 'tarik')->sum('jumlah_transaksi');
        $estimasiNilai = $transaksi->sum(function ($item) {
            return $item->jumlah_transaksi * ($item->barang->harga ?? 0);
        });

        return view('manajer.laporan', compact(
            'transaksi',
            'totalTransaksi',
            'totalMasuk',
            'totalKeluar',
            'totalTarik',
            'estimasiNilai'
        ));
    }

    public function exportCsv(Request $request)
    {
        $transaksi = $this->bangunQueryLaporan($request)->get();
        $namaFile = 'laporan-transaksi-gudang-xyz-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($transaksi) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'ID Transaksi',
                'Tanggal Transaksi',
                'Jenis Transaksi',
                'Nama Barang',
                'Kategori',
                'Mitra Perusahaan',
                'Jumlah',
                'Satuan',
                'Harga Satuan (Rp)',
                'Nilai Transaksi (Rp)',
                'Status',
                'Tanggal Verifikasi',
            ]);

            foreach ($transaksi as $item) {
                $harga = $item->barang->harga ?? 0;
                $nilai = $harga * $item->jumlah_transaksi;

                fputcsv($handle, [
                    $item->id_transaksi,
                    $item->tanggal_transaksi,
                    strtoupper($item->tipe_transaksi),
                    $item->barang->nama_barang ?? '-',
                    $item->barang->kategori->jenis_kategori ?? '-',
                    $item->partner->nama_perusahaan ?? '-',
                    $item->jumlah_transaksi,
                    $item->barang->satuan_barang ?? '-',
                    $harga,
                    $nilai,
                    ucfirst($item->status),
                    $item->tanggal_admin_verifikasi ?? '-',
                ]);
            }

            fclose($handle);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function bangunQueryLaporan(Request $request)
    {
        $query = Transaksi::with(['barang.kategori', 'partner', 'admin']);

        if ($request->filled('dari')) {
            $query->where('tanggal_transaksi', '>=', $request->dari);
        }

        if ($request->filled('sampai')) {
            $query->where('tanggal_transaksi', '<=', $request->sampai);
        }

        if ($request->filled('tipe')) {
            $query->where('tipe_transaksi', $request->tipe);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return $query->orderBy('tanggal_transaksi', 'desc')->orderBy('id_transaksi', 'desc');
    }

    private function formatBulanIndo(string $ym): string
    {
        $daftarBulan = [
            '01' => 'Jan',
            '02' => 'Feb',
            '03' => 'Mar',
            '04' => 'Apr',
            '05' => 'Mei',
            '06' => 'Jun',
            '07' => 'Jul',
            '08' => 'Agu',
            '09' => 'Sep',
            '10' => 'Okt',
            '11' => 'Nov',
            '12' => 'Des',
        ];

        $pecah = explode('-', $ym);
        $tahun = $pecah[0] ?? '';
        $bulan = $daftarBulan[$pecah[1] ?? ''] ?? $ym;

        return $bulan . ' ' . $tahun;
    }
}