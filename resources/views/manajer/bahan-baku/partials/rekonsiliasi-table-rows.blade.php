@forelse($bahanList as $index => $bahan)
    <?php
    $stokSistem = $bahan->stok ?? 0;
    $stokFisik = isset($detailMap[$bahan->id_bahan]) 
        ? $detailMap[$bahan->id_bahan]->stok_akhir 
        : 0;
    $catatan = isset($detailMap[$bahan->id_bahan]) 
        ? $detailMap[$bahan->id_bahan]->catatan 
        : '';
    $selisih = $stokFisik - $stokSistem;
    
    if ($selisih > 0) {
        $status = 'text-success';
        $statusText = 'Lebih';
        $statusIcon = 'fas fa-arrow-up';
    } elseif ($selisih < 0) {
        $status = 'text-danger';
        $statusText = 'Kurang';
        $statusIcon = 'fas fa-arrow-down';
    } else {
        $status = 'text-muted';
        $statusText = 'Sesuai';
        $statusIcon = 'fas fa-check';
    }
    ?>
    <tr>
        <td>{{ ($bahanList->currentPage() - 1) * $bahanList->perPage() + $index + 1 }}</td>
        <td>
            <strong>{{ $bahan->nama_bahan }}</strong>
            @if($bahan->keterangan)
                <br><small class="text-muted">{{ $bahan->keterangan }}</small>
            @endif
        </td>
        <td class="text-end">
            <span class="badge bg-primary">{{ number_format($stokSistem, 2) }}</span>
        </td>
        <td class="text-end">
            <span class="badge bg-success">{{ number_format($stokFisik, 2) }}</span>
        </td>
        <td class="text-end">
            <span class="badge {{ $selisih > 0 ? 'bg-success' : ($selisih < 0 ? 'bg-danger' : 'bg-secondary') }}">
                {{ $selisih > 0 ? '+' : '' }}{{ number_format($selisih, 2) }}
            </span>
        </td>
        <td class="text-center">
            <span class="{{ $status }}">
                <i class="{{ $statusIcon }} me-1"></i>{{ $statusText }}
            </span>
        </td>
        <td>{{ $bahan->satuan }}</td>
        <td class="small">{{ $catatan ?: '-' }}</td>
    </tr>
@empty
    <tr>
        <td colspan="8" class="text-center text-muted py-4">
            <i class="fas fa-inbox me-2"></i>Belum ada data rekonsiliasi untuk tanggal ini
        </td>
    </tr>
@endforelse
