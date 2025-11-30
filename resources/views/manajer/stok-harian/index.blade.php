@extends('layouts.dashboard')

@section('title', 'Stok Harian Bahan Baku')

@php($activePage = 'Stok Bahan')

@section('header_icon', 'fas fa-clipboard-list')
@section('header_title', 'Stok Harian Bahan Baku')
@section('header_subtitle', 'Pencatatan stok fisik harian untuk audit dan kontrol kualitas.')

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
                            <h6 class="card-title mb-0">Total Stok Fisik</h6>
                            <i class="fas fa-warehouse text-success"></i>
                        </div>
                        <h3 class="fw-bold mb-0">{{ number_format($totalStokFisik ?? 0, 2, ',', '.') }}</h3>
                        <small class="text-muted">Akumulasi stok fisik hari ini</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-3 col-md-6 col-12 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.2s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Stok Menipis</h6>
                            <i class="fas fa-exclamation-triangle text-warning"></i>
                        </div>
                        <h3 class="fw-bold mb-0">{{ number_format($stokMenipisCount ?? 0, 0, ',', '.') }}</h3>
                        <small class="text-muted">Bahan dengan stok ≤ 5</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-3 col-md-6 col-12 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.3s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Stok Habis</h6>
                            <i class="fas fa-times-circle text-danger"></i>
                        </div>
                        <h3 class="fw-bold mb-0">{{ number_format($stokHabisCount ?? 0, 0, ',', '.') }}</h3>
                        <small class="text-muted">Bahan dengan stok = 0</small>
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
                            <i class="fas fa-clipboard-list me-2"></i>Daftar Stok Harian
                        </h5>
                        <div class="d-flex gap-2">
                            <a href="{{ route('manajer.stok-rekonsiliasi', ['tanggal' => $tanggal]) }}" class="btn btn-outline-primary">
                                <i class="fas fa-balance-scale me-1"></i> Rekonsiliasi Stok
                            </a>
                            <a href="{{ route('manajer.stok-harian.create', ['tanggal' => $tanggal]) }}" class="btn btn-success">
                                <i class="fas fa-edit me-2"></i>Input Stok Harian
                            </a>
                        </div>
                    </div>

                    <!-- Search & Filter -->
                    <div class="col-12">
                        <form id="stokHarianSearchForm" method="GET" class="row g-2">
                            <input type="hidden" name="period" id="stokHarianPeriodInput" value="{{ $period ?? '' }}">
                            <div class="col-md-5 col-lg-6">
                                <div class="input-group position-relative">
                                    <input type="text" name="search" id="stokHarianSearchInput"
                                           class="form-control border-primary rounded-pill"
                                           style="padding: 10px;"
                                           placeholder="Cari bahan (nama / keterangan)..."
                                           value="{{ $search ?? '' }}">
                                    <button class="position-absolute end-0 top-50 translate-middle-y"
                                            style="margin-right: 45px; width: 35px; height: 35px; z-index: 10; padding: 2px; display: none; background: none; border: none; color: #6c757d; font-size: 16px;"
                                            type="button" id="stokHarianClearSearchButton" title="Hapus pencarian">
                                        ×
                                    </button>
                                    <button class="btn btn-primary rounded-circle position-absolute end-0 top-50 translate-middle-y"
                                            style="margin-right: 5px; width: 35px; height: 35px; z-index: 10; padding: 2px;"
                                            type="submit" id="stokHarianSearchButton">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-3 col-lg-3">
                                <select name="satuan" id="stokHarianSatuanFilter" class="form-select border-primary rounded-pill">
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
                                            type="button" id="stokHarianFilterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-calendar-alt me-2"></i> Filter Tanggal
                                    </button>
                                    <div class="dropdown-menu p-3 shadow border-0 rounded-3" style="width: 320px; z-index: 1000;">
                                        <div class="mb-3">
                                            <div class="btn-group w-100" role="group" aria-label="Filter periode stok harian">
                                                <button type="button" class="btn btn-sm btn-outline-primary stok-harian-filter-period-btn" data-period="today">Hari Ini</button>
                                                <button type="button" class="btn btn-sm btn-outline-primary stok-harian-filter-period-btn" data-period="this_month">Bulan Ini</button>
                                                <button type="button" class="btn btn-sm btn-outline-primary stok-harian-filter-period-btn" data-period="this_year">Tahun Ini</button>
                                            </div>
                                        </div>
                                        <h6 class="dropdown-header text-center pb-2 border-bottom">Pilih Tanggal</h6>
                                        <div class="mt-3 mb-2">
                                            <label for="stokHarianFilterTanggal" class="form-label text-muted small">Tanggal:</label>
                                            <input type="date" name="tanggal" class="form-control form-control-sm border-primary"
                                                   id="stokHarianFilterTanggal" value="{{ $tanggal }}" max="{{ now()->toDateString() }}">
                                        </div>
                                        <div class="d-flex justify-content-between pt-2 border-top">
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
                        <p class="text-muted">Tambahkan bahan baku terlebih dahulu sebelum melakukan input stok harian.</p>
                        <a href="{{ route('manajer.bahan-baku.create') }}" class="btn btn-success">
                            <i class="fas fa-plus-circle me-2"></i>Tambah Bahan Baku
                        </a>
                    </div>
                @else
                    <!-- Tabel Stok Harian -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                            <tr>
                                <th style="width: 60px;">No</th>
                                <th>Nama Bahan</th>
                                <th class="text-end">Stok Sistem</th>
                                <th class="text-end">Stok Fisik</th>
                                <th class="text-center">Status</th>
                                <th>Satuan</th>
                                <th>Catatan</th>
                            </tr>
                            </thead>
                            <tbody id="stokHarianTableBody">
                            @include('manajer.stok-harian.partials.table-rows')
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="card-footer bg-white border-0 py-3" id="stokHarianPaginationContainer">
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
            const stokHarianSearchForm = document.getElementById('stokHarianSearchForm');
            const stokHarianSearchInput = document.getElementById('stokHarianSearchInput');
            const stokHarianClearSearchButton = document.getElementById('stokHarianClearSearchButton');
            const stokHarianSearchButton = document.getElementById('stokHarianSearchButton');
            const stokHarianSatuanFilter = document.getElementById('stokHarianSatuanFilter');
            const stokHarianFilterDropdown = document.getElementById('stokHarianFilterDropdown');
            const stokHarianFilterTanggal = document.getElementById('stokHarianFilterTanggal');
            const stokHarianPeriodInput = document.getElementById('stokHarianPeriodInput');
            const tableBody = document.getElementById('stokHarianTableBody');

            function updateFilterLabel() {
                if (!stokHarianFilterDropdown || !stokHarianFilterTanggal) {
                    return;
                }

                let label = 'Filter Tanggal';
                const tanggalValue = stokHarianFilterTanggal.value || '';

                if (tanggalValue) {
                    const date = new Date(tanggalValue);
                    const options = { day: 'numeric', month: 'long', year: 'numeric' };
                    label = date.toLocaleDateString('id-ID', options);
                }

                stokHarianFilterDropdown.innerHTML = '<i class="fas fa-calendar-alt me-2"></i> ' + label;
            }

            function updatePeriodButtonsUI() {
                if (!stokHarianPeriodInput) {
                    return;
                }

                const current = stokHarianPeriodInput.value || '';

                document.querySelectorAll('.stok-harian-filter-period-btn').forEach(function (btn) {
                    const isActive = btn.dataset.period === current && current !== '';
                    btn.classList.toggle('btn-primary', isActive);
                    btn.classList.toggle('btn-outline-primary', !isActive);
                    btn.classList.toggle('active', isActive);
                });
            }

            function submitFilters(page = 1) {
                if (!stokHarianSearchForm) {
                    return;
                }
                
                const formData = new FormData(stokHarianSearchForm);
                const params = new URLSearchParams(formData);
                
                // Add page parameter
                if (page > 1) {
                    params.set('page', page);
                }
                
                const query = params.toString();
                const url = "{{ route('manajer.stok-harian.ajax') }}" + (query ? '?' + query : '');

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
                        const paginationContainer = document.getElementById('stokHarianPaginationContainer');
                        if (paginationContainer && typeof data.data.pagination === 'string') {
                            paginationContainer.innerHTML = data.data.pagination;
                        }

                        // Update summary cards
                        if (data.meta) {
                            const totalBahanEl = document.querySelector('.summary-cards .col-xl-3:nth-child(1) h3');
                            const totalStokFisikEl = document.querySelector('.summary-cards .col-xl-3:nth-child(2) h3');
                            const stokMenipisEl = document.querySelector('.summary-cards .col-xl-3:nth-child(3) h3');
                            const stokHabisEl = document.querySelector('.summary-cards .col-xl-3:nth-child(4) h3');
                            
                            if (totalBahanEl && Object.prototype.hasOwnProperty.call(data.meta, 'total_bahan')) {
                                totalBahanEl.textContent = new Intl.NumberFormat('id-ID').format(data.meta.total_bahan);
                            }
                            if (totalStokFisikEl && Object.prototype.hasOwnProperty.call(data.meta, 'total_stok_fisik')) {
                                totalStokFisikEl.textContent = new Intl.NumberFormat('id-ID', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2,
                                }).format(data.meta.total_stok_fisik);
                            }
                            if (stokMenipisEl && Object.prototype.hasOwnProperty.call(data.meta, 'stok_menipis_count')) {
                                stokMenipisEl.textContent = new Intl.NumberFormat('id-ID').format(data.meta.stok_menipis_count);
                            }
                            if (stokHabisEl && Object.prototype.hasOwnProperty.call(data.meta, 'stok_habis_count')) {
                                stokHabisEl.textContent = new Intl.NumberFormat('id-ID').format(data.meta.stok_habis_count);
                            }
                        }

                        // Re-bind pagination events
                        bindPaginationEvents();
                    })
                    .catch(() => {
                        if (typeof window.showNotification === 'function') {
                            window.showNotification('error', 'Error', 'Terjadi kesalahan saat memuat data stok harian.');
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
                if (stokHarianSearchInput && stokHarianClearSearchButton) {
                    if (stokHarianSearchInput.value.trim() !== '') {
                        stokHarianClearSearchButton.style.display = 'block';
                    } else {
                        stokHarianClearSearchButton.style.display = 'none';
                    }
                }
            }

            // Search input change
            if (stokHarianSearchInput) {
                stokHarianSearchInput.addEventListener('input', function () {
                    updateClearButtonVisibility();
                    submitFilters();
                });
                
                // Set initial visibility
                updateClearButtonVisibility();
            }

            // Search button click
            if (stokHarianSearchButton) {
                stokHarianSearchButton.addEventListener('click', function (e) {
                    e.preventDefault();
                    submitFilters();
                });
            }

            // Clear search button click
            if (stokHarianClearSearchButton) {
                stokHarianClearSearchButton.addEventListener('click', function () {
                    if (stokHarianSearchInput) {
                        stokHarianSearchInput.value = '';
                        updateClearButtonVisibility();
                        submitFilters();
                    }
                });
            }

            // Satuan filter change
            if (stokHarianSatuanFilter) {
                stokHarianSatuanFilter.addEventListener('change', function () {
                    submitFilters();
                });
            }

            // Update label saat tanggal berubah
            if (stokHarianFilterTanggal) {
                stokHarianFilterTanggal.addEventListener('change', function () {
                    if (stokHarianPeriodInput) {
                        stokHarianPeriodInput.value = '';
                    }
                    updateFilterLabel();
                    updatePeriodButtonsUI();
                    submitFilters();
                });
            }

            // Period buttons (Hari Ini, Bulan Ini, Tahun Ini)
            const periodButtons = document.querySelectorAll('.stok-harian-filter-period-btn');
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

                    if (stokHarianFilterTanggal) {
                        stokHarianFilterTanggal.value = targetDate.toISOString().split('T')[0];
                    }
                    
                    if (stokHarianPeriodInput) {
                        stokHarianPeriodInput.value = period;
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