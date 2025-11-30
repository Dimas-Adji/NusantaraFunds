@extends('layouts.dashboard')

@section('title', 'Riwayat Transaksi Kasir')

@php($activePage = 'Transaksi')

@section('content')
    <div class="container-fluid">
        <div class="row mb-2 summary-cards">
            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Total Hari Ini</h6>
                            <i class="fas fa-money-bill-wave text-success"></i>
                        </div>
                        <h3 class="fw-bold mb-0">
                            Rp {{ number_format($statsHarian->total_harian ?? 0, 0, ',', '.') }}
                        </h3>
                        <small class="text-muted">{{ $currentDate }}</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.1s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Total Transaksi</h6>
                            <i class="fas fa-receipt text-primary"></i>
                        </div>
                        <h3 class="fw-bold mb-0">{{ $statsHarian->total_transaksi ?? 0 }}</h3>
                        <small class="text-muted">Hari ini (lunas)</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.2s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Rata-rata</h6>
                            <i class="fas fa-calculator text-warning"></i>
                        </div>
                        <h3 class="fw-bold mb-0">
                            Rp {{ number_format($statsHarian->rata_transaksi ?? 0, 0, ',', '.') }}</h3>
                        <small class="text-muted">Per transaksi (lunas)</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.3s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Transaksi Pending</h6>
                            <i class="fas fa-hourglass-half text-warning"></i>
                        </div>
                        <h3 class="fw-bold mb-0">{{ $pendingCountToday ?? 0 }}</h3>
                        <small class="text-muted">Hari ini (belum lunas)</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm animate__animated animate__fadeIn" style="animation-delay: 0.3s;">
            <div class="card-header bg-white py-3">
                <div class="row align-items-center g-3">
                    <div class="col-12 d-flex justify-content-between align-items-center mb-2 mb-md-0">
                        <div>
                            <h5 class="mb-1">
                                <i class="fas fa-cash-register me-2"></i>Riwayat Transaksi
                            </h5>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('kasir.transaksi.create') }}" class="btn btn-success">
                                <i class="fas fa-plus-circle me-2"></i>Transaksi Baru
                            </a>
                        </div>
                    </div>

                    <div class="col-12">
                        <form method="GET" class="row g-2" id="transaksiSearchForm">
                            <input type="hidden" name="period" id="transaksiPeriodInput" value="{{ $period ?? '' }}">
                            <div class="col-md-7 col-lg-8">
                                <div class="input-group position-relative">
                                    <input type="text" name="search" id="transaksiSearchInput"
                                           class="form-control border-primary rounded-pill"
                                           style="padding: 10px;"
                                           placeholder="Cari ID, pelanggan, kasir, atau total transaksi..."
                                           value="{{ $search }}">
                                    <button class="btn btn-primary rounded-circle position-absolute end-0 top-50 translate-middle-y"
                                            style="margin-right: 5px; width: 35px; height: 35px; z-index: 10; padding: 2px;"
                                            type="submit" id="transaksiSearchButton">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-5 col-lg-4">
                                <div class="dropdown w-100">
                                    <button class="btn btn-outline-primary rounded-pill dropdown-toggle px-4 w-100"
                                            type="button" id="transaksiFilterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-calendar-alt me-2"></i> Filter Tanggal
                                    </button>
                                    <div class="dropdown-menu p-3 shadow border-0 rounded-3" style="width: 320px; z-index: 1000;">
                                        <div class="mb-3">
                                            <div class="btn-group w-100" role="group" aria-label="Filter periode transaksi">
                                                <button type="button" class="btn btn-sm btn-outline-primary transaksi-filter-period-btn" data-period="today">Hari Ini</button>
                                                <button type="button" class="btn btn-sm btn-outline-primary transaksi-filter-period-btn" data-period="this_month">Bulan Ini</button>
                                                <button type="button" class="btn btn-sm btn-outline-primary transaksi-filter-period-btn" data-period="this_year">Tahun Ini</button>
                                            </div>
                                        </div>
                                        <h6 class="dropdown-header text-center pb-2 border-bottom">Rentang Tanggal</h6>
                                        <div class="mt-3 mb-2">
                                            <label for="transaksiFilterStartDate" class="form-label text-muted small">Dari Tanggal:</label>
                                            <input type="date" name="start_date" class="form-control form-control-sm border-primary"
                                                   id="transaksiFilterStartDate" value="{{ $startDate }}">
                                        </div>
                                        <div class="mb-3">
                                            <label for="transaksiFilterEndDate" class="form-label text-muted small">Sampai Tanggal:</label>
                                            <input type="date" name="end_date" class="form-control form-control-sm border-primary"
                                                   id="transaksiFilterEndDate" value="{{ $endDate }}">
                                        </div>
                                        <div class="d-flex justify-content-between pt-2 border-top">
                                            <button type="button" id="transaksiResetButton" class="btn btn-sm btn-outline-secondary">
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
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>ID Transaksi</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Kasir</th>
                                <th>Total Bayar</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="transaksiTableBody">
                            @include('kasir.transaksi.partials.table-rows')
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white border-0 py-3" id="transaksiPaginationContainer">
                {{ $transaksiList->links('pagination::custom') }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchForm = document.getElementById('transaksiSearchForm');
            const periodInput = document.getElementById('transaksiPeriodInput');
            const filterDropdownBtn = document.getElementById('transaksiFilterDropdown');
            const startDateInput = document.getElementById('transaksiFilterStartDate');
            const endDateInput = document.getElementById('transaksiFilterEndDate');
            const resetButton = document.getElementById('transaksiResetButton');
            const transaksiTableBody = document.getElementById('transaksiTableBody');
            const paginationContainer = document.getElementById('transaksiPaginationContainer');

            function updatePeriodButtonsUI() {
                if (!periodInput) {
                    return;
                }

                const current = periodInput.value || '';

                document.querySelectorAll('.transaksi-filter-period-btn').forEach(function (btn) {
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
                const startVal = startDateInput ? (startDateInput.value || '') : '';
                const endVal = endDateInput ? (endDateInput.value || '') : '';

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

            function submitFilters(keepPage = false, pageUrl = null) {
                if (!searchForm || !transaksiTableBody || !paginationContainer) {
                    return;
                }

                const formData = new FormData(searchForm);
                const params = new URLSearchParams(formData);

                if (keepPage && pageUrl) {
                    try {
                        const parsedUrl = new URL(pageUrl, window.location.origin);
                        const page = parsedUrl.searchParams.get('page');
                        if (page) {
                            params.set('page', page);
                        }
                    } catch (e) {
                        // abaikan error parsing URL
                    }
                } else {
                    params.delete('page');
                }

                const query = params.toString();
                const url = "{{ route('kasir.transaksi.index') }}" + (query ? '?' + query : '');

                fetch(url, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                })
                    .then(async (response) => {
                        let data = null;
                        try {
                            data = await response.json();
                        } catch (error) {
                            return null;
                        }
                        return data;
                    })
                    .then((data) => {
                        if (!data || !data.success || !data.data) {
                            return;
                        }

                        if (typeof data.data.rows === 'string') {
                            transaksiTableBody.innerHTML = data.data.rows;
                        }

                        if (typeof data.data.pagination === 'string') {
                            paginationContainer.innerHTML = data.data.pagination;
                        }

                        attachPaginationHandlers();
                    })
                    .catch(() => {
                        if (typeof window.showNotification === 'function') {
                            window.showNotification('error', 'Error', 'Terjadi kesalahan saat memuat data transaksi.');
                        }
                    });
            }

            function attachPaginationHandlers() {
                if (!paginationContainer) {
                    return;
                }

                const links = paginationContainer.querySelectorAll('a');
                if (!links.length) {
                    return;
                }

                links.forEach(function (link) {
                    if (link.dataset.ajaxBound === '1') {
                        return;
                    }

                    link.dataset.ajaxBound = '1';

                    link.addEventListener('click', function (e) {
                        if (!searchForm) {
                            return;
                        }

                        e.preventDefault();
                        submitFilters(true, this.href);
                    });
                });
            }

            document.querySelectorAll('.transaksi-filter-period-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    if (!periodInput) {
                        return;
                    }

                    const period = this.dataset.period || '';
                    if (periodInput.value === period) {
                        periodInput.value = '';
                    } else {
                        periodInput.value = period;
                    }

                    if (startDateInput) {
                        startDateInput.value = '';
                    }
                    if (endDateInput) {
                        endDateInput.value = '';
                    }

                    updatePeriodButtonsUI();
                    updateFilterLabel();
                    submitFilters(false, null);
                });
            });

            if (resetButton) {
                resetButton.addEventListener('click', function () {
                    if (periodInput) {
                        periodInput.value = '';
                    }
                    if (startDateInput) {
                        startDateInput.value = '';
                    }
                    if (endDateInput) {
                        endDateInput.value = '';
                    }

                    updatePeriodButtonsUI();
                    updateFilterLabel();
                    submitFilters(false, null);
                });
            }

            if (searchForm) {
                searchForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    submitFilters(false, null);
                });
            }

            updatePeriodButtonsUI();
            updateFilterLabel();
            attachPaginationHandlers();
        });
    </script>
@endpush

