@php($userRole = auth()->user()?->role)
@php($isOwner = $userRole === \App\Models\User::ROLE_OWNER)

@if ($karyawanList->isEmpty())
    <tr>
        <td colspan="7" class="text-center py-4">
            <i class="fas fa-users fa-3x text-muted mb-3"></i>
            <p class="text-muted mb-0">Belum ada data karyawan.</p>
        </td>
    </tr>
@else
    @foreach ($karyawanList as $index => $karyawan)
        <tr>
            <td>{{ $karyawanList->firstItem() + $index }}</td>
            <td>
                @if ($karyawan->poto_profile)
                    <img src="{{ $karyawan->foto_profil_url ?? asset('php/assets/img/profile/default.png') }}"
                         class="rounded-circle"
                         style="width: 40px; height: 40px; object-fit: cover;"
                         alt="Foto Profil">
                @else
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width: 40px; height: 40px; background-color: #f0f0f0;">
                        <i class="fas fa-user text-muted"></i>
                    </div>
                @endif
            </td>
            <td>{{ $karyawan->nama }}</td>
            <td>
                <span class="badge bg-light text-dark">{{ $karyawan->jabatan?->nama_jabatan ?? '-' }}</span>
            </td>
            <td>
                @php
                    $shiftNames = $karyawan->shifts
                        ? $karyawan->shifts->pluck('nama_shift')->filter()->unique()->values()->all()
                        : [];
                @endphp
                {{ empty($shiftNames) ? '-' : implode(', ', $shiftNames) }}
            </td>
            <td>
                @if ($karyawan->status_aktif)
                    <span class="badge bg-success">Aktif</span>
                @else
                    <span class="badge bg-secondary">Non-Aktif</span>
                @endif
            </td>
            <td>
                <div class="d-flex gap-1">
                    <a href="{{ $isOwner ? route('owner.karyawan.show', $karyawan->id_karyawan) : route('manajer.karyawan.show', $karyawan->id_karyawan) }}"
                       class="btn btn-sm btn-outline-info"
                       title="Detail">
                        <i class="fas fa-eye"></i>
                    </a>
                    @unless($isOwner)
                        <a href="{{ route('manajer.karyawan.edit', $karyawan->id_karyawan) }}"
                           class="btn btn-sm btn-outline-warning"
                           title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <button type="button"
                                class="btn btn-sm btn-outline-danger btn-delete"
                                data-id="{{ $karyawan->id_karyawan }}"
                                data-nama="{{ $karyawan->nama }}"
                                data-bs-toggle="modal"
                                data-bs-target="#confirmDeleteModal"
                                title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    @endunless
                </div>
            </td>
        </tr>
    @endforeach
@endif
