@if ($riwayat->isEmpty())
    <tr>
        <td colspan="6" class="text-center py-4">
            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
            <p class="text-muted mb-0">Belum ada transaksi modal.</p>
        </td>
    </tr>
@else
    @foreach ($riwayat as $index => $item)
        <tr>
            <td>{{ ($riwayat->firstItem() ?? 0) + $index }}</td>
            <td>{{ $item->tanggal?->format('Y-m-d H:i') ?? '-' }}</td>
            <td>{{ ucfirst(str_replace('_', ' ', $item->tipe)) }}</td>
            <td>{{ $item->keterangan ?? '-' }}</td>
            <td class="text-end text-success">
                @if ($item->arah === 'masuk')
                    Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                @else
                    -
                @endif
            </td>
            <td class="text-end text-danger">
                @if ($item->arah === 'keluar')
                    Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                @else
                    -
                @endif
            </td>
        </tr>
    @endforeach
@endif
