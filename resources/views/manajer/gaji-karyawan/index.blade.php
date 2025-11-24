@extends('layouts.dashboard')

@section('title', 'Gaji Karyawan')

@php($activePage = 'Karyawan')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-money-bill-wave me-2"></i>Gaji Karyawan
                </h4>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h6 class="fw-semibold mb-3"><i class="fas fa-filter me-2 text-primary"></i>Filter Bulan</h6>
                        <form method="GET" action="{{ route('manajer.gaji-karyawan') }}" class="row g-2 align-items-end">
                            <div class="col-12">
                                <label for="bulan" class="form-label small fw-semibold">Bulan</label>
                                <input type="month" name="bulan" id="bulan" class="form-control form-control-sm border-primary"
                                       value="{{ $bulanInput }}">
                            </div>
                            <div class="col-12 d-flex justify-content-between pt-2 border-top mt-2">
                                <a href="{{ route('manajer.gaji-karyawan') }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-redo-alt me-1"></i> Reset
                                </a>
                                <button type="submit" class="btn btn-sm btn-primary">
                                    <i class="fas fa-filter me-1"></i> Terapkan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h6 class="fw-semibold mb-2"><i class="fas fa-users me-2 text-success"></i>Ringkasan Karyawan</h6>
                            <p class="mb-1 small text-muted">Total karyawan yang sudah memiliki data gaji pada bulan ini.</p>
                        </div>
                        <div class="mt-2">
                            <h3 class="mb-0">{{ $totalKaryawan }}</h3>
                            <span class="text-muted small">Karyawan digaji</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h6 class="fw-semibold mb-2"><i class="fas fa-coins me-2 text-warning"></i>Total Gaji Bersih</h6>
                            <p class="mb-1 small text-muted">Akumulasi gaji bersih seluruh karyawan pada bulan ini.</p>
                        </div>
                        <div class="mt-2">
                            <h4 class="mb-0">Rp {{ number_format($totalGaji, 0, ',', '.') }}</h4>
                            <span class="text-muted small">Periode: {{ $bulanInput }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title mb-0"><i class="fas fa-list me-2"></i>Daftar Gaji Karyawan</h5>
                            <span class="text-muted small">Data gaji muncul setelah dilakukan rekap laba rugi untuk bulan terkait.</span>
                        </div>

                        @if ($gajiList->isEmpty())
                            <div class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted mb-1">Belum ada data gaji untuk bulan ini.</p>
                                <p class="text-muted mb-0">Silakan lakukan rekap laba rugi untuk bulan ini agar data gaji muncul di halaman ini.</p>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-striped align-middle mb-0">
                                    <thead>
                                    <tr>
                                        <th style="width: 60px;">No</th>
                                        <th>Karyawan</th>
                                        <th>Jabatan</th>
                                        <th class="text-end">Gaji Pokok</th>
                                        <th class="text-end">Tunjangan</th>
                                        <th class="text-end">Total Bonus</th>
                                        <th class="text-end">Total Potongan</th>
                                        <th class="text-end">Gaji Bersih</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($gajiList as $index => $gaji)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>
                                                <div class="fw-semibold">{{ $gaji->karyawan->nama ?? '-' }}</div>
                                                <div class="small text-muted">ID: {{ $gaji->karyawan->id_karyawan ?? '-' }}</div>
                                            </td>
                                            <td>{{ $gaji->karyawan->jabatan->nama_jabatan ?? '-' }}</td>
                                            <td class="text-end">Rp {{ number_format($gaji->gaji_pokok, 0, ',', '.') }}</td>
                                            <td class="text-end">Rp {{ number_format($gaji->tunjangan, 0, ',', '.') }}</td>
                                            <td class="text-end text-success">Rp {{ number_format($gaji->total_bonus, 0, ',', '.') }}</td>
                                            <td class="text-end text-danger">Rp {{ number_format($gaji->total_potongan, 0, ',', '.') }}</td>
                                            <td class="text-end fw-semibold">Rp {{ number_format($gaji->gaji_bersih, 0, ',', '.') }}</td>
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
