@extends('layouts.dashboard')

@section('title', 'Karyawan pada Shift')

@php($activePage = 'Karyawan')
@php($userRole = auth()->user()?->role)
@php($isOwner = $userRole === \App\Models\User::ROLE_OWNER)
@php($shiftIndexRoute = $isOwner ? route('owner.shift-karyawan') : route('manajer.shift-karyawan'))

@section('header_icon', 'fas fa-business-time')
@section('header_title', 'Karyawan pada Shift')
@section('header_subtitle', 'Atur karyawan yang terhubung dengan shift terpilih.')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-1">Detail Shift</h5>
                    <div class="small text-muted">
                        <span class="me-2"><strong>Nama:</strong> {{ $shift->nama_shift ?? '-' }}</span>
                        <span class="me-2"><strong>Hari:</strong> {{ $shift->hari_display ?? ucfirst($shift->hari) }}</span>
                        <span class="me-2"><strong>Jam:</strong>
                            {{ optional($shift->jam_masuk)->format('H:i') ?? '-' }} -
                            {{ optional($shift->jam_keluar)->format('H:i') ?? '-' }}
                        </span>
                    </div>
                </div>
                <a href="{{ $shiftIndexRoute }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Shift
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8 col-md-10">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-3">
                            <i class="fas fa-users me-2 text-primary"></i>Daftar Karyawan pada Shift Ini
                        </h5>

                        @php
                            $karyawanShiftList = $karyawanList->filter(function ($k) use ($selectedKaryawanIds) {
                                return in_array($k->id_karyawan, $selectedKaryawanIds ?? []);
                            });
                        @endphp

                        @if($karyawanShiftList->isEmpty())
                            <p class="text-muted mb-0">Belum ada karyawan yang terhubung ke shift ini.</p>
                        @else
                            <div class="table-responsive">
                                <table class="table table-sm align-middle">
                                    <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Kontak</th>
                                        <th>Jabatan</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($karyawanShiftList as $karyawan)
                                        <tr>
                                            <td>{{ $karyawan->nama }}</td>
                                            <td>{{ $karyawan->email ?? $karyawan->no_hp ?? '-' }}</td>
                                            <td>{{ $karyawan->jabatan->nama_jabatan ?? '-' }}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
