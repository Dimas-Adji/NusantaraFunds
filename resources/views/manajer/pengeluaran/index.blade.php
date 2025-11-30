@extends('layouts.dashboard')

@section('title', 'Pengeluaran Manajer')

@php($activePage = 'Pengeluaran')
@php($userRole = auth()->user()?->role)
@php($isOwner = $userRole === \App\Models\User::ROLE_OWNER)
@php($pengeluaranIndexRoute = $isOwner ? route('owner.pengeluaran') : route('manajer.pengeluaran'))

@section('content')
    <div class="container-fluid">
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

        <div class="row mb-2 summary-cards">
            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Total Hari Ini</h6>
                            <i class="fas fa-money-bill-wave text-danger"></i>
                        </div>
                        <h3 class="fw-bold mb-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <span>Rp</span>
                                <span class="text-end" id="totalHarianValue">{{ number_format($statsHarian->total_harian, 0, ',', '.') }}</span>
                            </div>
                        </h3>
                        <small class="text-muted" id="currentDateText">{{ $currentDate }}</small>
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
                        <h3 class="fw-bold mb-0" id="totalTransaksiValue">{{ $statsHarian->total_transaksi }}</h3>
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
                                <span class="text-end" id="rataTransaksiValue">{{ number_format($statsHarian->rata_transaksi, 0, ',', '.') }}</span>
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
                        <h3 class="fw-bold mb-0" id="kategoriCountValue">{{ $expenseCategories->count() }}</h3>
                        @unless($isOwner)
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">Jenis kategori</small>
                                <a href="{{ route('manajer.pengeluaran.kategori') }}" class="btn btn-sm btn-outline-primary" title="Kelola Kategori">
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
                        <h5 class="mb-0"><i class="fas fa-history me-2"></i>Riwayat Pengeluaran</h5>
                        @unless($isOwner)
                            <a href="{{ route('manajer.pengeluaran.create') }}" class="btn btn-success">
                                <i class="fas fa-plus-circle me-2"></i>Input Pengeluaran
                            </a>
                        @endunless
                    </div>

                    <div class="col-12">
                        <form id="searchForm" method="GET" class="row g-2">
                            <input type="hidden" name="period" id="periodInput" value="{{ $period ?? '' }}">
                            <div class="col-md-5 col-lg-6">
                                <div class="input-group position-relative">
                                    <input type="text" name="search" id="searchInput"
                                           class="form-control border-primary rounded-pill"
                                           style="padding: 10px;"
                                           placeholder="Cari pengeluaran..."
                                           value="{{ $searchQuery }}">
                                    <button class="position-absolute end-0 top-50 translate-middle-y"
                                            style="margin-right: 45px; width: 35px; height: 35px; z-index: 10; padding: 2px; display: none; background: none; border: none; color: #6c757d; font-size: 16px;"
                                            type="button" id="clearSearchButton" title="Hapus pencarian">
                                        ×
                                    </button>
                                    <button class="btn btn-primary rounded-circle position-absolute end-0 top-50 translate-middle-y"
                                            style="margin-right: 5px; width: 35px; height: 35px; z-index: 10; padding: 2px;"
                                            type="submit" id="searchButton">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-3 col-lg-3">
                                <select name="category" id="categoryFilter" class="form-select border-primary rounded-pill">
                                    <option value="">Semua Kategori</option>
                                    @foreach ($expenseCategories as $category)
                                        <option value="{{ $category->id_kategori }}" @selected($categoryFilter === $category->id_kategori)>
                                            {{ $category->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 col-lg-3">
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
                            <th>Nama Pengeluaran</th>
                            <th>Kategori</th>
                            <th>Jumlah</th>
                            <th>Input Oleh</th>
                            <th class="text-nowrap">Aksi</th>
                        </tr>
                        </thead>
                        <tbody id="pengeluaranTableBody">
                        @include('manajer.pengeluaran.partials.table-rows')
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="card-footer bg-white border-0 py-3" id="paginationContainer">
                {{ $pengeluaranList->links('pagination::custom') }}
            </div>
        </div>

        <div class="modal fade" id="pengeluaranModal" tabindex="-1" aria-labelledby="pengeluaranModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0 shadow-lg" style="border-radius: 15px; overflow: hidden;">
                    <form id="pengeluaranForm" method="POST" action="{{ route('manajer.pengeluaran.store') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="_method" id="formMethod" value="POST">
                        <div class="modal-header text-white position-relative" style="background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%); padding: 20px;">
                            <div class="d-flex align-items-center">
                                <div class="modal-header-icon" id="modalHeaderIcon" style="margin-right: 15px;">
                                    <i class="fas fa-plus-circle fs-5 text-white"></i>
                                </div>
                                <div>
                                    <h5 class="modal-title" id="pengeluaranModalLabel">Edit Pengeluaran</h5>
                                    <small class="opacity-75">Tindakan ini tidak dapat dibatalkan</small>
                                </div>
                            </div>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body" style="padding: 2rem; background-color: #fafbfc; max-height: 60vh; overflow-y: auto;">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="kategoriPengeluaran" class="form-label fw-semibold" style="color: #2c3e50;">
                                            <i class="fas fa-tag me-2" style="color: #e67e22;"></i>Kategori Pengeluaran *
                                        </label>
                                        <select class="form-select border-0 shadow-sm" id="kategoriPengeluaran" name="id_kategori" required
                                                style="padding: 0.75rem; background-color: #ffffff; border-radius: 8px;">
                                            <option value="">Pilih Kategori</option>
                                            @foreach ($expenseCategories as $category)
                                                <option value="{{ $category->id_kategori }}">{{ $category->nama_kategori }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="namaPengeluaran" class="form-label fw-semibold" style="color: #2c3e50;">
                                            <i class="fas fa-file-alt me-2" style="color: #8e44ad;"></i>Nama Pengeluaran *
                                        </label>
                                        <input type="text" class="form-control border-0 shadow-sm" id="namaPengeluaran" name="nama_pengeluaran" required
                                               style="padding: 0.75rem; background-color: #ffffff; border-radius: 8px;" placeholder="Contoh: Pembelian gas, Biaya transport">
                                    </div>
                                </div>
                            </div>

                            <div class="row g-4 mt-0">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="jumlahPengeluaran" class="form-label fw-semibold" style="color: #2c3e50;">
                                            <i class="fas fa-money-bill-wave me-2" style="color: #e74c3c;"></i>Jumlah Pengeluaran *
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text border-0 fw-bold" style="background-color: #e74c3c; color: white;">Rp</span>
                                            <input type="number" class="form-control border-0 shadow-sm" id="jumlahPengeluaran" name="jumlah" required min="0"
                                                   style="padding: 0.75rem; background-color: #ffffff; border-radius: 0 8px 8px 0 !important;" placeholder="0">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="tanggalPengeluaran" class="form-label fw-semibold" style="color: #2c3e50;">
                                            <i class="fas fa-calendar-alt me-2" style="color: #3498db;"></i>Tanggal &amp; Waktu *
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text border-0" style="background-color: #ecf0f1; color: #2c3e50;">
                                                <i class="fas fa-clock"></i>
                                            </span>
                                            <input type="datetime-local" class="form-control border-0 shadow-sm" id="tanggalPengeluaran" name="tanggal" required
                                                   style="padding: 0.75rem; background-color: #ffffff; border-radius: 0 8px 8px 0 !important;">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-4 mt-2">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="keteranganPengeluaran" class="form-label fw-semibold" style="color: #2c3e50;">
                                            <i class="fas fa-comment-alt me-2" style="color: #95a5a6;"></i>Keterangan
                                        </label>
                                        <textarea class="form-control border-0 shadow-sm" id="keteranganPengeluaran" name="keterangan" rows="3"
                                                  style="padding: 0.75rem; background-color: #ffffff; border-radius: 8px; resize: vertical;"
                                                  placeholder="Keterangan tambahan (opsional)"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="row g-4 mt-2">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="fotoBukti" class="form-label fw-semibold" style="color: #2c3e50;">
                                            <i class="fas fa-camera me-2" style="color: #f39c12;"></i>Foto Bukti
                                        </label>
                                        <input type="file" class="form-control border-0 shadow-sm" id="fotoBukti" name="foto_bukti" accept="image/*"
                                               style="padding: 0.75rem; background-color: #ffffff; border-radius: 8px;">
                                        <div class="form-text mt-2" style="color: #95a5a6;">
                                            <i class="fas fa-info-circle me-1"></i> Format: JPG, PNG, GIF. Maksimal 5MB
                                        </div>
                                        <div id="fotoPreview" class="mt-3"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-0" style="padding: 1.5rem 2rem; background-color: #ffffff;">
                            <button type="button" class="btn btn-light border-0 shadow-sm px-4 py-2" data-bs-dismiss="modal"
                                    style="color: #2c3e50; border-radius: 8px; font-weight: 500;">
                                <i class="fas fa-times me-2"></i>Batal
                            </button>
                            <button type="submit" class="btn text-white border-0 shadow-sm px-4 py-2" id="submitBtn"
                                    style="background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%); border-radius: 8px; font-weight: 500;">
                                <i class="fas fa-save me-2"></i>Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('pengeluaranForm');
        const methodInput = document.getElementById('formMethod');
        const modalLabel = document.getElementById('pengeluaranModalLabel');
        const modalHeaderIcon = document.getElementById('modalHeaderIcon');
        const submitBtn = document.getElementById('submitBtn');
        const kategoriSelect = document.getElementById('kategoriPengeluaran');
        const namaInput = document.getElementById('namaPengeluaran');
        const jumlahInput = document.getElementById('jumlahPengeluaran');
        const tanggalInput = document.getElementById('tanggalPengeluaran');
        const keteranganInput = document.getElementById('keteranganPengeluaran');
        const fotoPreview = document.getElementById('fotoPreview');

        const listSearchForm = document.getElementById('searchForm');
        const periodInput = document.getElementById('periodInput');
        const filterStartDateInput = document.getElementById('filterStartDate');
        const filterEndDateInput = document.getElementById('filterEndDate');
        const pengeluaranTableBody = document.getElementById('pengeluaranTableBody');
        const paginationContainer = document.getElementById('paginationContainer');
        const filterDropdownBtn = document.getElementById('filterDropdown');
        const searchInput = document.getElementById('searchInput');
        const clearSearchButton = document.getElementById('clearSearchButton');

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
            if (!listSearchForm || !pengeluaranTableBody || !paginationContainer) {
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
            const url = "{{ $pengeluaranIndexRoute }}" + (query ? '?' + query : '');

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
                        pengeluaranTableBody.innerHTML = data.data.rows;
                    }

                    if (typeof data.data.pagination === 'string') {
                        const paginationContainer = document.getElementById('paginationContainer');
                        if (paginationContainer) {
                            paginationContainer.innerHTML = data.data.pagination;
                        }
                    }

                    attachDeleteHandlers();
                    attachPaginationHandlers();
                })
                .catch(() => {
                    if (typeof window.showNotification === 'function') {
                        window.showNotification('error', 'Error', 'Terjadi kesalahan saat memuat data pengeluaran.');
                    }
                });
        }

        function attachDeleteHandlers() {
            const deleteForms = document.querySelectorAll('.form-delete-pengeluaran');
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
                                    // ignore JSON parse error
                                }
                                return { ok: response.ok, status: response.status, data };
                            })
                            .then(({ ok, data }) => {
                                if (ok && data && data.success) {
                                    const row = formEl.closest('tr');
                                    if (row) {
                                        row.remove();
                                    }

                                    if (pengeluaranTableBody && !pengeluaranTableBody.querySelector('tr')) {
                                        pengeluaranTableBody.innerHTML = `
                                            <tr>
                                                <td colspan="6" class="text-center py-4">
                                                    <i class="fas fa-arrow-circle-up fa-3x text-muted mb-3"></i>
                                                    <p class="text-muted mb-0">Belum ada data pengeluaran.</p>
                                                </td>
                                            </tr>
                                        `;
                                    }

                                    if (typeof window.showNotification === 'function') {
                                        window.showNotification('success', 'Sukses', data.message || 'Data pengeluaran berhasil dihapus dan modal usaha dikembalikan.');
                                    }

                                    refreshPengeluaranStats();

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
                            title: 'Konfirmasi Hapus Pengeluaran',
                            message: 'Data pengeluaran ini akan dihapus dan modal usaha akan dikembalikan. Lanjutkan?',
                            confirmLabel: 'Hapus',
                            onConfirm: performDelete,
                        });
                    } else {
                        if (confirm('Hapus pengeluaran ini?')) {
                            performDelete();
                        }
                    }
                });
            });
        }

        if (form && methodInput && submitBtn) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();

                const isUpdate = methodInput.value === 'PUT';
                const formData = new FormData(form);
                const kategori = formData.get('id_kategori');
                const nama = formData.get('nama_pengeluaran');
                const jumlah = formData.get('jumlah');
                const tanggal = formData.get('tanggal');

                const confirmMessage = isUpdate 
                    ? `Apakah Anda yakin ingin memperbarui data pengeluaran "${nama}" sebesar Rp ${Number(jumlah).toLocaleString('id-ID')}?`
                    : `Apakah Anda yakin ingin menambahkan pengeluaran "${nama}" sebesar Rp ${Number(jumlah).toLocaleString('id-ID')}?`;

                window.showConfirm({
                    type: isUpdate ? 'update' : 'create',
                    title: isUpdate ? 'Konfirmasi Perbarui Pengeluaran' : 'Konfirmasi Tambah Pengeluaran',
                    message: confirmMessage,
                    confirmLabel: isUpdate ? 'Perbarui' : 'Tambah',
                    onConfirm: function () {
                        performSubmit();
                    }
                });
            });
        }

        function performSubmit() {
            const formData = new FormData(form);
            const csrfTokenEl = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = csrfTokenEl ? csrfTokenEl.getAttribute('content') : '';

            submitBtn.disabled = true;

                    fetch(form.action, {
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
                                // ignore JSON parse error
                            }
                            return { ok: response.ok, status: response.status, data };
                        })
                            .then(({ ok, status, data }) => {
                                submitBtn.disabled = false;

                                if (ok && data && data.success) {
                                    const modal = bootstrap.Modal.getInstance(document.getElementById('pengeluaranModal'));
                                    if (modal) {
                                        modal.hide();
                                    }

                                    // Show success notification
                                    const message = isUpdate 
                                        ? 'Data pengeluaran berhasil diperbarui.'
                                        : 'Data pengeluaran berhasil ditambahkan.';
                                    window.showNotification('success', 'Sukses', message);

                                    refreshPengeluaranStats();
                                    submitFilters(false, null);

                                    if (isUpdate && data.data) {
                                        const updated = data.data;
                                        const editId = updated.id_pengeluaran;
                                        const editBtn = document.querySelector('.btn-edit[data-id="' + editId + '"]');
                                        if (editBtn) {
                                            const row = editBtn.closest('tr');
                                            if (row) {
                                                const cells = row.querySelectorAll('td');
                                                if (cells.length >= 6) {
                                                    // 0: No, 1: Tanggal, 2: Nama, 3: Kategori, 4: Jumlah, 5: Input Oleh, 6: Aksi
                                                    cells[1].textContent = updated.tanggal_display || '-';
                                                    cells[2].textContent = updated.nama_pengeluaran || '-';

                                                    const kategoriBadge = cells[3].querySelector('span');
                                                    if (kategoriBadge) {
                                                        kategoriBadge.textContent = updated.kategori_nama || '-';
                                                    }

                                                    cells[4].textContent = updated.jumlah_display || 'Rp 0';

                                                    if (updated.input_by) {
                                                        cells[5].innerHTML = '<small class="text-muted">' + updated.input_by + '</small>';
                                                    } else {
                                                        cells[5].innerHTML = '<small class="text-muted">-</small>';
                                                    }
                                                }

                                                // Update data-* attributes untuk tombol edit
                                                editBtn.dataset.kategori = updated.kategori_id || '';
                                                editBtn.dataset.nama = updated.nama_pengeluaran || '';
                                                editBtn.dataset.jumlah = updated.jumlah;
                                                editBtn.dataset.keterangan = updated.keterangan || '';
                                                editBtn.dataset.tanggal = updated.tanggal_raw || '';
                                                editBtn.dataset.fotoUrl = updated.foto_bukti_url || '';
                                            }
                                        }
                                    }
                            } else {
                                let message = (data && data.message) ? data.message : 'Terjadi kesalahan saat menyimpan data.';

                                if (status === 422 && data && data.errors) {
                                    const errors = Object.values(data.errors).flat();
                                    if (errors.length) {
                                        message = errors.join('\n');
                                    }
                                }

                                if (typeof window.showNotification === 'function') {
                                    window.showNotification('error', 'Error', message);
                                }
                            }
                        })
                        .catch(() => {
                            submitBtn.disabled = false;
                            if (typeof window.showNotification === 'function') {
                                window.showNotification('error', 'Error', 'Terjadi kesalahan saat menyimpan data.');
                            }
                        });
                }

        document.querySelectorAll('.btn-edit').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const updateUrl = this.dataset.updateUrl;
                const idKategori = this.dataset.kategori;
                const namaPengeluaran = this.dataset.nama || '';
                const jumlah = this.dataset.jumlah;
                const tanggal = this.dataset.tanggal;
                const keterangan = this.dataset.keterangan || '';
                const fotoUrl = this.dataset.fotoUrl || '';

                form.action = updateUrl;
                methodInput.value = 'PUT';
                modalLabel.textContent = 'Edit Pengeluaran';
                modalHeaderIcon.innerHTML = '<i class="fas fa-edit fs-5 text-warning"></i>';
                submitBtn.innerHTML = '<i class="fas fa-save me-2"></i>Update';

                kategoriSelect.value = idKategori;
                namaInput.value = namaPengeluaran;
                jumlahInput.value = jumlah;
                tanggalInput.value = tanggal;
                keteranganInput.value = keterangan;

                if (fotoPreview) {
                    if (fotoUrl) {
                        fotoPreview.innerHTML = '<img src="' + fotoUrl + '" class="img-thumbnail" style="max-height: 150px;">' +
                            '<p class="small text-muted mt-1 mb-0">Foto bukti saat ini</p>';
                    } else {
                        fotoPreview.innerHTML = '';
                    }
                }
            });
        });

        const resetButton = document.getElementById('resetButton');
        if (resetButton) {
            resetButton.addEventListener('click', function () {
                const searchInputEl = document.getElementById('searchInput');
                const categoryFilterEl = document.getElementById('categoryFilter');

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

        const categoryFilter = document.getElementById('categoryFilter');
            
            if (categoryFilter) {
                categoryFilter.addEventListener('change', function () {
                    submitFilters(false, null);
                });
            }

        const periodButtons = document.querySelectorAll('.filter-period-btn');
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

        function refreshPengeluaranStats() {
            fetch("{{ route('manajer.pengeluaran.stats') }}", {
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

                    const totalHarianEl = document.getElementById('totalHarianValue');
                    const totalTransaksiEl = document.getElementById('totalTransaksiValue');
                    const rataTransaksiEl = document.getElementById('rataTransaksiValue');
                    const kategoriCountEl = document.getElementById('kategoriCountValue');
                    const currentDateEl = document.getElementById('currentDateText');

                    if (totalHarianEl && typeof stats.total_harian_display === 'string') {
                        totalHarianEl.textContent = stats.total_harian_display;
                    }
                    if (totalTransaksiEl && typeof stats.total_transaksi !== 'undefined') {
                        totalTransaksiEl.textContent = stats.total_transaksi;
                    }
                    if (rataTransaksiEl && typeof stats.rata_transaksi_display === 'string') {
                        rataTransaksiEl.textContent = stats.rata_transaksi_display;
                    }
                    if (kategoriCountEl && typeof stats.category_count !== 'undefined') {
                        kategoriCountEl.textContent = stats.category_count;
                    }
                    if (currentDateEl && typeof stats.current_date === 'string') {
                        currentDateEl.textContent = stats.current_date;
                    }
                })
                .catch(() => {
                    // silent fail, tidak perlu notifikasi untuk refresh kartu statistik
                });
        }

        function attachPaginationHandlers() {
            const paginationContainer = document.getElementById('paginationContainer');
            if (!paginationContainer) {
                return;
            }

            const paginationLinks = paginationContainer.querySelectorAll('a');
            paginationLinks.forEach(function (link) {
                if (link.dataset.ajaxBound === '1') {
                    return;
                }

                link.dataset.ajaxBound = '1';

                link.addEventListener('click', function (e) {
                    e.preventDefault();
                    const url = this.getAttribute('href');
                    if (url) {
                        submitFilters(true, url);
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

        attachDeleteHandlers();
        attachPaginationHandlers();
        updateFilterLabel();
    });
</script>
@endpush
