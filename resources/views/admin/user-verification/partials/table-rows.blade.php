@forelse ($users as $user)
    <tr>
        <td>
            <div class="fw-semibold">{{ $user->full_name }}</div>
            <div class="text-muted">{{ $user->username }}</div>
        </td>
        <td>
            <div>{{ $user->email }}</div>
            <small class="text-muted">{{ $user->no_hp }}</small>
        </td>
        <td><span class="badge bg-info text-uppercase">{{ $user->role }}</span></td>
        <td>
            <span class="status-badge badge {{ $user->status_verifikasi }}">
                {{ ucfirst($user->status_verifikasi) }}
            </span>
            @if ($user->status_verifikasi === \App\Models\User::STATUS_REJECTED && $user->alasan_penolakan)
                <div class="text-muted small">Alasan: {{ $user->alasan_penolakan }}</div>
            @endif
        </td>
        <td>
            <div>{{ optional($user->tanggal_daftar)->format('d M Y') }}</div>
            <small class="text-muted">{{ optional($user->tanggal_daftar)->format('H:i') }}</small>
        </td>
        <td class="text-end">
            <div class="d-flex justify-content-end gap-1">
                <a href="{{ route('admin.user-verification.show', $user) }}" class="btn btn-sm btn-outline-info" title="Detail">
                    <i class="fas fa-eye"></i>
                </a>
                <form action="{{ route('admin.user-verification.destroy', $user) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Hapus user {{ $user->full_name }}? Tindakan ini tidak dapat dibatalkan.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="6" class="text-center py-5 text-muted">
            <i class="fas fa-user-slash fa-2x mb-2"></i>
            <p class="mb-0">Tidak ada data pengguna sesuai filter.</p>
        </td>
    </tr>
@endforelse
