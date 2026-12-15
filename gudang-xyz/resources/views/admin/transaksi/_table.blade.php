<div class="table-responsive">
    <table class="table table-hover mb-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Nama Barang</th>
                <th>Mitra Perusahaan</th>
                <th class="text-end">Jumlah</th>
                <th>Status Transaksi</th>
                <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($riwayat as $item)
                <tr>
                    <td>#{{ $item->id_transaksi }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_transaksi)->format('d M Y') }}</td>
                    <td class="text-uppercase fw-semibold">{{ $item->tipe_transaksi }}</td>
                    <td class="fw-semibold">{{ $item->barang->nama_barang }}</td>
                    <td>{{ $item->partner->nama_perusahaan }}</td>
                    <td class="angka-nominal fw-bold">{{ $item->jumlah_transaksi }} {{ $item->barang->satuan_barang }}</td>
                    <td>
                        <span class="badge-kategori badge-{{ $item->status }}">
                            {{ ucfirst($item->status) }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            @if($item->tipe_transaksi === 'keluar' && $item->status === 'diverifikasi')
                                <form action="{{ route('admin.transaksi.status', $item->id_transaksi) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="dikirim">
                                    <button type="submit" class="btn btn-outline-primary btn-icon" title="Tandai Dikirim" aria-label="Tandai Dikirim">
                                        <i class="bi bi-truck"></i>
                                    </button>
                                </form>
                            @elseif($item->tipe_transaksi === 'keluar' && $item->status === 'dikirim')
                                <form action="{{ route('admin.transaksi.status', $item->id_transaksi) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="diterima">
                                    <button type="submit" class="btn btn-outline-success btn-icon" title="Tandai Diterima" aria-label="Tandai Diterima">
                                         <i class="bi bi-check2-all"></i>
                                    </button>
                                </form>
                            @endif

                            <a href="{{ route('admin.transaksi.edit', $item->id_transaksi) }}" class="btn btn-outline-secondary btn-icon" title="Ubah Transaksi" aria-label="Ubah Transaksi">
                                <i class="bi bi-pencil"></i>
                            </a>

                            <form action="{{ route('admin.transaksi.destroy', $item->id_transaksi) }}" method="POST" onsubmit="return confirm('Hapus riwayat transaksi #{{ $item->id_transaksi }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-icon" title="Hapus Transaksi" aria-label="Hapus Transaksi">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center py-4 text-muted">
                        Data riwayat transaksi tidak ditemukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3">
    <small class="text-muted">
        Menampilkan {{ $riwayat->firstItem() ?? 0 }}–{{ $riwayat->lastItem() ?? 0 }} dari {{ $riwayat->total() }} transaksi
    </small>
    <div class="paginasi-rapi">
        {{ $riwayat->links() }}
    </div>
</div>
</div>