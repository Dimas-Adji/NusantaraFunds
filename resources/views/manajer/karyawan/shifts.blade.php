@extends('layouts.dashboard')

@section('title', 'Shift Karyawan')

@php($activePage = 'Karyawan')

@section('header_icon', 'fas fa-business-time')
@section('header_title', 'Shift Karyawan')
@section('header_subtitle', 'Atur shift yang terhubung dengan karyawan ini.')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-1">Karyawan: {{ $karyawan->nama }}</h5>
                    <div class="small text-muted">ID: {{ $karyawan->id_karyawan }}</div>
                </div>
                <a href="{{ auth()->user()->role === 'owner' ? route('owner.karyawan.show', $karyawan) : route('manajer.karyawan.show', $karyawan) }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Detail
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-10 col-md-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-3">
                            <i class="fas fa-business-time me-2 text-primary"></i>Pilih Shift untuk Karyawan Ini
                        </h5>

                        <form method="POST" action="{{ route('manajer.karyawan.shifts.update', $karyawan) }}">
                            @csrf

                            @if($shiftGroups->isEmpty())
                                <p class="text-muted mb-0">Belum ada shift yang terdaftar.</p>
                            @else
                                <div class="table-responsive mb-3">
                                    <table class="table table-sm align-middle">
                                        <thead>
                                        <tr>
                                            <th style="width: 40px;">Pilih</th>
                                            <th>Nama Shift</th>
                                            <th>Hari</th>
                                            <th>Jam</th>
                                            <th>Keterangan</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($shiftGroups as $shift)
                                            <tr>
                                                <td>
                                                    <input type="checkbox" name="shift_ids[]"
                                                           value="{{ $shift->group_shift_ids[0] ?? $shift->id_shift }}"
                                                           @checked($shift->is_selected ?? false)>
                                                </td>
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

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fas fa-save me-1"></i>Simpan Shift
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
