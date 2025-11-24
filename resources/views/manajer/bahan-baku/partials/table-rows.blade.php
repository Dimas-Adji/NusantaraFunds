@php
    $no = ($bahanList->currentPage() - 1) * $bahanList->perPage() + 1;
    $userRole = auth()->user()?->role;
    $isOwner = $userRole === \App\Models\User::ROLE_OWNER;
@endphp

@if($bahanList->isEmpty())
    <tr>
        <td colspan="7" class="text-center py-4">
            <i class="fas fa-boxes fa-3x text-muted mb-3"></i>
            <p class="text-muted mb-0">Belum ada data bahan baku.</p>
        </td>
    </tr>
@else
    @foreach($bahanList as $bahan)
        <tr>
            <td>{{ $no++ }}</td>
            <td>{{ $bahan->nama_bahan ?? '-' }}</td>
            <td class="text-end">{{ number_format($bahan->stok ?? 0, 2, ',', '.') }}</td>
            <td>{{ strtoupper($bahan->satuan ?? '-') }}</td>
            <td>{{ $bahan->keterangan ?? '-' }}</td>
            <td>
                <div class="d-flex gap-1">
                    <a href="{{ $isOwner ? route('owner.bahan-baku.show', $bahan) : route('manajer.bahan-baku.show', $bahan) }}" class="btn btn-sm btn-outline-info" title="Detail">
                        <i class="fas fa-eye"></i>
                    </a>
                    @unless($isOwner)
                        <a href="{{ route('manajer.bahan-baku.edit', $bahan) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('manajer.bahan-baku.destroy', $bahan) }}" method="POST" class="form-delete-bahan-baku">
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
    @endforeach
@endif
