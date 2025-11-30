@extends('layouts.dashboard')

@section('title', 'Detail Karyawan')

@php($activePage = 'Karyawan')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-id-card me-2"></i>Detail Karyawan
                </h4>
                <div class="d-flex gap-2">
                    @if(auth()->user()->role !== 'owner')
                    <a href="{{ route('manajer.karyawan.edit', $karyawan->id_karyawan) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                    @endif
                    <a href="{{ auth()->user()->role === 'owner' ? route('owner.karyawan') : route('manajer.karyawan') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-4 text-center">
                        @if ($karyawan->poto_profile)
                            <img src="{{ $karyawan->foto_profil_url ?? asset('php/assets/img/profile/default.png') }}" class="img-fluid rounded mb-3" style="max-height: 220px; object-fit: cover;" alt="Foto Profil">
                        @else
                            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                                 style="width: 120px; height: 120px; background-color: #f0f0f0;">
                                <i class="fas fa-user fa-3x text-muted"></i>
                            </div>
                        @endif

                        <span class="badge px-3 py-2 fs-6 {{ $karyawan->status_aktif ? 'bg-success' : 'bg-secondary' }}">
                            {{ $karyawan->status_aktif ? 'Aktif' : 'Non-Aktif' }}
                        </span>
                    </div>
                    <div class="col-md-8">
                        <h5 class="mb-1">{{ $karyawan->nama }}</h5>
                        <p class="text-muted mb-2">ID: {{ $karyawan->id_karyawan }}</p>

                        <p class="mb-2">
                            <strong>Jabatan:</strong>
                            <span>{{ $karyawan->jabatan?->nama_jabatan ?? '-' }}</span>
                        </p>

                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <strong>Gaji Pokok:</strong>
                                    <span>Rp {{ number_format($karyawan->gaji_pokok, 0, ',', '.') }}</span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <strong>Tunjangan:</strong>
                                    <span>Rp {{ number_format($karyawan->tunjangan, 0, ',', '.') }}</span>
                                </p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <strong>No HP:</strong>
                                    <span>{{ $karyawan->no_hp ?? '-' }}</span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-2">
                                    <strong>Email:</strong>
                                    <span>{{ $karyawan->email ?? '-' }}</span>
                                </p>
                            </div>
                        </div>

                        <p class="mb-2">
                            <strong>Alamat:</strong>
                            <span>{{ $karyawan->alamat ?? '-' }}</span>
                        </p>

                        @if(isset($shiftGroups) && $shiftGroups->isNotEmpty())
                            <hr class="mt-4">
                            <h5 class="mb-2">
                                <i class="fas fa-business-time me-2"></i>Shift Karyawan
                            </h5>
                            <div class="table-responsive mb-3">
                                <table class="table table-sm align-middle">
                                    <thead>
                                    <tr>
                                        <th>Nama Shift</th>
                                        <th>Hari</th>
                                        <th>Jam</th>
                                        <th>Keterangan</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($shiftGroups as $shift)
                                        <tr>
                                            <td>{{ $shift->nama_shift ?? '-' }}</td>
                                            <td>{{ $shift->hari_display ?? ucfirst($shift->hari) }}</td>
                                            <td>
                                                {{ optional($shift->jam_masuk)->format('H:i') ?? '-' }}
                                                -
                                                {{ optional($shift->jam_keluar)->format('H:i') ?? '-' }}
                                            </td>
                                            <td>{{ $shift->keterangan_shift ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif

                        <div class="mt-3">
                            <a href="{{ route('manajer.karyawan.shifts', $karyawan) }}" class="btn btn-primary">
                                <i class="fas fa-link me-1"></i>Kaitkan Shift
                            </a>
                        </div>

                        <hr class="mt-4">

                        <p class="mb-1">
                            <strong>Input oleh:</strong>
                            <span>
                                @if ($karyawan->manajerInput)
                                    {{ $karyawan->manajerInput->nama_depan }} {{ $karyawan->manajerInput->nama_belakang }}
                                @else
                                    Tidak diketahui
                                @endif
                            </span>
                        </p>
                        <p class="mb-1">
                            <strong>Dibuat:</strong>
                            <span>{{ optional($karyawan->created_at)->format('d M Y H:i') ?? '-' }}</span>
                        </p>
                        <p class="mb-1">
                            <strong>Terakhir diupdate:</strong>
                            <span>
                                @if ($karyawan->update_at)
                                    {{ $karyawan->update_at->format('d M Y H:i') }}
                                @else
                                    Belum pernah diupdate
                                @endif
                            </span>
                        </p>
                        <p class="mb-0">
                            <strong>Diupdate oleh:</strong>
                            <span>
                                @if ($karyawan->manajerUpdate)
                                    {{ $karyawan->manajerUpdate->nama_depan }} {{ $karyawan->manajerUpdate->nama_belakang }}
                                @else
                                    -
                                @endif
                            </span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
