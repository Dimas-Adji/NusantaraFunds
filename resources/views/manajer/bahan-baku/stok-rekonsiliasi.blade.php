@extends('layouts.dashboard')

@section('title', 'Rekonsiliasi Stok')

@php($activePage = 'Bahan Baku')

@section('header_icon', 'fas fa-balance-scale')
@section('header_title', 'Rekonsiliasi Stok')
@section('header_subtitle', 'Perbandingan stok sistem dengan stok fisik (stock opname).')

@section('content')
    <div class="container-fluid">
        <!-- Summary Cards -->
        <div class="row mb-3 summary-cards">
            <div class="col-xl-3 col-lg-3 col-md-6 col-12 mb-3 animate__animated animate__fadeInRight">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Total Bahan</h6>
                            <i class="fas fa-boxes text-primary"></i>
                        </div>
                        <h3 class="fw-bold mb-0">{{ number_format($totalBahan ?? 0, 0, ',', '.') }}</h3>
                        <small class="text-muted">Jenis bahan baku terdaftar</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-3 col-md-6 col-12 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.1s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Selisih Stok</h6>
                            <i class="fas fa-exclamation-triangle text-warning"></i>
                        </div>
                        <h3 class="fw-bold mb-0">{{ number_format($totalSelisih ?? 0, 2, ',', '.') }}</h3>
                        <small class="text-muted">Total selisih stok</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-3 col-md-6 col-12 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.2s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Stok Lebih</h6>
                            <i class="fas fa-arrow-up text-success"></i>
                        </div>
                        <h3 class="fw-bold mb-0">{{ number_format($stokLebihCount ?? 0, 0, ',', '.') }}</h3>
                        <small class="text-muted">Bahan dengan stok lebih</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-3 col-md-6 col-12 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.3s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Stok Kurang</h6>
                            <i class="fas fa-arrow-down text-danger"></i>
                        </div>
                        <h3 class="fw-bold mb-0">{{ number_format($stokKurangCount ?? 0, 0, ',', '.') }}</h3>
                        <small class="text-muted">Bahan dengan stok kurang</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Card -->
        <div class="card border-0 shadow-sm animate__animated animate__fadeIn" style="animation-delay: 0.3s;">
            <div class="card-header bg-white py-3">
                <div class="row align-items-center g-3">
                    <div class="col-12 d-flex justify-content-between align-items-center mb-2 mb-md-0">
                        <h5 class="mb-0">
                            <i class="fas fa-balance-scale me-2"></i>Rekonsiliasi Stok
                        </h5>
                        <div class="d-flex gap-2">
                            <a href="{{ route('manajer.stok-harian.index', ['tanggal' => $tanggal]) }}" class="btn btn-outline-primary">
                                <i class="fas fa-clipboard-list me-1"></i> Input Stok Harian
                            </a>
                        </div>
                    </div>

                    <!-- Search & Filter -->
                    <div class="col-12">
                        <form id="rekonsiliasiSearchForm" method="GET" class="row g-2">
                            <input type="hidden" name="period" id="rekonsiliasiPeriodInput" value="{{ $period ?? '' }}">
                            <div class="col-md-5 col-lg-6">
                                <div class="input-group position-relative">
                                    <input type="text" name="search" id="rekonsiliasiSearchInput"
                                           class="form-control border-primary rounded-pill"
                                           style="padding: 10px;"
                                           placeholder="Cari bahan (nama / keterangan)..."
                                           value="{{ $search ?? '' }}">
                                    <button class="position-absolute end-0 top-50 translate-middle-y"
                                            style="margin-right: 45px; width: 35px; height: 35px; z-index: 10; padding: 2px; display: none; background: none; border: none; color: #6c757d; font-size: 16px;"
                                            type="button" id="rekonsiliasiClearSearchButton" title="Hapus pencarian">
                                        ×
                                    </button>
                                    <button class="btn btn-primary rounded-circle position-absolute end-0 top-50 translate-middle-y"
                                            style="margin-right: 5px; width: 35px; height: 35px; z-index: 10; padding: 2px;"
                                            type="submit" id="rekonsiliasiSearchButton">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-3 col-lg-3">
                                <select name="satuan" id="rekonsiliasiSatuanFilter" class="form-select border-primary rounded-pill">
                                    <option value="">Semua Satuan</option>
                                    @foreach($satuanOptions ?? [] as $satuan)
                                        <option value="{{ $satuan }}" @selected(($satuanFilter ?? '') === $satuan)>
                                            {{ $satuan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 col-lg-3">
                                <div class="dropdown w-100">
                                    <button class="btn btn-outline-primary rounded-pill dropdown-toggle px-4 w-100"
                                            type="button" id="rekonsiliasiFilterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-calendar-alt me-2"></i> Filter Tanggal
                                    </button>
                                    <div class="dropdown-menu p-3 shadow border-0 rounded-3" style="width: 320px; z-index: 1000;">
                                        <div class="mb-3">
                                            <div class="btn-group w-100" role="group" aria-label="Filter periode rekonsiliasi">
                                                <button type="button" class="btn btn-sm btn-outline-primary rekonsiliasi-filter-period-btn" data-period="today">Hari Ini</button>
                                                <button type="button" class="btn btn-sm btn-outline-primary rekonsiliasi-filter-period-btn" data-period="this_month">Bulan Ini</button>
                                                <button type="button" class="btn btn-sm btn-outline-primary rekonsiliasi-filter-period-btn" data-period="this_year">Tahun Ini</button>
                                            </div>
                                        </div>
                                        <h6 class="dropdown-header text-center pb-2 border-bottom">Pilih Tanggal</h6>
                                        <div class="mt-3 mb-2">
                                            <label for="rekonsiliasiFilterTanggal" class="form-label text-muted small">Tanggal:</label>
                                            <input type="date" name="tanggal" class="form-control form-control-sm border-primary"
                                                   id="rekonsiliasiFilterTanggal" value="{{ $tanggal }}" max="{{ now()->toDateString() }}">
                                        </div>
                                        <div class="d-flex justify-content-between pt-2 border-top">
                                            <button type="button" id="rekonsiliasiResetButton" class="btn btn-sm btn-outline-secondary">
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
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if($bahanList->isEmpty())
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada data bahan baku</h5>
                        <p class="text-muted">Tambahkan bahan baku terlebih dahulu sebelum melakukan rekonsiliasi stok.</p>
                        <a href="{{ route('manajer.bahan-baku.create') }}" class="btn btn-success">
                            <i class="fas fa-plus-circle me-2"></i>Tambah Bahan Baku
                        </a>
                    </div>
                @else
                    <!-- Tabel Rekonsiliasi Stok -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                            <tr>
                                <th style="width: 60px;">No</th>
                                <th>Nama Bahan</th>
                                <th class="text-end">Stok Sistem</th>
                                <th class="text-end">Stok Fisik</th>
                                <th class="text-end">Selisih</th>
                                <th class="text-center">Status</th>
                                <th>Satuan</th>
                                <th>Catatan</th>
                            </tr>
                            </thead>
                            <tbody id="rekonsiliasiTableBody">
                            @include('manajer.bahan-baku.partials.rekonsiliasi-table-rows')
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="card-footer bg-white border-0 py-3" id="rekonsiliasiPaginationContainer">
                        {{ $bahanList->links('pagination::custom') }}
                    </div>
                @endif
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>Terjadi kesalahan pada input.
                <ul class="mb-0 mt-1 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const rekonsiliasiSearchForm = document.getElementById('rekonsiliasiSearchForm');
            const rekonsiliasiSearchInput = document.getElementById('rekonsiliasiSearchInput');
            const rekonsiliasiClearSearchButton = document.getElementById('rekonsiliasiClearSearchButton');
            const rekonsiliasiSearchButton = document.getElementById('rekonsiliasiSearchButton');
            const rekonsiliasiSatuanFilter = document.getElementById('rekonsiliasiSatuanFilter');
            const rekonsiliasiFilterDropdown = document.getElementById('rekonsiliasiFilterDropdown');
            const rekonsiliasiFilterTanggal = document.getElementById('rekonsiliasiFilterTanggal');
            const rekonsiliasiPeriodInput = document.getElementById('rekonsiliasiPeriodInput');
            const rekonsiliasiResetButton = document.getElementById('rekonsiliasiResetButton');
            const tableBody = document.getElementById('rekonsiliasiTableBody');

            function updateFilterLabel() {
                if (!rekonsiliasiFilterDropdown || !rekonsiliasiFilterTanggal) {
                    return;
                }

                let label = 'Filter Tanggal';
                const tanggalValue = rekonsiliasiFilterTanggal.value || '';

                if (tanggalValue) {
                    const date = new Date(tanggalValue);
                    const options = { day: 'numeric', month: 'long', year: 'numeric' };
                    label = date.toLocaleDateString('id-ID', options);
                }

                rekonsiliasiFilterDropdown.innerHTML = '<i class="fas fa-calendar-alt me-2"></i> ' + label;
            }

            function updatePeriodButtonsUI() {
                if (!rekonsiliasiPeriodInput) {
                    return;
                }

                const current = rekonsiliasiPeriodInput.value || '';

                document.querySelectorAll('.rekonsiliasi-filter-period-btn').forEach(function (btn) {
                    const isActive = btn.dataset.period === current && current !== '';
                    btn.classList.toggle('btn-primary', isActive);
                    btn.classList.toggle('btn-outline-primary', !isActive);
                    btn.classList.toggle('active', isActive);
                });
            }

            function submitFilters(page = 1) {
                if (!rekonsiliasiSearchForm) {
                    return;
                }
                
                const formData = new FormData(rekonsiliasiSearchForm);
                const params = new URLSearchParams(formData);
                
                // Add page parameter
                if (page > 1) {
                    params.set('page', page);
                }
                
                const query = params.toString();
                const url = "{{ route('manajer.stok-rekonsiliasi.ajax') }}" + (query ? '?' + query : '');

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

                        if (typeof data.data.html === 'string' && tableBody) {
                            tableBody.innerHTML = data.data.html;
                        }

                        // Update pagination
                        const paginationContainer = document.getElementById('rekonsiliasiPaginationContainer');
                        if (paginationContainer && typeof data.data.pagination === 'string') {
                            paginationContainer.innerHTML = data.data.pagination;
                        }

                        // Update summary cards
                        if (data.meta) {
                            const totalBahanEl = document.querySelector('.summary-cards .col-xl-3:nth-child(1) h3');
                            const totalSelisihEl = document.querySelector('.summary-cards .col-xl-3:nth-child(2) h3');
                            const stokLebihEl = document.querySelector('.summary-cards .col-xl-3:nth-child(3) h3');
                            const stokKurangEl = document.querySelector('.summary-cards .col-xl-3:nth-child(4) h3');
                            
                            if (totalBahanEl && Object.prototype.hasOwnProperty.call(data.meta, 'total_bahan')) {
                                totalBahanEl.textContent = new Intl.NumberFormat('id-ID').format(data.meta.total_bahan);
                            }
                            if (totalSelisihEl && Object.prototype.hasOwnProperty.call(data.meta, 'total_selisih')) {
                                totalSelisihEl.textContent = new Intl.NumberFormat('id-ID', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2,
                                }).format(data.meta.total_selisih);
                            }
                            if (stokLebihEl && Object.prototype.hasOwnProperty.call(data.meta, 'stok_lebih_count')) {
                                stokLebihEl.textContent = new Intl.NumberFormat('id-ID').format(data.meta.stok_lebih_count);
                            }
                            if (stokKurangEl && Object.prototype.hasOwnProperty.call(data.meta, 'stok_kurang_count')) {
                                stokKurangEl.textContent = new Intl.NumberFormat('id-ID').format(data.meta.stok_kurang_count);
                            }
                        }

                        // Re-bind pagination events
                        bindPaginationEvents();
                    })
                    .catch(() => {
                        if (typeof window.showNotification === 'function') {
                            window.showNotification('error', 'Error', 'Terjadi kesalahan saat memuat data rekonsiliasi stok.');
                        }
                    });
            }

            function bindPaginationEvents() {
                // Bind click events to pagination links
                document.querySelectorAll('.pagination-link').forEach(function(link) {
                    if (!link.dataset.ajaxBound) {
                        link.dataset.ajaxBound = '1';
                        link.addEventListener('click', function(e) {
                            e.preventDefault();
                            const pageUrl = this.href;
                            const url = new URL(pageUrl, window.location.origin);
                            const page = url.searchParams.get('page');
                            submitFilters(page ? parseInt(page) : 1);
                        });
                    }
                });
            }

            function updateClearButtonVisibility() {
                if (rekonsiliasiSearchInput && rekonsiliasiClearSearchButton) {
                    if (rekonsiliasiSearchInput.value.trim() !== '') {
                        rekonsiliasiClearSearchButton.style.display = 'block';
                    } else {
                        rekonsiliasiClearSearchButton.style.display = 'none';
                    }
                }
            }

            // Search input change
            if (rekonsiliasiSearchInput) {
                rekonsiliasiSearchInput.addEventListener('input', function () {
                    updateClearButtonVisibility();
                    submitFilters();
                });
                
                // Set initial visibility
                updateClearButtonVisibility();
            }

            // Search button click
            if (rekonsiliasiSearchButton) {
                rekonsiliasiSearchButton.addEventListener('click', function (e) {
                    e.preventDefault();
                    submitFilters();
                });
            }

            // Clear search button click
            if (rekonsiliasiClearSearchButton) {
                rekonsiliasiClearSearchButton.addEventListener('click', function () {
                    if (rekonsiliasiSearchInput) {
                        rekonsiliasiSearchInput.value = '';
                        updateClearButtonVisibility();
                        submitFilters();
                    }
                });
            }

            // Satuan filter change
            if (rekonsiliasiSatuanFilter) {
                rekonsiliasiSatuanFilter.addEventListener('change', function () {
                    submitFilters();
                });
            }

            // Update label saat tanggal berubah
            if (rekonsiliasiFilterTanggal) {
                rekonsiliasiFilterTanggal.addEventListener('change', function () {
                    if (rekonsiliasiPeriodInput) {
                        rekonsiliasiPeriodInput.value = '';
                    }
                    updateFilterLabel();
                    updatePeriodButtonsUI();
                    submitFilters();
                });
            }

            // Reset button
            if (rekonsiliasiResetButton) {
                rekonsiliasiResetButton.addEventListener('click', function () {
                    if (rekonsiliasiSearchInput) {
                        rekonsiliasiSearchInput.value = '';
                    }
                    if (rekonsiliasiSatuanFilter) {
                        rekonsiliasiSatuanFilter.value = '';
                    }
                    if (rekonsiliasiFilterTanggal) {
                        rekonsiliasiFilterTanggal.value = '';
                    }
                    if (rekonsiliasiPeriodInput) {
                        rekonsiliasiPeriodInput.value = '';
                    }
                    updateFilterLabel();
                    updatePeriodButtonsUI();
                    submitFilters();
                });
            }

            // Period buttons (Hari Ini, Bulan Ini, Tahun Ini)
            const periodButtons = document.querySelectorAll('.rekonsiliasi-filter-period-btn');
            periodButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const period = this.dataset.period;
                    const today = new Date();
                    let targetDate = new Date();

                    switch (period) {
                        case 'today':
                            targetDate = today;
                            break;
                        case 'this_month':
                            targetDate = new Date(today.getFullYear(), today.getMonth(), 1);
                            break;
                        case 'this_year':
                            targetDate = new Date(today.getFullYear(), 0, 1);
                            break;
                    }

                    if (rekonsiliasiFilterTanggal) {
                        rekonsiliasiFilterTanggal.value = targetDate.toISOString().split('T')[0];
                    }
                    
                    if (rekonsiliasiPeriodInput) {
                        rekonsiliasiPeriodInput.value = period;
                    }

                    updateFilterLabel();
                    updatePeriodButtonsUI();
                    submitFilters();
                });
            });

            // Initialize
            updateFilterLabel();
            updatePeriodButtonsUI();
            bindPaginationEvents();
        });
    </script>
@endpush
