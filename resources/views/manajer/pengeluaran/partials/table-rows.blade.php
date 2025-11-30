@php($userRole = auth()->user()?->role)
@php($isOwner = $userRole === \App\Models\User::ROLE_OWNER)

@forelse ($pengeluaranList as $pengeluaran)
    <tr>
        <td>{{ $loop->iteration + ($pengeluaranList->firstItem() - 1) }}</td>
        <td>{{ optional($pengeluaran->tanggal)->locale('id')->translatedFormat('l, d M Y H:i') ?? '-' }}</td>
        <td>{{ $pengeluaran->nama_pengeluaran ?? '-' }}</td>
        <td>
            <span class="badge bg-light text-dark">{{ $pengeluaran->kategori->nama_kategori ?? '-' }}</span>
        </td>
        <td class="fw-bold text-danger">
            <div class="d-flex justify-content-between align-items-center">
                <span>Rp</span>
                <span class="text-end">{{ number_format($pengeluaran->jumlah, 0, ',', '.') }}</span>
            </div>
        </td>
        <td>
            @if ($pengeluaran->manajerInput)
                <small class="text-muted">{{ $pengeluaran->manajerInput->full_name }}</small>
            @else
                <small class="text-muted">-</small>
            @endif
        </td>
        <td>
            <div class="d-flex gap-1">
                <a href="{{ $isOwner ? route('owner.pengeluaran.show', $pengeluaran) : route('manajer.pengeluaran.show', $pengeluaran) }}" class="btn btn-sm btn-outline-info" title="Detail">
                    <i class="fas fa-eye"></i>
                </a>
                @unless($isOwner)
                    <a href="{{ route('manajer.pengeluaran.edit', $pengeluaran) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form method="POST" action="{{ route('manajer.pengeluaran.destroy', $pengeluaran) }}" class="form-delete-pengeluaran">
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
        <td colspan="6" class="text-center py-4">
            <i class="fas fa-arrow-circle-up fa-3x text-muted mb-3"></i>
            <p class="text-muted mb-0">Belum ada data pengeluaran.</p>
        </td>
    </tr>
@endforelse
