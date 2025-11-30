@extends('layouts.dashboard')

@section('title', 'Absensi Karyawan')

@php $activePage = 'Absensi'; @endphp

@section('content')
    @php
        $stats = $stats ?? null;
        $totalKaryawanAktif = $totalKaryawanAktif ?? 0;
        $searchQuery = $searchQuery ?? '';
        $startDate = $startDate ?? '';
        $endDate = $endDate ?? '';
        $period = $period ?? '';

        $hariIndo = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
        ];

        $filterLabel = 'Filter Tanggal';

        if ($period === 'today') {
            $filterLabel = 'Hari Ini';
        } elseif ($period === 'this_month') {
            $filterLabel = 'Bulan Ini';
        } elseif ($period === 'this_year') {
            $filterLabel = 'Tahun Ini';
        } elseif (! empty($startDate) || ! empty($endDate)) {
            if (! empty($startDate) && ! empty($endDate)) {
                $filterLabel = $startDate . ' s.d. ' . $endDate;
            } elseif (! empty($startDate)) {
                $filterLabel = '\u2265 ' . $startDate;
            } elseif (! empty($endDate)) {
                $filterLabel = '\u2264 ' . $endDate;
            }
        }
    @endphp

    <div class="container-fluid">
        <div class="row mb-2 summary-cards">
            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Total Hari Absensi</h6>
                            <i class="fas fa-calendar-alt text-primary"></i>
                        </div>
                        <h3 class="fw-bold mb-0" id="absensiStatsTotalHari">
                            {{ (int) ($stats->total_hari ?? 0) }}
                        </h3>
                        <small class="text-muted" id="absensiCurrentDate">{{ $currentDate ?? '' }}</small>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.1s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Total Hadir</h6>
                            <i class="fas fa-user-check text-success"></i>
                        </div>
                        <h3 class="fw-bold text-success mb-0" id="absensiStatsTotalHadir">
                            {{ (int) ($stats->total_hadir ?? 0) }}
                        </h3>
                        <small class="text-muted">Keseluruhan</small>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.2s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Total Tidak Hadir</h6>
                            <i class="fas fa-user-times text-danger"></i>
                        </div>
                        <h3 class="fw-bold text-danger mb-0" id="absensiStatsTotalTidakHadir">
                            {{ (int) ($stats->total_tidak_hadir ?? 0) }}
                        </h3>
                        <small class="text-muted">Keseluruhan</small>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.3s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Karyawan Aktif</h6>
                            <i class="fas fa-users text-info"></i>
                        </div>
                        <h3 class="fw-bold mb-0" id="absensiStatsTotalKaryawanAktif">
                            {{ (int) $totalKaryawanAktif }}
                        </h3>
                        <small class="text-muted">Saat ini</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm animate__animated animate__fadeIn" style="animation-delay: 0.3s;">
            <div class="card-header bg-white d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                <h5 class="mb-0"><i class="fas fa-history me-2"></i>Riwayat Absensi</h5>
                <a
                    href="{{ route('manajer.absensi.create', ['tanggal' => now()->toDateString()]) }}"
                    class="btn btn-success btn-sm"
                >
                    <i class="fas fa-plus-circle me-1"></i> Input Absensi Hari Ini
                </a>
            </div>
            <div class="card-body">
                <form id="absensiSearchForm" method="GET" action="{{ route('manajer.absensi') }}" class="row g-2 mb-3">
                    <input type="hidden" name="period" id="absensiPeriodInput" value="{{ $period }}">
                    <div class="col-md-8 col-lg-9">
                        <div class="input-group position-relative">
                            <input
                                type="text"
                                name="search"
                                id="absensiSearchInput"
                                class="form-control border-primary rounded-pill"
                                style="padding: 10px;"
                                placeholder="Cari absensi..."
                                value="{{ $searchQuery }}"
                            >
                            <button
                                class="btn btn-primary rounded-circle position-absolute end-0 top-50 translate-middle-y"
                                style="margin-right: 5px; width: 35px; height: 35px; z-index: 10; padding: 2px;"
                                type="submit"
                                id="absensiSearchButton"
                            >
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-4 col-lg-3">
                        <div class="dropdown w-100">
                            <button
                                class="btn btn-outline-primary rounded-pill dropdown-toggle px-4 w-100"
                                type="button"
                                id="absensiFilterDropdown"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                            >
                                <i class="fas fa-calendar-alt me-2"></i> {{ $filterLabel }}
                            </button>
                            <div class="dropdown-menu p-3 shadow border-0 rounded-3" style="width: 320px; z-index: 1000;">
                                <div class="mb-3">
                                    <div class="btn-group w-100" role="group" aria-label="Filter periode">
                                        @php $periodValue = $period ?? ''; @endphp
                                        <button
                                            type="button"
                                            class="btn btn-sm {{ $periodValue === 'today' ? 'btn-primary active' : 'btn-outline-primary' }} absensi-filter-period-btn"
                                            data-period="today"
                                        >
                                            Hari Ini
                                        </button>
                                        <button
                                            type="button"
                                            class="btn btn-sm {{ $periodValue === 'this_month' ? 'btn-primary active' : 'btn-outline-primary' }} absensi-filter-period-btn"
                                            data-period="this_month"
                                        >
                                            Bulan Ini
                                        </button>
                                        <button
                                            type="button"
                                            class="btn btn-sm {{ $periodValue === 'this_year' ? 'btn-primary active' : 'btn-outline-primary' }} absensi-filter-period-btn"
                                            data-period="this_year"
                                        >
                                            Tahun Ini
                                        </button>
                                    </div>
                                </div>
                                <h6 class="dropdown-header text-center pb-2 border-bottom">Rentang Tanggal</h6>
                                <div class="mt-3 mb-2">
                                    <label for="absensiFilterStartDate" class="form-label text-muted small">Dari Tanggal:</label>
                                    <input
                                        type="date"
                                        name="start_date"
                                        class="form-control form-control-sm border-primary"
                                        id="absensiFilterStartDate"
                                        value="{{ $startDate }}"
                                    >
                                </div>
                                <div class="mb-3">
                                    <label for="absensiFilterEndDate" class="form-label text-muted small">Sampai Tanggal:</label>
                                    <input
                                        type="date"
                                        name="end_date"
                                        class="form-control form-control-sm border-primary"
                                        id="absensiFilterEndDate"
                                        value="{{ $endDate }}"
                                    >
                                </div>
                                <div class="d-flex justify-content-between pt-2 border-top">
                                    <button type="button" id="absensiResetButton" class="btn btn-sm btn-outline-secondary">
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
                                <th style="width: 5%">No</th>
                                <th style="width: 30%">Tanggal</th>
                                <th style="width: 15%">Hadir</th>
                                <th style="width: 15%">Tidak Hadir</th>
                                <th style="width: 15%">Jml. Karyawan</th>
                                <th style="width: 20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="absensiTableBody">
                            @include('manajer.absensi.partials.table-rows', [
                                'absensiList' => $absensiList,
                                'totalKaryawanAktif' => $totalKaryawanAktif,
                            ])
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const absensiSearchForm = document.getElementById('absensiSearchForm');
            const periodInput = document.getElementById('absensiPeriodInput');
            const filterStartDateInput = document.getElementById('absensiFilterStartDate');
            const filterEndDateInput = document.getElementById('absensiFilterEndDate');
            const resetButton = document.getElementById('absensiResetButton');
            const filterPeriodButtons = document.querySelectorAll('.absensi-filter-period-btn');
            const tableBody = document.getElementById('absensiTableBody');

            const statsTotalHari = document.getElementById('absensiStatsTotalHari');
            const statsTotalHadir = document.getElementById('absensiStatsTotalHadir');
            const statsTotalTidakHadir = document.getElementById('absensiStatsTotalTidakHadir');
            const statsTotalKaryawanAktif = document.getElementById('absensiStatsTotalKaryawanAktif');

            function formatNumberId(value) {
                const num = Number(value) || 0;
                if (window.Intl && Intl.NumberFormat) {
                    return new Intl.NumberFormat('id-ID').format(num);
                }
                return num.toString();
            }

            function updateAbsensiStats(stats) {
                if (!stats) {
                    return;
                }

                if (statsTotalHari && typeof stats.total_hari !== 'undefined') {
                    statsTotalHari.textContent = formatNumberId(stats.total_hari);
                }
                if (statsTotalHadir && typeof stats.total_hadir !== 'undefined') {
                    statsTotalHadir.textContent = formatNumberId(stats.total_hadir);
                }
                if (statsTotalTidakHadir && typeof stats.total_tidak_hadir !== 'undefined') {
                    statsTotalTidakHadir.textContent = formatNumberId(stats.total_tidak_hadir);
                }
                if (statsTotalKaryawanAktif && typeof stats.total_karyawan_aktif !== 'undefined') {
                    statsTotalKaryawanAktif.textContent = formatNumberId(stats.total_karyawan_aktif);
                }
            }

            function updateFilterLabelFromParams(params) {
                const filterDropdownBtn = document.getElementById('absensiFilterDropdown');
                if (!filterDropdownBtn || !params) {
                    return;
                }

                const period = params.get('period') || '';
                const startVal = params.get('start_date') || '';
                const endVal = params.get('end_date') || '';

                let label = 'Filter Tanggal';

                if (period) {
                    if (period === 'today') {
                        label = 'Hari Ini';
                    } else if (period === 'this_month') {
                        label = 'Bulan Ini';
                    } else if (period === 'this_year') {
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

            function attachDeleteHandlers() {
                const deleteForms = document.querySelectorAll('.form-delete-absensi');

                if (!deleteForms.length) {
                    return;
                }

                deleteForms.forEach(function (form) {
                    if (form.dataset.bound === '1') {
                        return;
                    }

                    form.dataset.bound = '1';

                    form.addEventListener('submit', function (e) {
                        e.preventDefault();

                        const tanggal = form.dataset.tanggal || '';
                        const hadir = form.dataset.hadir || '0';
                        const tidakHadir = form.dataset['tidakHadir'] || form.dataset.tidakHadir || '0';

                        const total = (parseInt(hadir, 10) || 0) + (parseInt(tidakHadir, 10) || 0);

                        const messageLines = [
                            'Absensi untuk tanggal berikut akan dihapus untuk semua karyawan dan tidak dapat dikembalikan.',
                            '',
                            'Tanggal           : ' + tanggal,
                            'Total Hadir       : ' + hadir,
                            'Total Tidak Hadir : ' + tidakHadir,
                            'Total Catatan     : ' + total,
                        ];

                        const performDelete = function () {
                            const formData = new FormData(form);
                            const csrfTokenEl = document.querySelector('meta[name="csrf-token"]');
                            const csrfToken = csrfTokenEl ? csrfTokenEl.getAttribute('content') : '';

                            fetch(form.action, {
                                method: 'POST',
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Accept': 'application/json',
                                    ...(csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
                                },
                                body: formData,
                            })
                                .then(async function (response) {
                                    let data = null;
                                    try {
                                        data = await response.json();
                                    } catch (error) {
                                        // abaikan error parsing JSON
                                    }
                                    return { ok: response.ok, status: response.status, data: data };
                                })
                                .then(function ({ ok, status, data }) {
                                    if (ok && data && data.success) {
                                        const row = form.closest('tr');
                                        if (row) {
                                            row.remove();
                                        }

                                        if (typeof window.showNotification === 'function') {
                                            window.showNotification('success', 'Sukses', data.message || 'Absensi berhasil dihapus.');
                                        }

                                        submitAbsensiFilters();
                                    } else {
                                        let message = (data && data.message) ? data.message : 'Terjadi kesalahan saat menghapus data absensi.';

                                        if (typeof window.showNotification === 'function') {
                                            window.showNotification('error', 'Error', message);
                                        }
                                    }
                                })
                                .catch(function () {
                                    if (typeof window.showNotification === 'function') {
                                        window.showNotification('error', 'Error', 'Terjadi kesalahan saat menghapus data absensi.');
                                    }
                                });
                        };

                        if (typeof window.showConfirm === 'function') {
                            window.showConfirm({
                                type: 'delete',
                                title: 'Konfirmasi Hapus Absensi',
                                message: messageLines.join('\n'),
                                confirmLabel: 'Hapus',
                                onConfirm: performDelete,
                            });
                        } else {
                            if (confirm('Apakah Anda yakin ingin menghapus absensi tanggal ' + tanggal + ' ?')) {
                                performDelete();
                            }
                        }
                    });
                });
            }

            function submitAbsensiFilters(customUrl) {
                if (!absensiSearchForm || !tableBody) {
                    return;
                }

                let url = customUrl || '';
                let params = null;

                if (!url) {
                    const formData = new FormData(absensiSearchForm);
                    params = new URLSearchParams(formData);

                    const query = params.toString();
                    url = "{{ route('manajer.absensi') }}" + (query ? '?' + query : '');
                }

                if (!params) {
                    const formData = new FormData(absensiSearchForm);
                    params = new URLSearchParams(formData);
                }

                updateFilterLabelFromParams(params);

                fetch(url, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                })
                    .then(async function (response) {
                        let json = null;
                        try {
                            json = await response.json();
                        } catch (error) {
                            return null;
                        }
                        return json;
                    })
                    .then(function (json) {
                        if (!json || !json.success || !json.data) {
                            return;
                        }

                        if (typeof json.data.rows === 'string') {
                            tableBody.innerHTML = json.data.rows;
                        }

                        if (json.data.stats) {
                            updateAbsensiStats(json.data.stats);
                        }

                        attachDeleteHandlers();
                    })
                    .catch(function () {
                        if (typeof window.showNotification === 'function') {
                            window.showNotification('error', 'Error', 'Terjadi kesalahan saat memuat data absensi.');
                        }
                    });
            }

            if (absensiSearchForm) {
                absensiSearchForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    submitAbsensiFilters();
                });
            }

            if (absensiSearchForm && periodInput && filterPeriodButtons.length) {
                filterPeriodButtons.forEach(function (button) {
                    button.addEventListener('click', function () {
                        const period = this.dataset.period || '';

                        periodInput.value = period;

                        if (filterStartDateInput) {
                            filterStartDateInput.value = '';
                        }

                        if (filterEndDateInput) {
                            filterEndDateInput.value = '';
                        }

                        submitAbsensiFilters();
                    });
                });
            }

            if (resetButton) {
                resetButton.addEventListener('click', function () {
                    if (periodInput) {
                        periodInput.value = '';
                    }

                    if (filterStartDateInput) {
                        filterStartDateInput.value = '';
                    }

                    if (filterEndDateInput) {
                        filterEndDateInput.value = '';
                    }

                    const searchInput = document.getElementById('absensiSearchInput');
                    if (searchInput) {
                        searchInput.value = '';
                    }

                    submitAbsensiFilters("{{ route('manajer.absensi') }}");
                });
            }

            attachDeleteHandlers();
        });
    </script>
@endpush
