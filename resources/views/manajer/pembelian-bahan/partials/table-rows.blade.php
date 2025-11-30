@forelse($pembelianList ?? [] as $pembelian)
    <tr>
        <td>{{ $loop->iteration + (($pembelianList->currentPage() - 1) * $pembelianList->perPage()) }}</td>
        <td>{{ optional($pembelian->tanggal_pembelian)->locale('id')->translatedFormat('d M Y') ?? '-' }}</td>
        <td class="text-end">{{ $pembelian->item_count ?? 0 }} bahan</td>
        <td class="text-end fw-semibold">Rp {{ number_format($pembelian->total_harga_transaksi ?? 0, 2, ',', '.') }}</td>
        <td>{{ $pembelian->keterangan ?? '-' }}</td>
        <td>
            @if($pembelian->manajerInput && isset($pembelian->manajerInput->full_name))
                <small class="text-muted">{{ $pembelian->manajerInput->full_name }}</small>
            @else
                <small class="text-muted">-</small>
            @endif
        </td>
        <td class="text-nowrap">
            <a href="{{ $isOwner ? route('owner.pembelian-bahan.show', $pembelian->id_transaksi_pembelian) : route('manajer.pembelian-bahan.show', $pembelian->id_transaksi_pembelian) }}" class="btn btn-sm btn-outline-info" title="Detail">
                <i class="fas fa-eye"></i>
            </a>
            @unless($isOwner)
                <a href="{{ route('manajer.pembelian-bahan.edit', $pembelian->id_transaksi_pembelian) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                    <i class="fas fa-edit"></i>
                </a>
                <form method="POST" action="{{ route('manajer.pembelian-bahan.destroy', $pembelian->id_transaksi_pembelian) }}" class="d-inline form-delete-pembelian">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            @endunless
        </td>
    </tr>
@empty
    <tr>
        <td colspan="7" class="text-center py-4">
            <i class="fas fa-cart-plus fa-3x text-muted mb-3"></i>
            <p class="text-muted mb-0">Belum ada data pembelian.</p>
        </td>
    </tr>
@endforelse
