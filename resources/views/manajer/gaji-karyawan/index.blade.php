@extends('layouts.dashboard')

@section('title', 'Gaji Karyawan')

@php($activePage = 'Karyawan')
@php($userRole = auth()->user()?->role)
@php($isOwner = $userRole === \App\Models\User::ROLE_OWNER)

@section('content')
    <div class="container-fluid">
        <div class="row mb-2 summary-cards">
            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Total Gaji Bulan Ini</h6>
                            <i class="fas fa-money-bill-wave text-primary"></i>
                        </div>
                        <h3 class="fw-bold mb-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <span>Rp</span>
                                <span class="text-end">{{ number_format($totalGaji, 0, ',', '.') }}</span>
                            </div>
                        </h3>
                        <small class="text-muted">Periode: {{ $period === 'today' ? now()->format('d M Y') : ($period === 'this_month' ? now()->format('F Y') : ($period === 'this_year' ? now()->format('Y') : now()->format('F Y'))) }}</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.1s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Karyawan Digaji</h6>
                            <i class="fas fa-users text-success"></i>
                        </div>
                        <h3 class="fw-bold mb-0">{{ $totalKaryawan ?? 0 }}</h3>
                        <small class="text-muted">Total karyawan</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.2s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Rata-rata Gaji</h6>
                            <i class="fas fa-calculator text-warning"></i>
                        </div>
                        <h3 class="fw-bold mb-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <span>Rp</span>
                                <span class="text-end">{{ number_format($totalKaryawan > 0 ? $totalGaji / $totalKaryawan : 0, 0, ',', '.') }}</span>
                            </div>
                        </h3>
                        <small class="text-muted">Per karyawan</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.3s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Total Bonus</h6>
                            <i class="fas fa-coins text-info"></i>
                        </div>
                        <h3 class="fw-bold mb-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <span>Rp</span>
                                <span class="text-end">{{ number_format($totalBonus ?? 0, 0, ',', '.') }}</span>
                            </div>
                        </h3>
                        <small class="text-muted">Akumulasi bonus</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm animate__animated animate__fadeIn" style="animation-delay: 0.3s;">
            <div class="card-header bg-white py-3">
                <div class="row align-items-center g-3">
                    <div class="col-12 d-flex justify-content-between align-items-center mb-2 mb-md-0">
                        <h5 class="mb-0"><i class="fas fa-list me-2"></i>Daftar Gaji Karyawan</h5>
                        <span class="text-muted small">Data gaji muncul setelah dilakukan rekap laba rugi untuk bulan terkait.</span>
                    </div>

                    <div class="col-12">
                        <form method="GET" action="{{ route('manajer.gaji-karyawan') }}" class="row g-2">
                            <input type="hidden" name="period" id="gajiPeriodInput" value="{{ $period ?? '' }}">
                            <div class="col-md-5 col-lg-6">
                                <div class="input-group position-relative">
                                    <input type="text" name="search"
                                           class="form-control border-primary rounded-pill"
                                           style="padding: 10px;"
                                           placeholder="Cari karyawan (nama / jabatan)..."
                                           value="{{ $search ?? '' }}">
                                    <button class="btn btn-primary rounded-circle position-absolute end-0 top-50 translate-middle-y"
                                            style="margin-right: 5px; width: 35px; height: 35px; z-index: 10; padding: 2px;"
                                            type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-3 col-lg-3">
                                <div class="dropdown w-100">
                                    <button class="btn btn-outline-primary rounded-pill dropdown-toggle px-4 w-100"
                                            type="button" id="gajiFilterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-calendar-alt me-2"></i> Filter Tanggal
                                    </button>
                                    <div class="dropdown-menu p-3 shadow border-0 rounded-3" style="width: 320px; z-index: 1000;">
                                        <div class="mb-3">
                                            <div class="btn-group w-100" role="group" aria-label="Filter periode gaji">
                                                <button type="button" class="btn btn-sm btn-outline-primary gaji-filter-period-btn" data-period="today">Hari Ini</button>
                                                <button type="button" class="btn btn-sm btn-outline-primary gaji-filter-period-btn" data-period="this_month">Bulan Ini</button>
                                                <button type="button" class="btn btn-sm btn-outline-primary gaji-filter-period-btn" data-period="this_year">Tahun Ini</button>
                                            </div>
                                        </div>
                                        <h6 class="dropdown-header text-center pb-2 border-bottom">Rentang Tanggal</h6>
                                        <div class="mt-3 mb-2">
                                            <label for="gajiFilterStartDate" class="form-label text-muted small">Dari Tanggal:</label>
                                            <input type="date" name="start_date" class="form-control form-control-sm border-primary"
                                                   id="gajiFilterStartDate" value="{{ $startDate ?? '' }}">
                                        </div>
                                        <div class="mb-3">
                                            <label for="gajiFilterEndDate" class="form-label text-muted small">Sampai Tanggal:</label>
                                            <input type="date" name="end_date" class="form-control form-control-sm border-primary"
                                                   id="gajiFilterEndDate" value="{{ $endDate ?? '' }}">
                                        </div>
                                        <div class="d-flex justify-content-between pt-2 border-top">
                                            <button type="button" id="gajiResetButton" class="btn btn-sm btn-outline-secondary">
                                                <i class="fas fa-redo-alt me-1"></i> Reset
                                            </button>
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
                @if ($gajiList->isEmpty())
                    <div class="text-center py-4">
                        <i class="fas fa-money-bill-wave fa-3x text-muted mb-3"></i>
                        <p class="text-muted mb-1">Belum ada data gaji untuk bulan ini.</p>
                        <p class="text-muted mb-0">Silakan lakukan rekap laba rugi untuk bulan ini agar data gaji muncul di halaman ini.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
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
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.querySelector('form[method="GET"]');
            const periodInput = document.getElementById('gajiPeriodInput');
            const startInput = document.getElementById('gajiFilterStartDate');
            const endInput = document.getElementById('gajiFilterEndDate');
            const resetButton = document.getElementById('gajiResetButton');
            const filterPeriodButtons = document.querySelectorAll('.gaji-filter-period-btn');
            const filterDropdownBtn = document.getElementById('gajiFilterDropdown');

            function updatePeriodButtonsUI() {
                if (!periodInput) {
                    return;
                }

                var current = periodInput.value || '';

                document.querySelectorAll('.gaji-filter-period-btn').forEach(function (btn) {
                    var isActive = btn.dataset.period === current && current !== '';
                    btn.classList.toggle('btn-primary', isActive);
                    btn.classList.toggle('btn-outline-primary', !isActive);
                    btn.classList.toggle('active', isActive);
                });
            }

            function updateFilterLabel() {
                if (!filterDropdownBtn) {
                    return;
                }

                var label = 'Filter Tanggal';
                var periodValue = periodInput ? (periodInput.value || '') : '';
                var startVal = startInput ? (startInput.value || '') : '';
                var endVal = endInput ? (endInput.value || '') : '';

                if (periodValue) {
                    if (periodValue === 'today') {
                        label = 'Hari Ini';
                    } else if (periodValue === 'this_month') {
                        label = 'Bulan Ini';
                    } else if (periodValue === 'this_year') {
                        label = 'Tahun Ini';
                    }
                } else if (startVal || endVal) {
                    if (startVal && endVal) {
                        label = startVal + ' s.d. ' + endVal;
                    } else if (startVal) {
                        label = '\u2265 ' + startVal;
                    } else if (endVal) {
                        label = '\u2264 ' + endVal;
                    }
                }

                filterDropdownBtn.innerHTML = '<i class="fas fa-calendar-alt me-2"></i> ' + label;
            }

            var buttons = document.querySelectorAll('.gaji-filter-period-btn');
            buttons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var p = this.getAttribute('data-period') || '';
                    if (periodInput) {
                        periodInput.value = p;
                    }
                    if (startInput) {
                        startInput.value = '';
                    }
                    if (endInput) {
                        endInput.value = '';
                    }

                    if (form) {
                        form.submit();
                    }
                });
            });

            if (resetButton && form) {
                resetButton.addEventListener('click', function () {
                    var searchInput = form.querySelector('input[name="search"]');

                    if (searchInput) {
                        searchInput.value = '';
                    }
                    if (periodInput) {
                        periodInput.value = '';
                    }
                    if (startInput) {
                        startInput.value = '';
                    }
                    if (endInput) {
                        endInput.value = '';
                    }

                    window.location.href = "{{ route('manajer.gaji-karyawan') }}";
                });
            }

            updatePeriodButtonsUI();
            updateFilterLabel();
        });
    </script>
@endpush
