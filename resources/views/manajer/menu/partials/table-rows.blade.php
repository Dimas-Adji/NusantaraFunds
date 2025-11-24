@php($userRole = auth()->user()?->role)
@php($isOwner = $userRole === \App\Models\User::ROLE_OWNER)

@forelse ($menuList as $index => $menu)
    <tr>
        <td>{{ $menuList->firstItem() + $index }}</td>
        <td>{{ $menu->nama_menu }}</td>
        <td>{{ optional($menu->kategori)->nama_kategori ?? '-' }}</td>
        <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
        <td>{{ $menu->stok }}</td>
        <td>
            <div class="d-flex gap-1">
                <a href="{{ $isOwner ? route('owner.menu.show', $menu) : route('manajer.menu.show', $menu) }}" class="btn btn-sm btn-outline-info" title="Detail">
                    <i class="fas fa-eye"></i>
                </a>
                @unless($isOwner)
                    <a href="{{ route('manajer.menu.edit', $menu) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form method="POST" action="{{ route('manajer.menu.destroy', $menu) }}" class="d-inline form-delete-menu">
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
            <i class="fas fa-utensils fa-3x text-muted mb-3"></i>
            <p class="text-muted mb-0">Belum ada data menu.</p>
        </td>
    </tr>
@endforelse
