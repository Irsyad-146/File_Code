<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'id_transaksi';

    protected $fillable = [
        'id_barang',
        'id_partner',
        'id_user',
        'tipe_transaksi',
        'jumlah_transaksi',
        'tanggal_expired',
        'status',
        'tanggal_transaksi',
        'tanggal_admin_verifikasi',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }

    public function partner()
    {
        return $this->belongsTo(User::class, 'id_partner', 'id_user');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }
    public static function queryTerverifikasiPeriode(?string $dari, ?string $sampai)
    {
        $query = self::whereIn('status', ['diverifikasi', 'dikirim', 'diterima']);

        if (!empty($dari)) {
            $query->where('tanggal_transaksi', '>=', $dari);
        }

        if (!empty($sampai)) {
            $query->where('tanggal_transaksi', '<=', $sampai);
        }

        return $query;
    }

    public static function indikatorAnalitik(?string $dari, ?string $sampai): array
    {
        $base = self::queryTerverifikasiPeriode($dari, $sampai);

        $jumlahTransaksi = (clone $base)->count();
        $totalVolume = (int) (clone $base)->sum('jumlah_transaksi');
        $rataRataUnit = round((float) ((clone $base)->avg('jumlah_transaksi') ?? 0), 2);
        $totalMasuk = (int) (clone $base)->where('tipe_transaksi', 'masuk')->sum('jumlah_transaksi');
        $totalKeluar = (int) (clone $base)->where('tipe_transaksi', 'keluar')->sum('jumlah_transaksi');

        $topKeluar = (clone $base)
            ->where('tipe_transaksi', 'keluar')
            ->select('id_barang')
            ->selectRaw('SUM(jumlah_transaksi) as total_unit')
            ->groupBy('id_barang')
            ->orderByDesc('total_unit')
            ->with('barang')
            ->take(5)
            ->get();

        $produkTerlaris = $topKeluar->first();

        return [
            'jumlahTransaksi' => $jumlahTransaksi,
            'totalVolume' => $totalVolume,
            'rataRataUnit' => $rataRataUnit,
            'totalMasuk' => $totalMasuk,
            'totalKeluar' => $totalKeluar,
            'topKeluar' => $topKeluar,
            'produkTerlarisNama' => $produkTerlaris?->barang?->nama_barang ?? '—',
            'produkTerlarisUnit' => (int) ($produkTerlaris->total_unit ?? 0),
            'produkTerlarisSatuan' => $produkTerlaris?->barang?->satuan_barang ?? '',
        ];
    }
}
