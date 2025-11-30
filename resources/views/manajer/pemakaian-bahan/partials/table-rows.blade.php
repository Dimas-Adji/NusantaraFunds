@forelse($pemakaianList ?? [] as $pemakaian)
    <tr>
        <td>{{ $loop->iteration + (($pemakaianList->currentPage() - 1) * $pemakaianList->perPage()) }}</td>
        <td>{{ optional($pemakaian->tanggal)->locale('id')->translatedFormat('d M Y') ?? '-' }}</td>
        <td class="text-end">{{ $pemakaian->item_count ?? 0 }} bahan</td>
        <td class="text-end fw-semibold">{{ number_format($pemakaian->total_jumlah_transaksi ?? 0, 2, ',', '.') }}</td>
        <td>{{ $pemakaian->keterangan ?? '-' }}</td>
        <td>
            @if($pemakaian->manajerInput)
                <small class="text-muted">{{ $pemakaian->manajerInput->full_name }}</small>
            @else
                <small class="text-muted">-</small>
            @endif
        </td>
        <td class="text-nowrap">
            <a href="{{ $isOwner ? route('owner.pemakaian-bahan.show', $pemakaian) : route('manajer.pemakaian-bahan.show', $pemakaian) }}" class="btn btn-sm btn-outline-info" title="Detail">
                <i class="fas fa-eye"></i>
            </a>
            @unless($isOwner)
                <form method="POST" action="{{ route('manajer.pemakaian-bahan.destroy', $pemakaian) }}" class="d-inline form-delete-pemakaian">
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
        <td colspan="7" class="text-center py-4 text-muted">
            <i class="fas fa-balance-scale-right fa-3x text-muted mb-3"></i>
            <p class="mb-0">Belum ada data pemakaian.</p>
        </td>
    </tr>
@endforelse
