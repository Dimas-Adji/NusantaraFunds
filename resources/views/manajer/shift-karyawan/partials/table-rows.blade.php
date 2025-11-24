@php($userRole = auth()->user()?->role)
@php($isOwner = $userRole === \App\Models\User::ROLE_OWNER)

@forelse($shiftList as $shift)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $shift->nama_shift ?? '-' }}</td>
        <td>{{ $shift->hari_display ?? ucfirst($shift->hari) }}</td>
        <td>
            {{ \Carbon\Carbon::parse($shift->jam_masuk)->format('H:i') }}
            -
            {{ \Carbon\Carbon::parse($shift->jam_keluar)->format('H:i') }}
        </td>
        <td>{{ $shift->keterangan_shift ?? '-' }}</td>
        <td>{{ (int)($shift->karyawans_count ?? 0) }}</td>
        <td class="text-center">
            <div class="d-flex justify-content-center gap-1">
                <a href="{{ $isOwner ? route('owner.shift-karyawan.karyawan', $shift) : route('manajer.shift-karyawan.karyawan', $shift) }}" class="btn btn-sm btn-outline-info" title="Detail Shift">
                    <i class="fas fa-eye"></i>
                </a>
                @unless($isOwner)
                    <a href="{{ route('manajer.shift-karyawan.edit', $shift) }}" class="btn btn-sm btn-outline-warning" title="Edit Shift">
                        <i class="fas fa-edit"></i>
                    </a>
                    <form method="POST"
                          action="{{ route('manajer.shift-karyawan.destroy', $shift) }}"
                          class="form-delete-shift"
                          data-nama="{{ $shift->nama_shift ?? '-' }}"
                          data-hari="{{ $shift->hari_display ?? ucfirst($shift->hari) }}"
                          data-jam-masuk="{{ \Carbon\Carbon::parse($shift->jam_masuk)->format('H:i') }}"
                          data-jam-keluar="{{ \Carbon\Carbon::parse($shift->jam_keluar)->format('H:i') }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">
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
            <i class="fas fa-business-time fa-3x text-muted mb-3"></i>
            <p class="text-muted mb-0">Belum ada shift yang terdaftar.</p>
        </td>
    </tr>
@endforelse
