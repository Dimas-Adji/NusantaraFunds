@php($userRole = auth()->user()?->role)
@php($isOwner = $userRole === \App\Models\User::ROLE_OWNER)

@forelse ($pendapatanList as $pendapatan)
    <tr>
        <td>{{ $loop->iteration + ($pendapatanList->currentPage() - 1) * $pendapatanList->perPage() }}</td>
        <td>{{ $pendapatan->tanggal_pendapatan ? \Carbon\Carbon::parse($pendapatan->tanggal_pendapatan)->locale('id')->translatedFormat('l, d M Y H:i') : '-' }}</td>
        <td>
            <span class="badge bg-light text-dark">{{ $pendapatan->sumber_pendapatan ?? '-' }}</span>
        </td>
        <td>
            <span class="badge bg-light text-dark">{{ optional($pendapatan->kategori)->nama_kategori ?? '-' }}</span>
        </td>
        <td class="fw-bold text-success">
            <div class="d-flex justify-content-between align-items-center">
                <span>Rp</span>
                <span class="text-end">{{ number_format($pendapatan->jumlah_pendapatan, 0, ',', '.') }}</span>
            </div>
        </td>
        <td>
            @if ($pendapatan->manajerInput)
                <small class="text-muted">{{ $pendapatan->manajerInput->full_name }}</small>
            @else
                <small class="text-muted">-</small>
            @endif
        </td>
        <td>
            @php($isKasirPendapatan = $pendapatan->id_manajer_input === null && $pendapatan->keterangan === 'Pendapatan otomatis dari tutup kasir.')
            <div class="d-flex gap-1">
                <a href="{{ $isOwner ? route('owner.pendapatan.show', $pendapatan) : route('manajer.pendapatan.show', $pendapatan) }}" class="btn btn-sm btn-outline-info" title="Detail">
                    <i class="fas fa-eye"></i>
                </a>
                @unless($isOwner)
                    @unless($isKasirPendapatan)
                        <a href="{{ route('manajer.pendapatan.edit', $pendapatan) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                    @endunless
                    <form method="POST" action="{{ route('manajer.pendapatan.destroy', $pendapatan) }}" class="form-delete-pendapatan">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                @endunless
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="7" class="text-center py-4">
            <i class="fas fa-arrow-circle-down fa-3x text-muted mb-3"></i>
            <p class="text-muted mb-0">Belum ada data pendapatan.</p>
        </td>
    </tr>
@endforelse
