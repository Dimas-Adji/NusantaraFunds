@extends('layouts.dashboard')

@section('title', 'Rekap Laba Rugi Manajer')

@php($activePage = 'Rekap Laba Rugi')
@php($userRole = auth()->user()?->role)
@php($isOwner = $userRole === \App\Models\User::ROLE_OWNER)

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-0">
                        <i class="fas fa-balance-scale me-2"></i>Rekap Laba Rugi
                    </h4>
                    <small class="text-muted">Daftar hasil rekap laba rugi bulanan yang sudah disimpan.</small>
                </div>
                @unless($isOwner)
                    <a href="{{ route('manajer.rekap-laba-rugi.manual') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-magic me-1"></i> Buat Rekap Baru
                    </a>
                @endunless
            </div>
        </div>

        <div class="row mb-3 summary-cards">
            <div class="col-xl-3 col-lg-3 col-md-6 col-12 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Total Pendapatan Rekap</h6>
                            <i class="fas fa-money-bill-wave text-success"></i>
                        </div>
                        <h3 class="fw-bold mb-0">
                            Rp {{ number_format($sumPendapatan ?? 0, 0, ',', '.') }}
                        </h3>
                        <small class="text-muted">Akumulasi dari semua rekap tersimpan</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-3 col-md-6 col-12 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Total Pengeluaran Rekap</h6>
                            <i class="fas fa-receipt text-danger"></i>
                        </div>
                        <h3 class="fw-bold mb-0 text-danger">
                            Rp {{ number_format($sumPengeluaran ?? 0, 0, ',', '.') }}
                        </h3>
                        <small class="text-muted">Termasuk gaji karyawan</small>
                    </div>
                </div>
            </div>

            @php($isPositiveTotal = ($sumLabaRugi ?? 0) >= 0)
            <div class="col-xl-3 col-lg-3 col-md-6 col-12 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Laba / Rugi Bersih</h6>
                            <i class="fas fa-chart-line {{ $isPositiveTotal ? 'text-success' : 'text-danger' }}"></i>
                        </div>
                        <h3 class="fw-bold mb-0 {{ $isPositiveTotal ? 'text-success' : 'text-danger' }}">
                            Rp {{ number_format(abs($sumLabaRugi ?? 0), 0, ',', '.') }}
                        </h3>
                        <small class="text-muted">{{ $isPositiveTotal ? 'Total laba bersih' : 'Total rugi bersih' }}</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-3 col-md-6 col-12 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Jumlah Periode Rekap</h6>
                            <i class="fas fa-calendar-alt text-primary"></i>
                        </div>
                        <h3 class="fw-bold mb-0">
                            {{ number_format($rekapCount ?? 0, 0, ',', '.') }}
                        </h3>
                        <small class="text-muted">Bulan/periode yang sudah direkap</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <div class="row align-items-center g-3">
                    <div class="col-12">
                        <h5 class="mb-2 mb-md-3">
                            <i class="fas fa-list me-2"></i>Daftar Rekap Laba Rugi
                        </h5>
                    </div>

                    <div class="col-12">
                        <form method="GET" class="row g-2">
                            <div class="col-md-5 col-lg-6">
                                <div class="input-group position-relative">
                                    <input type="text" name="search"
                                           class="form-control border-primary rounded-pill"
                                           style="padding: 10px;"
                                           placeholder="Cari rekap (bulan / tahun / tanggal)..."
                                           value="{{ $search ?? '' }}">
                                    <button class="btn btn-primary rounded-circle position-absolute end-0 top-50 translate-middle-y"
                                            style="margin-right: 5px; width: 35px; height: 35px; z-index: 10; padding: 2px;"
                                            type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-4 col-lg-4">
                                <div class="dropdown w-100">
                                    <button class="btn btn-outline-primary rounded-pill dropdown-toggle px-4 w-100"
                                            type="button" id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-calendar-alt me-2"></i> Filter Tanggal Rekap
                                    </button>
                                    <div class="dropdown-menu p-3 shadow border-0 rounded-3" style="width: 320px; z-index: 1000;">
                                        <h6 class="dropdown-header text-center pb-2 border-bottom">Rentang Tanggal Rekap</h6>
                                        <div class="mt-3 mb-2">
                                            <label for="filterStartDate" class="form-label text-muted small">Dari Tanggal:</label>
                                            <input type="date" name="start_date" class="form-control form-control-sm border-primary"
                                                   id="filterStartDate" value="{{ $startDate }}">
                                        </div>
                                        <div class="mb-3">
                                            <label for="filterEndDate" class="form-label text-muted small">Sampai Tanggal:</label>
                                            <input type="date" name="end_date" class="form-control form-control-sm border-primary"
                                                   id="filterEndDate" value="{{ $endDate }}">
                                        </div>
                                        <div class="d-flex justify-content-between pt-2 border-top">
                                            <a href="{{ route('manajer.rekap-laba-rugi') }}" class="btn btn-sm btn-outline-secondary">
                                                <i class="fas fa-redo-alt me-1"></i> Reset
                                            </a>
                                            <button type="submit" class="btn btn-sm btn-primary">
                                                <i class="fas fa-filter me-1"></i> Terapkan
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card-body">
                @if ($rekapList->isEmpty())
                    <div class="text-center py-4">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted mb-0">Belum ada data rekap laba rugi yang tersimpan.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                            <tr>
                                <th style="width: 60px;">No</th>
                                <th>Periode</th>
                                <th>Rentang Tanggal</th>
                                <th class="text-end">Total Pendapatan</th>
                                <th class="text-end">Total Pengeluaran</th>
                                <th class="text-end">Laba / Rugi</th>
                                <th class="text-end">Tanggal Rekap</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($rekapList as $index => $rekap)
                                <tr>
                                    <td>{{ ($rekapList->firstItem() ?? 0) + $index }}</td>
                                    <td>{{ $rekap->periode_label ?? '-' }}</td>
                                    <td>
                                        @if ($rekap->tanggal_awal && $rekap->tanggal_akhir)
                                            {{ $rekap->tanggal_awal }} s.d. {{ $rekap->tanggal_akhir }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="text-end text-success">Rp {{ number_format($rekap->total_pendapatan ?? 0, 0, ',', '.') }}</td>
                                    <td class="text-end text-danger">Rp {{ number_format($rekap->total_pengeluaran ?? 0, 0, ',', '.') }}</td>
                                    <td class="text-end fw-semibold {{ $rekap->is_laba_positive ? 'text-success' : 'text-danger' }}">
                                        Rp {{ number_format($rekap->laba_rugi ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td class="text-end">
                                        {{ $rekap->tanggal_rekap_label ?? '-' }}
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div class="card-footer bg-white border-0">
                <div class="d-flex justify-content-end">
                    {{ $rekapList->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
