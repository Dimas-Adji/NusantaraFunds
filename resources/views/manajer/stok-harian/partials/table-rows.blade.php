@forelse($bahanList as $index => $bahan)
    <?php
    $stokSistem = $bahan->stok ?? 0;
    $stokFisik = isset($detailMap[$bahan->id_bahan]) 
        ? $detailMap[$bahan->id_bahan]->stok_akhir 
        : 0;
    $catatan = isset($detailMap[$bahan->id_bahan]) 
        ? $detailMap[$bahan->id_bahan]->catatan 
        : '';
    $status = 'text-muted';
    $statusText = 'Belum Input';
    $statusIcon = 'fas fa-clock';
    
    if ($stokFisik > 0) {
        if ($stokFisik <= 0) {
            $status = 'text-danger';
            $statusText = 'Habis';
            $statusIcon = 'fas fa-times-circle';
        } elseif ($stokFisik <= 5) {
            $status = 'text-warning';
            $statusText = 'Menipis';
            $statusIcon = 'fas fa-exclamation-triangle';
        } else {
            $status = 'text-success';
            $statusText = 'Aman';
            $statusIcon = 'fas fa-check-circle';
        }
    }
    ?>
    <tr>
        <td>{{ $index + 1 }}</td>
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
        <td colspan="7" class="text-center text-muted py-4">
            <i class="fas fa-inbox me-2"></i>Belum ada data stok harian untuk tanggal ini
        </td>
    </tr>
@endforelse
