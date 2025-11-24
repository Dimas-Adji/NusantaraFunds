@php
    $hariIndo = $hariIndo ?? [
        'Sunday' => 'Minggu',
        'Monday' => 'Senin',
        'Tuesday' => 'Selasa',
        'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis',
        'Friday' => 'Jumat',
        'Saturday' => 'Sabtu',
    ];
@endphp

@forelse ($absensiList as $index => $row)
    @php
        $tanggal = \Carbon\Carbon::parse($row->tanggal);
        $hari = $hariIndo[$tanggal->format('l')] ?? $tanggal->format('l');
    @endphp
    <tr>
        <td>{{ $index + 1 }}</td>
        <td>
            <div>{{ $hari }}, {{ $tanggal->format('d M Y') }}</div>
        </td>
        <td class="text-success fw-semibold">{{ (int) ($row->jumlah_hadir ?? 0) }}</td>
        <td class="text-danger fw-semibold">{{ (int) ($row->jumlah_tidak_hadir ?? 0) }}</td>
        <td>{{ (int) $totalKaryawanAktif }}</td>
        <td>
            <div class="d-flex gap-1 flex-wrap">
                <a
                    href="{{ route('manajer.absensi.show', ['tanggal' => $tanggal->toDateString()]) }}"
                    class="btn btn-sm btn-outline-info"
                    title="Detail Absensi"
                >
                    <i class="fas fa-eye"></i>
                </a>
                <a
                    href="{{ route('manajer.absensi.edit', ['tanggal' => $tanggal->toDateString()]) }}"
                    class="btn btn-sm btn-outline-warning"
                    title="Edit Absensi"
                >
                    <i class="fas fa-edit"></i>
                </a>
                <form
                    method="POST"
                    action="{{ route('manajer.absensi.destroy', ['tanggal' => $tanggal->toDateString()]) }}"
                    class="form-delete-absensi"
                    data-tanggal="{{ $tanggal->toDateString() }}"
                    data-hadir="{{ (int) ($row->jumlah_hadir ?? 0) }}"
                    data-tidak-hadir="{{ (int) ($row->jumlah_tidak_hadir ?? 0) }}"
                >
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="btn btn-sm btn-outline-danger"
                        title="Hapus Absensi"
                    >
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="6" class="text-center py-4">
            <i class="fas fa-user-clock fa-3x text-muted mb-3"></i>
            <p class="text-muted mb-0">Belum ada data absensi.</p>
        </td>
    </tr>
@endforelse
