@extends('layouts.dashboard')

@section('title', 'Menu Terlaris')

@php($activePage = 'Menu')

@section('content')
    <div class="container-fluid">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white py-3">
                <div class="row align-items-center g-3">
                    <div class="col-12 d-flex justify-content-between align-items-center mb-2 mb-md-0">
                        <h5 class="mb-0"><i class="fas fa-fire me-2"></i>Menu Terlaris</h5>
                        <small class="text-muted">Periode: {{ $periodLabel }}</small>
                    </div>

                    <div class="col-12">
                        <form id="topMenuFilterForm" method="GET" class="row g-2">
                            <input type="hidden" name="period" id="periodInput" value="{{ $period ?? '' }}">

                            <div class="col-md-4 col-lg-4">
                                <div class="dropdown w-100">
                                    <button class="btn btn-outline-primary rounded-pill dropdown-toggle px-4 w-100"
                                            type="button" id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-calendar-alt me-2"></i> Filter Tanggal
                                    </button>
                                    <div class="dropdown-menu p-3 shadow border-0 rounded-3" style="width: 320px; z-index: 1000;">
                                        <div class="mb-3">
                                            <div class="btn-group w-100" role="group" aria-label="Filter periode">
                                                <button type="button" class="btn btn-sm btn-outline-primary filter-period-btn" data-period="today">Hari Ini</button>
                                                <button type="button" class="btn btn-sm btn-outline-primary filter-period-btn" data-period="this_month">Bulan Ini</button>
                                                <button type="button" class="btn btn-sm btn-outline-primary filter-period-btn" data-period="this_year">Tahun Ini</button>
                                            </div>
                                            <div class="btn-group w-100 mt-2" role="group" aria-label="Filter periode tambahan">
                                                <button type="button" class="btn btn-sm btn-outline-primary filter-period-btn" data-period="7_days">7 Hari Terakhir</button>
                                            </div>
                                        </div>
                                        <h6 class="dropdown-header text-center pb-2 border-bottom">Rentang Tanggal</h6>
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
                                            <button type="button" id="resetButton" class="btn btn-sm btn-outline-secondary">
                                                <i class="fas fa-redo-alt me-1"></i> Reset
                                            </button>
                                            <button type="submit" class="btn btn-sm btn-primary">
                                                <i class="fas fa-filter me-1"></i> Terapkan
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4 col-lg-4">
                                <input type="text" name="search" value="{{ $search }}" class="form-control border-primary rounded-pill"
                                       placeholder="Cari menu...">
                            </div>

                            <div class="col-md-4 col-lg-4 d-flex align-items-center justify-content-md-end">
                                <small class="text-muted">Gunakan filter tanggal untuk melihat performa penjualan.</small>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card-body border-top">
                <div class="row text-center mb-3">
                    <div class="col-md-6 mb-2 mb-md-0">
                        <h6 class="text-muted mb-1">Total Porsi Terjual</h6>
                        <h4 class="fw-bold mb-0">{{ number_format($summary->total_porsi ?? 0, 0, ',', '.') }}</h4>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-muted mb-1">Total Pendapatan</h6>
                        <h4 class="fw-bold mb-0">Rp {{ number_format($summary->total_penjualan ?? 0, 0, ',', '.') }}</h4>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th>Menu</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Total Porsi</th>
                            <th>Total Pendapatan</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($topMenus as $row)
                            @php($menu = $row->menu)
                            <tr>
                                <td>{{ $loop->iteration + ($topMenus->currentPage() - 1) * $topMenus->perPage() }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if ($menu && $menu->foto_menu_url)
                                            <img src="{{ $menu->foto_menu_url }}" alt="Menu" class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;">
                                        @else
                                            <div class="rounded-circle bg-light d-flex align-items-center justify-content-center me-2" style="width: 40px; height: 40px;">
                                                <i class="fas fa-utensils text-muted"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-semibold">{{ $menu->nama_menu ?? 'Menu tidak ditemukan' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $menu->kategori->nama_kategori ?? '-' }}</td>
                                <td>Rp {{ number_format((float) $menu->harga, 0, ',', '.') }}</td>
                                <td>{{ number_format((float) $row->total_porsi, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format((float) $row->total_penjualan, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <i class="fas fa-utensils fa-3x text-muted mb-3"></i>
                                    <p class="text-muted mb-0">Belum ada data penjualan menu pada periode ini.</p>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end mt-2">
                    {{ $topMenus->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const filterForm = document.getElementById('topMenuFilterForm');
        const periodInput = document.getElementById('periodInput');
        const filterStartDateInput = document.getElementById('filterStartDate');
        const filterEndDateInput = document.getElementById('filterEndDate');
        const filterDropdownBtn = document.getElementById('filterDropdown');
        const resetButton = document.getElementById('resetButton');

        function updatePeriodButtonsUI() {
            if (!periodInput) {
                return;
            }

            const current = periodInput.value || '';

            document.querySelectorAll('.filter-period-btn').forEach(function (btn) {
                const isActive = btn.dataset.period === current && current !== '';
                btn.classList.toggle('btn-primary', isActive);
                btn.classList.toggle('btn-outline-primary', !isActive);
                btn.classList.toggle('active', isActive);
            });
        }

        function updateFilterLabel() {
            if (!filterDropdownBtn) {
                return;
            }

            let label = 'Filter Tanggal';
            const periodValue = periodInput ? (periodInput.value || '') : '';
            const startVal = filterStartDateInput ? (filterStartDateInput.value || '') : '';
            const endVal = filterEndDateInput ? (filterEndDateInput.value || '') : '';

            if (periodValue) {
                if (periodValue === 'today') {
                    label = 'Hari Ini';
                } else if (periodValue === 'this_month') {
                    label = 'Bulan Ini';
                } else if (periodValue === 'this_year') {
                    label = 'Tahun Ini';
                } else if (periodValue === '7_days') {
                    label = '7 Hari Terakhir';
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

        document.querySelectorAll('.filter-period-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (!periodInput || !filterForm) {
                    return;
                }

                const period = this.dataset.period || '';
                periodInput.value = period;

                if (filterStartDateInput) {
                    filterStartDateInput.value = '';
                }
                if (filterEndDateInput) {
                    filterEndDateInput.value = '';
                }

                updatePeriodButtonsUI();
                updateFilterLabel();

                filterForm.submit();
            });
        });

        if (filterStartDateInput) {
            filterStartDateInput.addEventListener('change', function () {
                if (periodInput) {
                    periodInput.value = '';
                }
                updatePeriodButtonsUI();
                updateFilterLabel();
            });
        }

        if (filterEndDateInput) {
            filterEndDateInput.addEventListener('change', function () {
                if (periodInput) {
                    periodInput.value = '';
                }
                updatePeriodButtonsUI();
                updateFilterLabel();
            });
        }

        if (resetButton) {
            resetButton.addEventListener('click', function () {
                if (!filterForm) {
                    return;
                }

                if (periodInput) {
                    periodInput.value = '';
                }
                if (filterStartDateInput) {
                    filterStartDateInput.value = '';
                }
                if (filterEndDateInput) {
                    filterEndDateInput.value = '';
                }

                updatePeriodButtonsUI();
                updateFilterLabel();

                filterForm.submit();
            });
        }

        updatePeriodButtonsUI();
        updateFilterLabel();
    });
</script>
@endpush
