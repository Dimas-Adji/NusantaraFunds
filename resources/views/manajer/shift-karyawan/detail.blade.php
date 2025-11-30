@extends('layouts.dashboard')

@section('title', 'Detail Shift Karyawan')

@php($activePage = 'Karyawan')
@php($userRole = auth()->user()?->role)
@php($isOwner = $userRole === \App\Models\User::ROLE_OWNER)

@section('header_icon', 'fas fa-business-time')
@section('header_title', 'Detail Shift Karyawan')
@section('header_subtitle', 'Informasi lengkap mengenai shift karyawan yang dipilih.')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-business-time me-2"></i>Detail Shift
                </h4>
                <div class="d-flex gap-2">
                    <a href="{{ $isOwner ? route('owner.shift-karyawan') : route('manajer.shift-karyawan') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
                    </a>
                    @unless($isOwner)
                        <a href="{{ route('manajer.shift-karyawan.edit', $shift) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i> Edit
                        </a>
                    @endunless
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h5 class="mb-3">Informasi Utama</h5>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Nama Shift</div>
                            <div class="col-sm-8">
                                <span class="badge bg-primary">{{ $shiftData['nama_shift'] }}</span>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Jam Kerja</div>
                            <div class="col-sm-8">
                                <i class="fas fa-clock text-success me-2"></i>
                                <span class="fw-bold">{{ \Carbon\Carbon::parse($shiftData['jam_masuk'])->format('H:i') }}</span>
                                <span class="mx-2">-</span>
                                <span class="fw-bold">{{ \Carbon\Carbon::parse($shiftData['jam_keluar'])->format('H:i') }}</span>
                                <span class="badge bg-success ms-2">
                                    {{ \Carbon\Carbon::parse($shiftData['jam_keluar'])->diffInHours(\Carbon\Carbon::parse($shiftData['jam_masuk'])) }} jam
                                </span>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Keterangan</div>
                            <div class="col-sm-8">
                                @if($shiftData['keterangan_shift'])
                                    <span class="badge bg-info">{{ $shiftData['keterangan_shift'] }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Tanggal Terjadi</div>
                            <div class="col-sm-8">
                                @if($shiftData['tanggal_terjadi'])
                                    <i class="fas fa-calendar-alt text-primary me-2"></i>
                                    {{ \Carbon\Carbon::parse($shiftData['tanggal_terjadi'])->format('d F Y') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h5 class="mb-3">Hari Kerja</h5>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($hariOptions as $hari)
                                <span class="badge {{ $hariList->contains($hari) ? 'bg-success' : 'bg-secondary' }} p-2">
                                    <i class="fas {{ $hariList->contains($hari) ? 'fa-check-circle' : 'fa-times-circle' }} me-1"></i>
                                    {{ $hariMapping[$hari] }}
                                </span>
                            @endforeach
                        </div>
                        <div class="mt-2">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Shift aktif pada {{ $hariList->count() }} hari: 
                                {{ $hariList->map(fn($h) => $hariMapping[$h])->join(', ') }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h5 class="mb-3">Statistik</h5>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">Total Hari</span>
                            <span class="badge bg-primary fs-6">{{ $groupShifts->count() }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-muted">Karyawan Ditugaskan</span>
                            <span class="badge bg-success fs-6">{{ $assignedKaryawan->count() }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted">Durasi Shift</span>
                            <span class="badge bg-info fs-6">
                                {{ \Carbon\Carbon::parse($shiftData['jam_keluar'])->diffInHours(\Carbon\Carbon::parse($shiftData['jam_masuk'])) }} jam
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Karyawan Ditugaskan Section -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">
                            <i class="fas fa-users text-warning me-2"></i>Karyawan Ditugaskan
                            <span class="badge bg-warning ms-2">{{ $assignedKaryawan->count() }}</span>
                        </h5>
                    </div>
                    <div class="card-body">
                        @if($assignedKaryawan->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Karyawan</th>
                                            <th>Jabatan</th>
                                            <th>Status</th>
                                            <th>Tanggal Bergabung</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($assignedKaryawan as $index => $karyawan)
                                            <tr>
                                                <td>{{ $index + 1 }}</td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        @if($karyawan->poto_profile)
                                                            <img src="{{ asset('storage/karyawan/' . $karyawan->poto_profile) }}" 
                                                                 alt="{{ $karyawan->nama }}" 
                                                                 class="rounded-circle me-2" 
                                                                 style="width: 32px; height: 32px; object-fit: cover;">
                                                        @else
                                                            <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center me-2" 
                                                                 style="width: 32px; height: 32px;">
                                                                <i class="fas fa-user text-white"></i>
                                                            </div>
                                                        @endif
                                                        <div>
                                                            <div class="fw-semibold">{{ $karyawan->nama }}</div>
                                                            <small class="text-muted">{{ $karyawan->email }}</small>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    @if($karyawan->jabatan)
                                                        <span class="badge bg-primary">{{ $karyawan->jabatan->nama_jabatan }}</span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($karyawan->status_aktif)
                                                        <span class="badge bg-success">Aktif</span>
                                                    @else
                                                        <span class="badge bg-danger">Non-aktif</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($karyawan->tanggal_bergabung)
                                                        {{ \Carbon\Carbon::parse($karyawan->tanggal_bergabung)->format('d M Y') }}
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                <p class="text-muted mb-0">Belum ada karyawan yang ditugaskan ke shift ini.</p>
                                <a href="{{ route('manajer.karyawan.index') }}" class="btn btn-primary mt-3">
                                    <i class="fas fa-user-plus me-2"></i>Tugaskan Karyawan
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Log Information -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0">
                            <i class="fas fa-history text-secondary me-2"></i>Informasi Log
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <small class="text-muted">Dibuat pada:</small>
                                <div class="fw-semibold">
                                    {{ $shiftData['created_at']->format('d F Y H:i:s') }}
                                </div>
                                @if($shiftData['id_manajer_input'])
                                    <small class="text-muted">oleh {{ $shiftData['id_manajer_input'] }}</small>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <small class="text-muted">Terakhir diperbarui:</small>
                                <div class="fw-semibold">
                                    {{ $shiftData['updated_at']->format('d F Y H:i:s') }}
                                </div>
                                @if($shiftData['id_manajer_update'])
                                    <small class="text-muted">oleh {{ $shiftData['id_manajer_update'] }}</small>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
