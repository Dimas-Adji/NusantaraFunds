@extends('layouts.dashboard')

@section('title', 'Laporan Keuangan Manajer')

@php($activePage = 'Laporan Keuangan')
@php($userRole = auth()->user()?->role)
@php($isOwner = $userRole === \App\Models\User::ROLE_OWNER)

@section('content')
    <div class="container-fluid">
        <div class="row mb-2 summary-cards">
            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Pendapatan Hari Ini</h6>
                            <i class="fas fa-money-bill-wave text-success"></i>
                        </div>
                        <h3 class="fw-bold mb-0">
                            Rp {{ number_format($statsHarian['total_pendapatan'], 0, ',', '.') }}
                        </h3>
                        <small class="text-muted">{{ $currentDate }}</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.1s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Pengeluaran Hari Ini</h6>
                            <i class="fas fa-receipt text-danger"></i>
                        </div>
                        <h3 class="fw-bold mb-0">
                            Rp {{ number_format($statsHarian['total_pengeluaran'], 0, ',', '.') }}
                        </h3>
                        <small class="text-muted">Hari ini</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.2s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        @php($isPositiveDaily = $labaRugiHarian >= 0)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Laba/Rugi Hari Ini</h6>
                            <i class="fas fa-calculator {{ $isPositiveDaily ? 'text-success' : 'text-danger' }}"></i>
                        </div>
                        <h3 class="fw-bold mb-0 {{ $isPositiveDaily ? 'text-success' : 'text-danger' }}">
                            Rp {{ number_format(abs($labaRugiHarian), 0, ',', '.') }}
                        </h3>
                        <small class="text-muted">{{ $isPositiveDaily ? 'Laba' : 'Rugi' }}</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.3s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Total Transaksi</h6>
                            <i class="fas fa-exchange-alt text-primary"></i>
                        </div>
                        <h3 class="fw-bold mb-0">
                            {{ $statsHarian['jumlah_pendapatan'] + $statsHarian['jumlah_pengeluaran'] }}
                        </h3>
                        <small class="text-muted">Hari ini</small>
                    </div>
                </div>
            </div>

        </div>

        <div class="row g-3">
            <div class="col-12" id="laporanTableSection">
                <div class="card border-0 shadow-sm animate__animated animate__fadeIn" style="animation-delay: 0.3s;">
                    <div class="card-header bg-white py-3">
                        <div class="row align-items-center g-3">
                            <div class="col-12 d-flex justify-content-between align-items-center mb-2 mb-md-0">
                                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Ringkasan Pendapatan &amp; Pengeluaran Per Hari</h5>
                                @unless($isOwner)
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#rekapLabaRugiModal">
                                        <i class="fas fa-balance-scale me-1"></i> Rekap Laba Rugi
                                    </button>
                                @endunless
                            </div>

                            <div class="col-12">
                                <form id="laporanKeuanganSearchForm" method="GET" action="{{ route('manajer.laporan-keuangan.index') }}" class="row g-2">
                                    <input type="hidden" name="period" id="laporanPeriodInput" value="{{ $period ?? '' }}">
                                    <div class="col-md-5 col-lg-5">
                                        <div class="input-group position-relative">
                                            <input type="text" name="search" id="search" class="form-control border-primary rounded-pill"
                                                   style="padding: 10px;"
                                                   placeholder="Cari laporan keuangan..."
                                                   value="{{ $searchQuery }}">
                                            <button class="btn btn-primary rounded-circle position-absolute end-0 top-50 translate-middle-y"
                                                    style="margin-right: 5px; width: 35px; height: 35px; z-index: 10; padding: 2px;"
                                                    type="submit">
                                                <i class="fas fa-search"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="col-md-7 col-lg-7 d-flex justify-content-end align-items-stretch gap-2">
                                        <div class="dropdown">
                                            <button class="btn btn-outline-primary rounded-pill dropdown-toggle px-4"
                                                    type="button" id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="fas fa-calendar-alt me-2"></i> Filter Tanggal
                                            </button>
                                            <div class="dropdown-menu p-3 shadow border-0 rounded-3" style="width: 320px; z-index: 1000;">
                                                <div class="mb-3">
                                                    <div class="btn-group w-100" role="group" aria-label="Filter periode laporan keuangan">
                                                        <button type="button" class="btn btn-sm btn-outline-primary laporan-filter-period-btn" data-period="today">Hari Ini</button>
                                                        <button type="button" class="btn btn-sm btn-outline-primary laporan-filter-period-btn" data-period="this_month">Bulan Ini</button>
                                                        <button type="button" class="btn btn-sm btn-outline-primary laporan-filter-period-btn" data-period="this_year">Tahun Ini</button>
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
                                                    <button type="button" id="laporanResetButton" class="btn btn-sm btn-outline-secondary">
                                                        <i class="fas fa-redo-alt me-1"></i> Reset
                                                    </button>
                                                    <button type="submit" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-filter me-1"></i> Terapkan
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="btn-group btn-group-sm" role="group" aria-label="Tampilan laporan keuangan">
                                            <button type="button" class="btn btn-outline-secondary laporan-view-toggle" data-view="chart">
                                                <i class="fas fa-chart-bar me-1"></i>Grafik
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary laporan-view-toggle" data-view="table">
                                                <i class="fas fa-table me-1"></i>Tabel
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="card-body" id="laporanTableBody">
                    @include('manajer.laporan-keuangan.partials.table', ['rows' => $paginatedRows])
                </div>
                <div class="card-footer bg-white border-0 py-3" id="laporanPaginationContainer">
                    {{ $paginatedRows->links('pagination::custom') }}
                </div>
                </div>
            </div>
            <div class="col-12" id="laporanChartSection" style="display: none;">
                <div class="card border-0 shadow-sm animate__animated animate__fadeIn" style="animation-delay: 0.4s;">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Grafik Pendapatan &amp; Pengeluaran</h5>
                    </div>
                    <div class="card-body" id="laporanChartBody">
                        @include('manajer.laporan-keuangan.partials.chart')
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="rekapLabaRugiModal" tabindex="-1" aria-labelledby="rekapLabaRugiModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="GET" action="{{ route('manajer.rekap-laba-rugi.manual') }}">
                    <div class="modal-header">
                        <h5 class="modal-title" id="rekapLabaRugiModalLabel"><i class="fas fa-balance-scale me-2"></i>Rekap Laba Rugi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="modal_tanggal_awal" class="form-label small fw-semibold">Tanggal Awal</label>
                            <input type="date" name="tanggal_awal" id="modal_tanggal_awal" class="form-control form-control-sm" value="{{ $startDate }}">
                        </div>
                        <div class="mb-3">
                            <label for="modal_tanggal_akhir" class="form-label small fw-semibold">Tanggal Akhir</label>
                            <input type="date" name="tanggal_akhir" id="modal_tanggal_akhir" class="form-control form-control-sm" value="{{ $endDate }}">
                        </div>
                        <small class="text-muted">Rekap laba rugi akan menampilkan semua pendapatan, pengeluaran, dan gaji karyawan pada rentang tanggal yang dipilih.</small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="fas fa-filter me-1"></i> Rekap
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const searchForm = document.getElementById('laporanKeuanganSearchForm');
            const periodInput = document.getElementById('laporanPeriodInput');
            const filterStartDateInput = document.getElementById('filterStartDate');
            const filterEndDateInput = document.getElementById('filterEndDate');
            const tableBody = document.getElementById('laporanTableBody');
            const chartBody = document.getElementById('laporanChartBody');
            const chartSection = document.getElementById('laporanChartSection');
            const paginationContainer = document.getElementById('laporanPaginationContainer');
            const filterDropdownBtn = document.getElementById('filterDropdown');
            const viewButtons = document.querySelectorAll('.laporan-view-toggle');

            let currentChart = null;
            let currentPeriod = 'daily';

            function updatePeriodButtonsUI() {
                if (!periodInput) {
                    return;
                }

                const current = periodInput.value || '';

                document.querySelectorAll('.laporan-filter-period-btn').forEach(function (btn) {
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
                if (!searchForm || !tableBody || !chartBody) {
                    return;
                }

                // Get current active view
                const activeViewBtn = document.querySelector('.laporan-view-toggle.btn-secondary');
                const currentView = activeViewBtn ? activeViewBtn.dataset.view : 'table';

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
                const url = "{{ route('manajer.laporan-keuangan.index') }}" + (query ? '?' + query : '');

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

                        // Always update table data
                        if (typeof data.data.table === 'string') {
                            tableBody.innerHTML = data.data.table;
                        }

                        // Update pagination
                        if (typeof data.data.pagination === 'string' && paginationContainer) {
                            paginationContainer.innerHTML = data.data.pagination;
                            attachPaginationHandlers();
                        }

                        // Store chart data for future use
                        if (data.data.rawRows) {
                            window.laporanKeuanganData = data.data.rawRows;
                            console.log('Stored chart data:', data.data.rawRows.length, 'rows');
                        }

                        // Only update chart if currently in chart view or chart data is available
                        if (currentView === 'chart' && typeof data.data.chart === 'string') {
                            chartBody.innerHTML = data.data.chart;
                            initializeChart();
                        }

                        // Show/hide chart section based on current view and data availability
                        if (chartSection) {
                            const hasChart = data.data.chart && data.data.chart.trim() !== '';
                            const shouldShowChart = currentView === 'chart' && hasChart;
                            chartSection.style.display = shouldShowChart ? '' : 'none';
                        }

                        // Ensure table is visible when in table view
                        if (currentView === 'table') {
                            tableBody.style.display = '';
                        }

                        // Set active view after updating content
                        setActiveView(currentView);
                    })
                    .catch(() => {
                        if (typeof window.showNotification === 'function') {
                            window.showNotification('error', 'Error', 'Terjadi kesalahan saat memuat data laporan keuangan.');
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

            function setActiveView(view) {
                if (chartSection) {
                    if (view === 'chart') {
                        chartSection.style.display = '';
                        // Initialize chart if switching to chart view
                        if (!currentChart) {
                            initializeChart();
                        }
                    } else {
                        chartSection.style.display = 'none';
                    }
                }
                
                if (tableBody) {
                    tableBody.style.display = view === 'table' ? '' : 'none';
                }

                viewButtons.forEach(function (btn) {
                    const v = btn.dataset.view;
                    const isActive = v === view;
                    btn.classList.toggle('btn-secondary', isActive);
                    btn.classList.toggle('btn-outline-secondary', !isActive);
                });
            }

            function initializeChart() {
                const canvas = document.getElementById('laporanKeuanganChart');
                if (!canvas) {
                    console.log('Canvas not found');
                    return;
                }

                // Destroy existing chart if it exists
                if (currentChart) {
                    currentChart.destroy();
                    currentChart = null;
                }

                // Try to get chart data from the page or use stored data
                let rawRows = [];
                
                // Check if we have stored data from previous AJAX calls
                if (window.laporanKeuanganData) {
                    rawRows = window.laporanKeuanganData;
                } else {
                    // Try to get data from the page (initial load)
                    try {
                        rawRows = @json($rows->values());
                        // Store data for future use
                        window.laporanKeuanganData = rawRows;
                    } catch (e) {
                        console.log('No chart data available');
                        return;
                    }
                }

                if (!rawRows.length || typeof Chart === 'undefined') {
                    console.log('No data available for chart or Chart.js not loaded');
                    return;
                }

                console.log('Initializing chart with data:', rawRows.length, 'rows');

                function aggregateData(period) {
                    const groups = new Map();

                    rawRows.forEach(function (row) {
                        const date = new Date(row.tanggal);
                        if (isNaN(date)) {
                            return;
                        }

                        let key;
                        if (period === 'yearly') {
                            key = String(date.getFullYear());
                        } else if (period === 'monthly') {
                            const year = date.getFullYear();
                            const month = String(date.getMonth() + 1).padStart(2, '0');
                            key = year + '-' + month;
                        } else {
                            key = date.toISOString().slice(0, 10);
                        }

                        if (!groups.has(key)) {
                            groups.set(key, {
                                pendapatan: 0,
                                pengeluaran: 0,
                                labaRugi: 0,
                            });
                        }

                        const g = groups.get(key);
                        g.pendapatan += Number(row.pendapatan.total ?? 0);
                        g.pengeluaran += Number(row.pengeluaran.total ?? 0);
                        g.labaRugi += Number(row.laba_rugi ?? 0);
                    });

                    const sortedKeys = Array.from(groups.keys()).sort(function (a, b) {
                        return a.localeCompare(b);
                    });

                    const labels = sortedKeys.map(function (key) {
                        if (period === 'yearly') {
                            return key;
                        }

                        if (period === 'monthly') {
                            const parts = key.split('-');
                            const year = Number(parts[0]);
                            const month = Number(parts[1]) - 1;
                            const d = new Date(year, month, 1);
                            return d.toLocaleDateString('id-ID', { month: 'short', year: 'numeric' });
                        }

                        const d = new Date(key);
                        return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
                    });

                    const pendapatanData = sortedKeys.map(function (key) {
                        return groups.get(key).pendapatan;
                    });
                    const pengeluaranData = sortedKeys.map(function (key) {
                        return groups.get(key).pengeluaran;
                    });
                    const labaRugiData = sortedKeys.map(function (key) {
                        return groups.get(key).labaRugi;
                    });

                    return {
                        labels: labels,
                        pendapatanData: pendapatanData,
                        pengeluaranData: pengeluaranData,
                        labaRugiData: labaRugiData,
                    };
                }

                const ctx = canvas.getContext('2d');
                let aggregated = aggregateData(currentPeriod);

                currentChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: aggregated.labels,
                        datasets: [
                            {
                                label: 'Pendapatan',
                                data: aggregated.pendapatanData,
                                backgroundColor: '#27ae60',
                                borderRadius: 6,
                            },
                            {
                                label: 'Pengeluaran',
                                data: aggregated.pengeluaranData,
                                backgroundColor: '#e74c3c',
                                borderRadius: 6,
                            },
                            {
                                label: 'Laba / Rugi',
                                data: aggregated.labaRugiData,
                                backgroundColor: '#3498db',
                                borderRadius: 6,
                            },
                        ],
                    },
                    options: {
                        maintainAspectRatio: false,
                        responsive: true,
                        plugins: {
                            legend: {
                                display: true,
                            },
                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        const value = context.parsed.y || 0;
                                        return context.dataset.label + ': Rp ' + value.toLocaleString('id-ID');
                                    },
                                },
                            },
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: function (value) {
                                        return 'Rp ' + value.toLocaleString('id-ID');
                                    },
                                },
                            },
                        },
                    },
                });
            }

            // View toggle functionality
            viewButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const v = this.dataset.view || 'table';
                    setActiveView(v);
                });
            });

            // Default: tampilkan Tabel
            setActiveView('table');

            // Form submission
            if (searchForm) {
                searchForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    submitFilters(false, null);
                });
            }

            // Period buttons
            const periodButtons = document.querySelectorAll('.laporan-filter-period-btn');
            if (periodButtons.length && periodInput) {
                periodButtons.forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        const selected = this.dataset.period || '';

                        if (periodInput.value === selected) {
                            periodInput.value = '';
                        } else {
                            periodInput.value = selected;
                        }

                        if (filterStartDateInput) {
                            filterStartDateInput.value = '';
                        }
                        if (filterEndDateInput) {
                            filterEndDateInput.value = '';
                        }

                        updatePeriodButtonsUI();
                        updateFilterLabel();
                        submitFilters(false, null);
                    });
                });

                updatePeriodButtonsUI();
                updateFilterLabel();
            }

            // Date input changes
            if (filterStartDateInput) {
                filterStartDateInput.addEventListener('change', function () {
                    if (periodInput) {
                        periodInput.value = '';
                        updatePeriodButtonsUI();
                    }
                    updateFilterLabel();
                    submitFilters(false, null);
                });
            }

            if (filterEndDateInput) {
                filterEndDateInput.addEventListener('change', function () {
                    if (periodInput) {
                        periodInput.value = '';
                        updatePeriodButtonsUI();
                    }
                    updateFilterLabel();
                    submitFilters(false, null);
                });
            }

            // Reset button
            const resetButton = document.getElementById('laporanResetButton');
            if (resetButton) {
                resetButton.addEventListener('click', function () {
                    const searchInput = document.getElementById('search');

                    if (searchInput) {
                        searchInput.value = '';
                    }
                    if (filterStartDateInput) {
                        filterStartDateInput.value = '';
                    }
                    if (filterEndDateInput) {
                        filterEndDateInput.value = '';
                    }
                    if (periodInput) {
                        periodInput.value = '';
                    }
                    updatePeriodButtonsUI();
                    updateFilterLabel();
                    submitFilters(false, null);
                });
            }

            // Initialize pagination handlers on page load
            attachPaginationHandlers();

            // Initialize chart on page load
            initializeChart();
        });
    </script>
@endpush
