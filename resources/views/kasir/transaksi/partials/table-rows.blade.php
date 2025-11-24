@forelse ($transaksiList as $trx)
    <tr>
        <td class="fw-semibold">{{ $trx->id_transaksi }}</td>
        <td>{{ optional($trx->tanggal)->format('d/m/Y H:i') }}</td>
        <td>{{ $trx->pelanggan->nama_pelanggan ?? '-' }}</td>
        <td>{{ $trx->kasir->full_name ?? '-' }}</td>
        <td>Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</td>
        <td class="text-uppercase">{{ $trx->metode_pembayaran }}</td>
        <td>
            @php($status = $trx->status_pembayaran)
            <span class="badge text-bg-{{ $status === 'lunas' ? 'success' : 'warning' }}">
                {{ ucfirst($status) }}
            </span>
        </td>
        <td>
            <div class="d-flex gap-1">
                <a href="{{ route('kasir.transaksi.show', $trx) }}" class="btn btn-sm btn-outline-info" title="Detail">
                    <i class="fas fa-eye"></i>
                </a>
                <a href="{{ route('kasir.transaksi.struk', $trx) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Cetak Struk">
                    <i class="fas fa-print"></i>
                </a>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="8" class="text-center py-4">
            <i class="fas fa-cash-register fa-3x text-muted mb-3"></i>
            <p class="text-muted mb-0">Belum ada data transaksi.</p>
        </td>
    </tr>
@endforelse
