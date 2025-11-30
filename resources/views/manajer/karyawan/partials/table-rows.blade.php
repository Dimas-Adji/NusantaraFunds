@if($karyawanList->isEmpty())
    <tr>
        <td colspan="7" class="text-center py-4">
            <i class="fas fa-users fa-3x text-muted mb-3"></i>
            <p class="text-muted mb-0">Belum ada data karyawan.</p>
        </td>
    </tr>
@else
    @foreach($karyawanList as $index => $karyawan)
        <tr>
            <td>{{ $karyawanList->firstItem() + $index }}</td>
            <td>
                @if($karyawan->poto_profile)
                    <img src="{{ $karyawan->foto_profil_url ?: asset('storage/foto_karyawan/' . $karyawan->poto_profile) }}" 
                         alt="{{ $karyawan->nama }}" 
                         class="rounded-circle" 
                         style="width: 40px; height: 40px; object-fit: cover;">
                @else
                    <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center" 
                         style="width: 40px; height: 40px;">
                        <i class="fas fa-user text-white"></i>
                    </div>
                @endif
            </td>
            <td>{{ $karyawan->nama }}</td>
            <td>{{ $karyawan->jabatan?->nama_jabatan ?? '-' }}</td>
            <td>
                @if($karyawan->shifts && $karyawan->shifts->count() > 0)
                    @foreach($karyawan->shifts->take(2) as $shift)
                        <span class="badge bg-primary me-1">{{ $shift->nama_shift }}</span>
                    @endforeach
                    @if($karyawan->shifts->count() > 2)
                        <span class="badge bg-secondary">+{{ $karyawan->shifts->count() - 2 }}</span>
                    @endif
                @else
                    <span class="text-muted">-</span>
                @endif
            </td>
            <td>
                @if($karyawan->status_aktif)
                    <span class="badge bg-success">Aktif</span>
                @else
                    <span class="badge bg-danger">Non-Aktif</span>
                @endif
            </td>
            <td>
                <div class="btn-group" role="group">
                    <a href="{{ route('manajer.karyawan.show', $karyawan->id_karyawan) }}" 
                       class="btn btn-sm btn-outline-primary" 
                       title="Detail">
                        <i class="fas fa-eye"></i>
                    </a>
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
                </div>
            </td>
        </tr>
    @endforeach
@endif