@extends('layouts.dashboard')

@section('title', 'Detail Absensi Karyawan')

@php $activePage = 'Absensi'; @endphp

@section('content')
    @php
        $tanggal = $tanggal ?? now()->toDateString();
        $absensiList = $absensiList ?? collect();
        $total = $total ?? null;

        $tanggalObj = \Carbon\Carbon::parse($tanggal);
        $hariIndo = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
        ];

        $hari = $hariIndo[$tanggalObj->format('l')] ?? $tanggalObj->format('l');
    @endphp

    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div>
                <h5 class="mb-1">
                    <i class="fas fa-user-clock me-2"></i>
                    Detail Absensi {{ $hari }}, {{ $tanggalObj->format('d M Y') }}
                </h5>
                <small class="text-muted">Lihat rekap absensi karyawan untuk tanggal ini.</small>
            </div>
            <div class="text-end">
                @if ($total)
                    <div class="small text-muted">
                        Total: <strong>{{ (int) $total->total }}</strong>
                        &nbsp;|&nbsp;
                        Hadir: <strong class="text-success">{{ (int) $total->hadir }}</strong>
                        &nbsp;|&nbsp;
                        Tidak Hadir: <strong class="text-danger">{{ (int) $total->tidak_hadir }}</strong>
                    </div>
                @endif
                <div class="mt-2 d-flex gap-2 justify-content-end">
                    <a href="{{ auth()->user()->role === 'owner' ? route('owner.absensi') : route('manajer.absensi') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Riwayat
                    </a>
                    @if(auth()->user()->role !== 'owner')
                    <a href="{{ route('manajer.absensi.edit', ['tanggal' => $tanggalObj->toDateString()]) }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-edit me-1"></i> Edit Absensi
                    </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 4%">No</th>
                                <th style="width: 26%">Nama Karyawan</th>
                                <th style="width: 10%">Status</th>
                                <th style="width: 14%">Jam Masuk</th>
                                <th style="width: 13%">Jenis Absen</th>
                                <th style="width: 20%">Keterangan</th>
                                <th style="width: 13%">Bukti Sakit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($absensiList as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ optional($item->karyawan)->nama ?? '-' }}</td>
                                    <td>
                                        @if ($item->status_hadir === 'hadir')
                                            <span class="badge bg-success">Hadir</span>
                                        @else
                                            <span class="badge bg-danger">Tidak Hadir</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($item->jam_masuk)
                                            {{ \Carbon\Carbon::parse($item->jam_masuk)->format('H:i') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $label = strtoupper($item->jenis_absen ?? '-');
                                        @endphp
                                        <span class="badge bg-light text-dark">{{ $label }}</span>
                                    </td>
                                    <td>{{ $item->keterangan_absen ?? '-' }}</td>
                                    <td>
                                        @if (!empty($item->bukti_sakit_url))
                                            <a
                                                href="{{ $item->bukti_sakit_url }}"
                                                target="_blank"
                                                class="btn btn-info btn-sm"
                                            >
                                                <i class="fas fa-eye me-1"></i> Lihat
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="fas fa-user-clock fa-3x text-muted mb-3"></i>
                                        <p class="text-muted mb-0">Belum ada data absensi untuk tanggal ini.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
