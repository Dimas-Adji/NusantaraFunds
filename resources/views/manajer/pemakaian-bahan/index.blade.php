@extends('layouts.dashboard')

@section('title', 'Pemakaian Bahan Manajer')

@php($activePage = 'Stok Bahan')
@php($userRole = auth()->user()?->role)
@php($isOwner = $userRole === \App\Models\User::ROLE_OWNER)

@section('header_title', 'Pemakaian Bahan Baku')
@section('header_subtitle', 'Pantau dan catat pemakaian bahan baku harian untuk mengontrol stok dengan lebih rapi.')
@section('header_icon', 'fas fa-balance-scale-right')

@section('content')
    <div class="container-fluid">
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row mb-2 summary-cards">
            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Total Pemakaian</h6>
                            <i class="fas fa-balance-scale-right text-danger"></i>
                        </div>
                        <h3 class="fw-bold mb-0">
                            <span>{{ number_format($statsHarian->total_jumlah ?? 0, 2, ',', '.') }}</span>
                        </h3>
                        <small class="text-muted">{{ $currentDate ?? '' }}</small>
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
                        <small class="text-muted">Hari ini</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.2s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Rata-rata Jumlah</h6>
                            <i class="fas fa-calculator text-warning"></i>
                        </div>
                        <h3 class="fw-bold mb-0">
                            <span>{{ number_format($statsHarian->rata_jumlah ?? 0, 2, ',', '.') }}</span>
                        </h3>
                        <small class="text-muted">Per transaksi</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.3s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Bahan Dipakai</h6>
                            <i class="fas fa-box-open text-info"></i>
                        </div>
                        <h3 class="fw-bold mb-0">{{ $bahanUsedCount ?? 0 }}</h3>
                        <small class="text-muted">Jenis bahan hari ini</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4 animate__animated animate__fadeIn" style="animation-delay: 0.3s;">
            <div class="card-header bg-white py-3">
                <div class="row align-items-center g-2">
                    <div class="col-12 d-flex justify-content-between align-items-center mb-2 mb-md-0">
                        <h5 class="mb-0"><i class="fas fa-history me-2"></i>Riwayat Pemakaian Bahan</h5>
                        @unless($isOwner)
                            <a href="{{ route('manajer.pemakaian-bahan.create') }}" class="btn btn-success">
                                <i class="fas fa-plus-circle me-1"></i> Input Pemakaian
                            </a>
                        @endunless
                    </div>

                    <div class="col-12">
                        <form id="pemakaianBahanSearchForm" method="GET" class="row g-2">
                            <input type="hidden" name="period" id="pemakaianBahanPeriodInput" value="{{ $period ?? '' }}">

                            <div class="col-md-5 col-lg-6">
                                <div class="input-group position-relative">
                                    <input type="text" name="search" id="pemakaianBahanSearchInput"
                                           class="form-control border-primary rounded-pill"
                                           style="padding: 10px;"
                                           placeholder="Cari pemakaian bahan..."
                                           value="{{ $search ?? '' }}">
                                    <button class="position-absolute end-0 top-50 translate-middle-y"
                                            style="margin-right: 45px; width: 35px; height: 35px; z-index: 10; padding: 2px; display: none; background: none; border: none; color: #6c757d; font-size: 16px;"
                                            type="button" id="pemakaianBahanClearSearchButton" title="Hapus pencarian">
                                        ×
                                    </button>
                                    <button class="btn btn-primary rounded-circle position-absolute end-0 top-50 translate-middle-y"
                                            style="margin-right: 5px; width: 35px; height: 35px; z-index: 10; padding: 2px;"
                                            type="submit" id="pemakaianBahanSearchButton">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-3 col-lg-3">
                                <select name="bahan_filter" id="pemakaianBahanBahanFilter" class="form-select border-primary rounded-pill">
                                    <option value="">Semua Bahan</option>
                                    @foreach($bahanList as $bahan)
                                        <option value="{{ $bahan->id_bahan }}" @selected(($bahanFilter ?? '') === $bahan->id_bahan)>
                                            {{ $bahan->nama_bahan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 col-lg-3">
                                <div class="dropdown w-100">
                                    <button class="btn btn-outline-primary rounded-pill dropdown-toggle px-4 w-100"
                                            type="button" id="pemakaianBahanFilterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-calendar-alt me-2"></i> Filter Tanggal
                                    </button>
                                    <div class="dropdown-menu p-3 shadow border-0 rounded-3" style="width: 320px; z-index: 1000;">
                                        <div class="mb-3">
                                            <div class="btn-group w-100" role="group" aria-label="Filter periode pemakaian bahan">
                                                <button type="button" class="btn btn-sm btn-outline-primary pemakaian-bahan-filter-period-btn" data-period="today">Hari Ini</button>
                                                <button type="button" class="btn btn-sm btn-outline-primary pemakaian-bahan-filter-period-btn" data-period="this_month">Bulan Ini</button>
                                                <button type="button" class="btn btn-sm btn-outline-primary pemakaian-bahan-filter-period-btn" data-period="this_year">Tahun Ini</button>
                                            </div>
                                        </div>
                                        <h6 class="dropdown-header text-center pb-2 border-bottom">Rentang Tanggal</h6>
                                        <div class="mt-3 mb-2">
                                            <label for="pemakaianBahanFilterStartDate" class="form-label text-muted small">Dari Tanggal:</label>
                                            <input type="date" name="start_date" class="form-control form-control-sm border-primary"
                                                   id="pemakaianBahanFilterStartDate" value="{{ $startDate ?? '' }}">
                                        </div>
                                        <div class="mb-3">
                                            <label for="pemakaianBahanFilterEndDate" class="form-label text-muted small">Sampai Tanggal:</label>
                                            <input type="date" name="end_date" class="form-control form-control-sm border-primary"
                                                   id="pemakaianBahanFilterEndDate" value="{{ $endDate ?? '' }}">
                                        </div>
                                        <div class="d-flex justify-content-between pt-2 border-top">
                                            <button type="button" id="pemakaianBahanResetButton" class="btn btn-sm btn-outline-secondary">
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
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th class="text-end">Jumlah Item</th>
                            <th class="text-end">Total Pemakaian</th>
                            <th>Keterangan</th>
                            <th>Input Oleh</th>
                            <th class="text-nowrap">Aksi</th>
                        </tr>
                        </thead>
                        <tbody id="pemakaianBahanTableBody">
                        @include('manajer.pemakaian-bahan.partials.table-rows')
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white border-0 py-3" id="pemakaianBahanPaginationContainer">
                {{ $pemakaianList->links('pagination::custom') }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if (session('pemakaian_bahan_added'))
                if (typeof window.showNotification === 'function') {
                    window.showNotification(
                        'success',
                        'Pemakaian Disimpan',
                        'Transaksi pemakaian bahan baku berhasil disimpan.'
                    );
                }
            @endif

            const listSearchForm = document.getElementById('pemakaianBahanSearchForm');
            const periodInput = document.getElementById('pemakaianBahanPeriodInput');
            const filterStartDateInput = document.getElementById('pemakaianBahanFilterStartDate');
            const filterEndDateInput = document.getElementById('pemakaianBahanFilterEndDate');
            const pemakaianTableBody = document.getElementById('pemakaianBahanTableBody');
            const paginationContainer = document.getElementById('pemakaianBahanPaginationContainer');
            const filterDropdownBtn = document.getElementById('pemakaianBahanFilterDropdown');
            const searchInput = document.getElementById('pemakaianBahanSearchInput');
            const clearSearchButton = document.getElementById('pemakaianBahanClearSearchButton');
            const bahanFilter = document.getElementById('pemakaianBahanBahanFilter');

            function updatePeriodButtonsUI() {
                if (!periodInput) {
                    return;
                }

                const current = periodInput.value || '';

                document.querySelectorAll('.pemakaian-bahan-filter-period-btn').forEach(function (btn) {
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
                        label = '≥ ' + startVal;
                    } else if (endVal) {
                        label = '≤ ' + endVal;
                    }
                }

                filterDropdownBtn.innerHTML = '<i class="fas fa-calendar-alt me-2"></i> ' + label;
            }

            function submitFilters(keepPage = false, pageUrl = null) {
                if (!listSearchForm || !pemakaianTableBody || !paginationContainer) {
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
                const url = "{{ route('manajer.pemakaian-bahan') }}" + (query ? '?' + query : '');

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
                            pemakaianTableBody.innerHTML = data.data.rows;
                        }

                        if (typeof data.data.pagination === 'string') {
                            paginationContainer.innerHTML = data.data.pagination;
                        }

                        attachDeleteHandlers();
                        attachPaginationHandlers();
                    })
                    .catch(() => {
                        if (typeof window.showNotification === 'function') {
                            window.showNotification('error', 'Error', 'Terjadi kesalahan saat memuat data pemakaian bahan.');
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
                const deleteForms = document.querySelectorAll('.form-delete-pemakaian');
                const tableBody = document.querySelector('.table.table-hover tbody');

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
                                        // abaikan error JSON
                                    }
                                    return { ok: response.ok, data };
                                })
                                .then(({ ok, data }) => {
                                    if (ok && data && data.success) {
                                        const row = formEl.closest('tr');
                                        if (row) {
                                            row.remove();
                                        }

                                        if (tableBody && !tableBody.querySelector('tr')) {
                                            tableBody.innerHTML = `
                                                <tr>
                                                    <td colspan="7" class="text-center py-4 text-muted">
                                                        <i class="fas fa-balance-scale-right fa-3x text-muted mb-3"></i>
                                                        <p class="mb-0">Belum ada data pemakaian.</p>
                                                    </td>
                                                </tr>
                                            `;
                                        }

                                        if (typeof window.showNotification === 'function') {
                                            window.showNotification('success', 'Pemakaian Dihapus', 'Transaksi pemakaian dan stok bahan berhasil dikembalikan.');
                                        }

                                        // Refresh tabel & pagination agar kolom "No" dihitung ulang dari server
                                        submitFilters(true, null);
                                    } else {
                                        if (typeof window.showNotification === 'function') {
                                            const message = (data && data.message) ? data.message : 'Terjadi kesalahan saat menghapus data pemakaian.';
                                            window.showNotification('error', 'Error', message);
                                        }
                                    }
                                })
                                .catch(() => {
                                    if (typeof window.showNotification === 'function') {
                                        window.showNotification('error', 'Error', 'Terjadi kesalahan saat menghapus data pemakaian.');
                                    }
                                });
                        };

                        if (typeof window.showConfirm === 'function') {
                            window.showConfirm({
                                type: 'delete',
                                title: 'Konfirmasi Hapus Pemakaian',
                                message: 'Transaksi pemakaian ini akan dihapus dan stok bahan dikembalikan. Lanjutkan?',
                                confirmLabel: 'Hapus',
                                onConfirm: performDelete,
                            });
                        } else {
                            if (confirm('Hapus transaksi pemakaian ini dan kembalikan stok bahan?')) {
                                performDelete();
                            }
                        }
                    });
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

            const resetButton = document.getElementById('pemakaianBahanResetButton');
            if (resetButton) {
                resetButton.addEventListener('click', function () {
                    if (searchInput) {
                        searchInput.value = '';
                    }
                    if (bahanFilter) {
                        bahanFilter.value = '';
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
                    updateClearButtonVisibility();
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

            if (bahanFilter) {
                bahanFilter.addEventListener('change', function () {
                    submitFilters(false, null);
                });
            }

            const periodButtons = document.querySelectorAll('.pemakaian-bahan-filter-period-btn');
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
