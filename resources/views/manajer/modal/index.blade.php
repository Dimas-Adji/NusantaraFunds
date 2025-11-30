@extends('layouts.dashboard')

@section('title', 'Modal Usaha Manajer')

@php($activePage = 'Modal Usaha')
@php($userRole = auth()->user()?->role)
@php($isOwner = $userRole === \App\Models\User::ROLE_OWNER)

@section('content')
    <div class="container-fluid">
        <div class="row mb-3 summary-cards">
            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Saldo Modal Saat Ini</h6>
                            <i class="fas fa-wallet text-primary"></i>
                        </div>
                        <h3 class="fw-bold mb-0 text-primary">
                            <span class="me-1" style="font-size: 0.7em;">Rp</span>
                            <span style="font-size: 0.8em;">{{ number_format($saldo, 0, ',', '.') }}</span>
                        </h3>
                        <small class="text-muted">Sumber semua pengeluaran</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.1s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Total Masuk Hari Ini</h6>
                            <i class="fas fa-arrow-down text-success"></i>
                        </div>
                        <h3 class="fw-bold mb-0 text-success">
                            <span class="me-1" style="font-size: 0.7em;">Rp</span>
                            <span style="font-size: 0.8em;">{{ number_format($statsHarian->total_masuk ?? 0, 0, ',', '.') }}</span>
                        </h3>
                        <small class="text-muted">Transaksi modal masuk</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.2s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Total Keluar Hari Ini</h6>
                            <i class="fas fa-arrow-up text-danger"></i>
                        </div>
                        <h3 class="fw-bold mb-0 text-danger">
                            <span class="me-1" style="font-size: 0.7em;">Rp</span>
                            <span style="font-size: 0.8em;">{{ number_format($statsHarian->total_keluar ?? 0, 0, ',', '.') }}</span>
                        </h3>
                        <small class="text-muted">Untuk pengeluaran, pembelian, gaji</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.3s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Transaksi Hari Ini</h6>
                            <i class="fas fa-receipt text-secondary"></i>
                        </div>
                        <h3 class="fw-bold mb-0">
                            {{ $statsHarian->total_transaksi ?? 0 }}
                        </h3>
                        <small class="text-muted">Jumlah transaksi modal</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-12">
                <div class="card border-0 shadow-sm animate__animated animate__fadeIn" style="animation-delay: 0.3s;">
                    <div class="card-header bg-white py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="fas fa-history me-2"></i>Riwayat Transaksi Modal</h5>
                            @unless($isOwner)
                                <a href="{{ route('manajer.modal.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus-circle me-1"></i> Tambah Modal
                                </a>
                            @endunless
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="{{ route('manajer.modal') }}" class="row g-2" id="modalFilterForm">
                            <input type="hidden" name="period" id="modalPeriodInput" value="{{ $period ?? request('period') }}">

                            <div class="col-md-3 col-lg-4">
                                <div class="input-group position-relative">
                                    <input
                                        type="text"
                                        name="search"
                                        id="modalSearchInput"
                                        class="form-control border-primary rounded-pill"
                                        style="padding: 10px;"
                                        placeholder="Cari transaksi modal..."
                                        value="{{ $search ?? '' }}"
                                    >
                                    <button
                                        class="btn btn-primary rounded-circle position-absolute end-0 top-50 translate-middle-y"
                                        style="margin-right: 5px; width: 35px; height: 35px; z-index: 10; padding: 2px;"
                                        type="submit"
                                    >
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-3 col-lg-2">
                                <select name="tipe" class="form-select border-primary rounded-pill">
                                    <option value="">Semua Tipe</option>
                                    @if (!empty($availableTypes))
                                        @foreach ($availableTypes as $type)
                                            <option value="{{ $type }}" @selected(($tipe ?? '') === $type)>
                                                {{ ucfirst(str_replace('_', ' ', $type)) }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>

                            <div class="col-md-2 col-lg-2">
                                <select name="arah" class="form-select border-primary rounded-pill">
                                    <option value="">Semua Arah</option>
                                    <option value="masuk" @selected(($arah ?? '') === 'masuk')>Masuk</option>
                                    <option value="keluar" @selected(($arah ?? '') === 'keluar')>Keluar</option>
                                </select>
                            </div>

                            <div class="col-md-3 col-lg-3">
                                <div class="dropdown w-100">
                                    <button
                                        class="btn btn-outline-primary rounded-pill dropdown-toggle px-4 w-100"
                                        type="button"
                                        id="modalFilterDropdown"
                                        data-bs-toggle="dropdown"
                                        aria-expanded="false"
                                    >
                                        <i class="fas fa-calendar-alt me-2"></i> Filter Tanggal
                                    </button>
                                    <div class="dropdown-menu p-3 shadow border-0 rounded-3" style="width: 320px; z-index: 1000;">
                                        <div class="mb-3">
                                            <div class="btn-group w-100" role="group" aria-label="Filter periode modal">
                                                @php($currentPeriod = $period ?? request('period'))
                                                <button
                                                    type="button"
                                                    class="btn btn-sm modal-filter-period-btn {{ $currentPeriod === 'today' ? 'btn-primary active' : 'btn-outline-primary' }}"
                                                    data-period="today"
                                                >
                                                    Hari Ini
                                                </button>
                                                <button
                                                    type="button"
                                                    class="btn btn-sm modal-filter-period-btn {{ $currentPeriod === 'this_month' ? 'btn-primary active' : 'btn-outline-primary' }}"
                                                    data-period="this_month"
                                                >
                                                    Bulan Ini
                                                </button>
                                                <button
                                                    type="button"
                                                    class="btn btn-sm modal-filter-period-btn {{ $currentPeriod === 'this_year' ? 'btn-primary active' : 'btn-outline-primary' }}"
                                                    data-period="this_year"
                                                >
                                                    Tahun Ini
                                                </button>
                                            </div>
                                        </div>

                                        <h6 class="dropdown-header text-center pb-2 border-bottom">Rentang Tanggal</h6>

                                        <div class="mt-3 mb-2">
                                            <label for="modalFilterStartDate" class="form-label text-muted small">Dari Tanggal:</label>
                                            <input
                                                type="date"
                                                name="start_date"
                                                class="form-control form-control-sm border-primary"
                                                id="modalFilterStartDate"
                                                value="{{ $startDate ?? '' }}"
                                            >
                                        </div>

                                        <div class="mb-3">
                                            <label for="modalFilterEndDate" class="form-label text-muted small">Sampai Tanggal:</label>
                                            <input
                                                type="date"
                                                name="end_date"
                                                class="form-control form-control-sm border-primary"
                                                id="modalFilterEndDate"
                                                value="{{ $endDate ?? '' }}"
                                            >
                                        </div>

                                        <div class="d-flex justify-content-between pt-2 border-top">
                                            <button type="button" class="btn btn-sm btn-outline-secondary" id="modalResetButton">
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

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Tanggal</th>
                                    <th>Tipe</th>
                                    <th>Keterangan</th>
                                    <th class="text-end">Masuk</th>
                                    <th class="text-end">Keluar</th>
                                </tr>
                                </thead>
                                <tbody id="modalTableBody">
                                @include('manajer.modal.partials.table-rows')
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0">
                        <div class="d-flex justify-content-end" id="modalPaginationContainer">
                            {{ $riwayat->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var form = document.getElementById('modalFilterForm');
            var periodInput = document.getElementById('modalPeriodInput');
            var startInput = form ? form.querySelector('input[name="start_date"]') : null;
            var endInput = form ? form.querySelector('input[name="end_date"]') : null;
            var tableBody = document.getElementById('modalTableBody');
            var paginationContainer = document.getElementById('modalPaginationContainer');
            var filterDropdownBtn = document.getElementById('modalFilterDropdown');
            var resetButton = document.getElementById('modalResetButton');

            function updatePeriodButtonsUI() {
                if (!periodInput) {
                    return;
                }

                var current = periodInput.value || '';

                document.querySelectorAll('.modal-filter-period-btn').forEach(function (btn) {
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

            function submitModalFilters(keepPage, pageUrl) {
                if (!form || !tableBody || !paginationContainer) {
                    if (form) {
                        form.submit();
                    }
                    return;
                }

                var formData = new FormData(form);
                var params = new URLSearchParams(formData);

                if (keepPage && pageUrl) {
                    try {
                        var parsedUrl = new URL(pageUrl, window.location.origin);
                        var page = parsedUrl.searchParams.get('page');
                        if (page) {
                            params.set('page', page);
                        }
                    } catch (e) {}
                } else {
                    params.delete('page');
                }

                var query = params.toString();
                var url = "{{ route('manajer.modal') }}" + (query ? '?' + query : '');

                fetch(url, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                    .then(async function (response) {
                        var data = null;
                        try {
                            data = await response.json();
                        } catch (error) {}
                        return data;
                    })
                    .then(function (data) {
                        if (!data || !data.success || !data.data) {
                            return;
                        }

                        if (typeof data.data.rows === 'string') {
                            tableBody.innerHTML = data.data.rows;
                        }

                        if (typeof data.data.pagination === 'string') {
                            paginationContainer.innerHTML = data.data.pagination;
                        }

                        attachPaginationHandlers();
                        updatePeriodButtonsUI();
                        updateFilterLabel();
                    })
                    .catch(function () {});
            }

            function attachPaginationHandlers() {
                if (!paginationContainer) {
                    return;
                }

                var links = paginationContainer.querySelectorAll('a');
                if (!links.length) {
                    return;
                }

                links.forEach(function (link) {
                    if (link.dataset.ajaxBound === '1') {
                        return;
                    }

                    link.dataset.ajaxBound = '1';

                    link.addEventListener('click', function (e) {
                        if (!form) {
                            return;
                        }

                        e.preventDefault();
                        submitModalFilters(true, this.href);
                    });
                });
            }

            var buttons = document.querySelectorAll('.modal-filter-period-btn');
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

                    submitModalFilters(false, null);
                });
            });

            if (form) {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    submitModalFilters(false, null);
                });
            }

            if (resetButton && form) {
                resetButton.addEventListener('click', function () {
                    var searchInput = document.getElementById('modalSearchInput');
                    var tipeSelect = form.querySelector('select[name="tipe"]');
                    var arahSelect = form.querySelector('select[name="arah"]');

                    if (searchInput) {
                        searchInput.value = '';
                    }
                    if (tipeSelect) {
                        tipeSelect.value = '';
                    }
                    if (arahSelect) {
                        arahSelect.value = '';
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

                    submitModalFilters(false, null);
                });
            }

            updatePeriodButtonsUI();
            updateFilterLabel();
            attachPaginationHandlers();
        });
    </script>
@endpush
@endsection
