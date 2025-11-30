@extends('layouts.dashboard')

@section('title', 'Pendapatan Manajer')

@php($activePage = 'Pendapatan')
@php($userRole = auth()->user()?->role)
@php($isOwner = $userRole === \App\Models\User::ROLE_OWNER)
@php($pendapatanIndexRoute = $isOwner ? route('owner.pendapatan') : route('manajer.pendapatan'))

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
                            <div class="d-flex justify-content-between align-items-center">
                                <span>Rp</span>
                                <span class="text-end" id="totalPendapatanHarianValue">{{ number_format($statsHarian->total_harian, 0, ',', '.') }}</span>
                            </div>
                        </h3>
                        <small class="text-muted" id="pendapatanCurrentDateText">{{ $currentDate }}</small>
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
                        <h3 class="fw-bold mb-0" id="totalPendapatanTransaksiValue">{{ $statsHarian->total_transaksi }}</h3>
                        <small class="text-muted">Hari ini</small>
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
                            <div class="d-flex justify-content-between align-items-center">
                                <span>Rp</span>
                                <span class="text-end" id="rataPendapatanTransaksiValue">{{ number_format($statsHarian->rata_transaksi, 0, ',', '.') }}</span>
                            </div>
                        </h3>
                        <small class="text-muted">Per transaksi</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.3s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Kategori</h6>
                            <i class="fas fa-tags text-info"></i>
                        </div>
                        <h3 class="fw-bold mb-0" id="kategoriPendapatanCountValue">{{ $incomeCategoriesCount }}</h3>
                        @unless($isOwner)
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">Jenis kategori</small>
                                <a href="{{ route('manajer.pendapatan.kategori') }}" class="btn btn-sm btn-outline-primary" title="Kelola Kategori Pendapatan">
                                    <i class="fas fa-cog"></i>
                                </a>
                            </div>
                        @endunless
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm animate__animated animate__fadeIn" style="animation-delay: 0.3s;">
            <div class="card-header bg-white py-3">
                <div class="row align-items-center g-3">
                    <div class="col-12 d-flex justify-content-between align-items-center mb-2 mb-md-0">
                        <h5 class="mb-0"><i class="fas fa-history me-2"></i>Riwayat Pendapatan</h5>
                        @unless($isOwner)
                            <a href="{{ route('manajer.pendapatan.create') }}" class="btn btn-success">
                                <i class="fas fa-plus-circle me-2"></i>Input Pendapatan
                            </a>
                        @endunless
                    </div>

                    <div class="col-12">
                        <form id="pendapatanSearchForm" method="GET" class="row g-2">
                            <input type="hidden" name="period" id="pendapatanPeriodInput" value="{{ $period ?? '' }}">
                            <div class="col-md-5 col-lg-6">
                                <div class="input-group position-relative">
                                    <input type="text" name="search" id="pendapatanSearchInput"
                                           class="form-control border-primary rounded-pill"
                                           style="padding: 10px;"
                                           placeholder="Cari pendapatan..."
                                           value="{{ $searchQuery }}">
                                    <button class="position-absolute end-0 top-50 translate-middle-y"
                                            style="margin-right: 45px; width: 35px; height: 35px; z-index: 10; padding: 2px; display: none; background: none; border: none; color: #6c757d; font-size: 16px;"
                                            type="button" id="pendapatanClearSearchButton" title="Hapus pencarian">
                                        ×
                                    </button>
                                    <button class="btn btn-primary rounded-circle position-absolute end-0 top-50 translate-middle-y"
                                            style="margin-right: 5px; width: 35px; height: 35px; z-index: 10; padding: 2px;"
                                            type="submit" id="pendapatanSearchButton">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-3 col-lg-3">
                                <select name="category" id="pendapatanCategoryFilter" class="form-select border-primary rounded-pill">
                                    <option value="">Semua Kategori</option>
                                    @foreach ($incomeCategories as $category)
                                        <option value="{{ $category->id_kategori }}" @selected(($categoryFilter ?? '') === $category->id_kategori)>
                                            {{ $category->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 col-lg-3">
                                <div class="dropdown w-100">
                                    <button class="btn btn-outline-primary rounded-pill dropdown-toggle px-4 w-100"
                                            type="button" id="pendapatanFilterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-calendar-alt me-2"></i> Filter Tanggal
                                    </button>
                                    <div class="dropdown-menu p-3 shadow border-0 rounded-3" style="width: 320px; z-index: 1000;">
                                        <div class="mb-3">
                                            <div class="btn-group w-100" role="group" aria-label="Filter periode pendapatan">
                                                <button type="button" class="btn btn-sm btn-outline-primary pendapatan-filter-period-btn" data-period="today">Hari Ini</button>
                                                <button type="button" class="btn btn-sm btn-outline-primary pendapatan-filter-period-btn" data-period="this_month">Bulan Ini</button>
                                                <button type="button" class="btn btn-sm btn-outline-primary pendapatan-filter-period-btn" data-period="this_year">Tahun Ini</button>
                                            </div>
                                        </div>
                                        <h6 class="dropdown-header text-center pb-2 border-bottom">Rentang Tanggal</h6>
                                        <div class="mt-3 mb-2">
                                            <label for="pendapatanFilterStartDate" class="form-label text-muted small">Dari Tanggal:</label>
                                            <input type="date" name="start_date" class="form-control form-control-sm border-primary"
                                                   id="pendapatanFilterStartDate" value="{{ $startDate }}">
                                        </div>
                                        <div class="mb-3">
                                            <label for="pendapatanFilterEndDate" class="form-label text-muted small">Sampai Tanggal:</label>
                                            <input type="date" name="end_date" class="form-control form-control-sm border-primary"
                                                   id="pendapatanFilterEndDate" value="{{ $endDate }}">
                                        </div>
                                        <div class="d-flex justify-content-between pt-2 border-top">
                                            <button type="button" id="pendapatanResetButton" class="btn btn-sm btn-outline-secondary">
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
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Sumber</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Input Oleh</th>
                            <th>Aksi</th>
                        </tr>
                        </thead>
                        <tbody id="pendapatanTableBody">
                        @include('manajer.pendapatan.partials.table-rows')
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white border-0 py-3" id="pendapatanPaginationContainer">
                {{ $pendapatanList->links('pagination::custom') }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const listSearchForm = document.getElementById('pendapatanSearchForm');
            const periodInput = document.getElementById('pendapatanPeriodInput');
            const filterStartDateInput = document.getElementById('pendapatanFilterStartDate');
            const filterEndDateInput = document.getElementById('pendapatanFilterEndDate');
            const pendapatanTableBody = document.getElementById('pendapatanTableBody');
            const paginationContainer = document.getElementById('pendapatanPaginationContainer');
            const filterDropdownBtn = document.getElementById('pendapatanFilterDropdown');
            const searchInput = document.getElementById('pendapatanSearchInput');
            const clearSearchButton = document.getElementById('pendapatanClearSearchButton');

            function updatePeriodButtonsUI() {
                if (!periodInput) {
                    return;
                }

                const current = periodInput.value || '';

                document.querySelectorAll('.pendapatan-filter-period-btn').forEach(function (btn) {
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
                if (!listSearchForm || !pendapatanTableBody || !paginationContainer) {
                    return;
                }

                const formData = new FormData(listSearchForm);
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
                const url = "{{ $pendapatanIndexRoute }}" + (query ? '?' + query : '');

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
                            pendapatanTableBody.innerHTML = data.data.rows;
                        }

                        if (typeof data.data.pagination === 'string') {
                            paginationContainer.innerHTML = data.data.pagination;
                        }

                        attachDeleteHandlers();
                        attachPaginationHandlers();
                    })
                    .catch(() => {
                        if (typeof window.showNotification === 'function') {
                            window.showNotification('error', 'Error', 'Terjadi kesalahan saat memuat data pendapatan.');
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
                        if (!listSearchForm) {
                            return;
                        }

                        e.preventDefault();
                        submitFilters(true, this.href);
                    });
                });
            }

            function attachDeleteHandlers() {
                const deleteForms = document.querySelectorAll('.form-delete-pendapatan');
                if (!deleteForms.length) {
                    return;
                }

                deleteForms.forEach(function (formEl) {
                    if (formEl.dataset.ajaxBound === '1') {
                        return;
                    }

                    formEl.dataset.ajaxBound = '1';

                    formEl.addEventListener('submit', function (e) {
                        e.preventDefault();

                        const performDelete = function () {
                            const formData = new FormData(formEl);
                            const csrfTokenEl = document.querySelector('meta[name="csrf-token"]');
                            const csrfToken = csrfTokenEl ? csrfTokenEl.getAttribute('content') : '';

                            fetch(formEl.action, {
                                method: 'POST',
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Accept': 'application/json',
                                    ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
                                },
                                body: formData,
                            })
                                .then(async (response) => {
                                    let data = null;
                                    try {
                                        data = await response.json();
                                    } catch (error) {
                                    }
                                    return { ok: response.ok, status: response.status, data };
                                })
                                .then(({ ok, data }) => {
                                    if (ok && data && data.success) {
                                        const row = formEl.closest('tr');
                                        if (row) {
                                            row.remove();
                                        }

                                        if (pendapatanTableBody && !pendapatanTableBody.querySelector('tr')) {
                                            pendapatanTableBody.innerHTML = `
                                                <tr>
                                                    <td colspan="7" class="text-center py-4">
                                                        <i class="fas fa-arrow-circle-down fa-3x text-muted mb-3"></i>
                                                        <p class="text-muted mb-0">Belum ada data pendapatan.</p>
                                                    </td>
                                                </tr>
                                            `;
                                        }

                                        if (typeof window.showNotification === 'function') {
                                            window.showNotification('success', 'Sukses', data.message || 'Data pendapatan berhasil dihapus.');
                                        }

                                        if (typeof refreshPendapatanStats === 'function') {
                                            refreshPendapatanStats();
                                        }

                                        // Refresh tabel & pagination agar kolom "No" dihitung ulang dari server
                                        submitFilters(true, null);
                                    } else {
                                        const message = (data && data.message) ? data.message : 'Terjadi kesalahan saat menghapus data.';
                                        if (typeof window.showNotification === 'function') {
                                            window.showNotification('error', 'Error', message);
                                        }
                                    }
                                })
                                .catch(() => {
                                    if (typeof window.showNotification === 'function') {
                                        window.showNotification('error', 'Error', 'Terjadi kesalahan saat menghapus data.');
                                    }
                                });
                        };

                        if (typeof window.showConfirm === 'function') {
                            window.showConfirm({
                                type: 'delete',
                                title: 'Konfirmasi Hapus Pendapatan',
                                message: 'Data pendapatan ini akan dihapus dan tidak dapat dikembalikan. Lanjutkan?',
                                confirmLabel: 'Hapus',
                                onConfirm: performDelete,
                            });
                        } else {
                            if (confirm('Hapus pendapatan ini?')) {
                                performDelete();
                            }
                        }
                    });
                });
            }

            const resetButton = document.getElementById('pendapatanResetButton');
            if (resetButton) {
                resetButton.addEventListener('click', function () {
                    const searchInputEl = document.getElementById('pendapatanSearchInput');
                    const categoryFilterEl = document.getElementById('pendapatanCategoryFilter');

                    if (searchInputEl) {
                        searchInputEl.value = '';
                    }
                    if (categoryFilterEl) {
                        categoryFilterEl.value = '';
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

            if (listSearchForm) {
                listSearchForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    submitFilters(false, null);
                });
            }

            if (filterStartDateInput) {
                filterStartDateInput.addEventListener('change', function () {
                    if (periodInput) {
                        periodInput.value = '';
                        updatePeriodButtonsUI();
                    }
                    updateFilterLabel();
                });
            }

            if (filterEndDateInput) {
                filterEndDateInput.addEventListener('change', function () {
                    if (periodInput) {
                        periodInput.value = '';
                        updatePeriodButtonsUI();
                    }
                    updateFilterLabel();
                });
            }

            const categoryFilter = document.getElementById('pendapatanCategoryFilter');
            
            if (categoryFilter) {
                categoryFilter.addEventListener('change', function () {
                    submitFilters(false, null);
                });
            }

            const periodButtons = document.querySelectorAll('.pendapatan-filter-period-btn');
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

            function refreshPendapatanStats() {
                fetch("{{ route('manajer.pendapatan.stats') }}", {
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

                        const stats = data.data;

                        const totalHarianEl = document.getElementById('totalPendapatanHarianValue');
                        const totalTransaksiEl = document.getElementById('totalPendapatanTransaksiValue');
                        const rataTransaksiEl = document.getElementById('rataPendapatanTransaksiValue');
                        const kategoriCountEl = document.getElementById('kategoriPendapatanCountValue');
                        const currentDateEl = document.getElementById('pendapatanCurrentDateText');

                        if (totalHarianEl && typeof stats.total_harian_display === 'string') {
                            totalHarianEl.textContent = stats.total_harian_display;
                        }
                        if (totalTransaksiEl && typeof stats.total_transaksi !== 'undefined') {
                            totalTransaksiEl.textContent = stats.total_transaksi;
                        }
                        if (rataTransaksiEl && typeof stats.rata_transaksi_display === 'string') {
                            rataTransaksiEl.textContent = stats.rata_transaksi_display;
                        }
                        if (kategoriCountEl && typeof stats.categories_count !== 'undefined') {
                            kategoriCountEl.textContent = stats.categories_count;
                        }
                        if (currentDateEl && typeof stats.current_date === 'string') {
                            currentDateEl.textContent = stats.current_date;
                        }
                    })
                    .catch(() => {
                        // silent fail
                    });
            }

            function updateClearButtonVisibility() {
                if (searchInput && clearSearchButton) {
                    if (searchInput.value.trim() !== '') {
                        clearSearchButton.style.display = 'block';
                    } else {
                        clearSearchButton.style.display = 'none';
                    }
                }
            }

            if (searchInput) {
                searchInput.addEventListener('input', updateClearButtonVisibility);
                
                // Set initial visibility
                updateClearButtonVisibility();
            }

            if (clearSearchButton) {
                clearSearchButton.addEventListener('click', function () {
                    if (searchInput) {
                        searchInput.value = '';
                        updateClearButtonVisibility();
                        submitFilters(false, null);
                    }
                });
            }

            attachPaginationHandlers();
            attachDeleteHandlers();
        });
    </script>
@endpush
