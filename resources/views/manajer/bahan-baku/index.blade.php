@extends('layouts.dashboard')

@section('title', 'Bahan Baku Manajer')

@php($activePage = 'Stok Bahan')
@php($userRole = auth()->user()?->role)
@php($isOwner = $userRole === \App\Models\User::ROLE_OWNER)
@php($bahanIndexRoute = $isOwner ? route('owner.bahan-baku') : route('manajer.bahan-baku'))

@section('content')
    <div class="container-fluid">
        <div class="row mb-3 summary-cards">
            <div class="col-xl-3 col-lg-3 col-md-6 col-12 mb-3 animate__animated animate__fadeInRight">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Total Bahan</h6>
                            <i class="fas fa-boxes text-primary"></i>
                        </div>
                        <h3 class="fw-bold mb-0" id="totalBahanValue">{{ number_format($totalBahan ?? 0, 0, ',', '.') }}</h3>
                        <small class="text-muted">Jenis bahan baku terdaftar</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-3 col-md-6 col-12 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.1s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Total Stok</h6>
                            <i class="fas fa-warehouse text-success"></i>
                        </div>
                        <h3 class="fw-bold mb-0" id="totalStokValue">{{ number_format($totalStok ?? 0, 2, ',', '.') }}</h3>
                        <small class="text-muted">Akumulasi stok saat ini</small>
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
                        <h3 class="fw-bold mb-0" id="stokMenipisCountValue">{{ number_format($stokMenipisCount ?? 0, 0, ',', '.') }}</h3>
                        <small class="text-muted">Bahan dengan stok menipis</small>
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
                        <h3 class="fw-bold mb-0" id="stokHabisCountValue">{{ number_format($stokHabisCount ?? 0, 0, ',', '.') }}</h3>
                        <small class="text-muted">Bahan yang perlu dibeli ulang</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm animate__animated animate__fadeIn" style="animation-delay: 0.3s;">
            <div class="card-header bg-white py-3">
                <div class="row align-items-center g-3">
                    <div class="col-12 d-flex justify-content-between align-items-center mb-2 mb-md-0">
                        <h5 class="mb-0">
                            <i class="fas fa-boxes me-2"></i>Daftar Bahan Baku
                        </h5>
                        @unless($isOwner)
                            <div class="d-flex gap-2">
                                <a href="{{ route('manajer.stok-harian.index', ['tanggal' => now()->toDateString()]) }}" class="btn btn-outline-primary">
                                    <i class="fas fa-clipboard-list me-2"></i>Input Stok Harian
                                </a>
                                <a href="{{ route('manajer.stok-rekonsiliasi') }}" class="btn btn-outline-info">
                                    <i class="fas fa-balance-scale me-2"></i>Rekonsiliasi Stok
                                </a>
                                <a href="{{ route('manajer.bahan-baku.create') }}" class="btn btn-success">
                                    <i class="fas fa-plus-circle me-2"></i>Tambah Bahan
                                </a>
                            </div>
                        @endunless
                    </div>

                    <div class="col-12">
                        <form method="GET" id="stokBahanSearchForm" class="row g-2">
                            <div class="col-md-5 col-lg-6">
                                <div class="input-group position-relative">
                                    <input type="text" name="search" id="stokBahanSearchInput"
                                           class="form-control border-primary rounded-pill"
                                           style="padding: 10px;"
                                           placeholder="Cari bahan (nama / keterangan)..."
                                           value="{{ $search ?? '' }}">
                                    <button class="position-absolute end-0 top-50 translate-middle-y"
                                            style="margin-right: 45px; width: 35px; height: 35px; z-index: 10; padding: 2px; display: none; background: none; border: none; color: #6c757d; font-size: 16px;"
                                            type="button" id="stokBahanClearSearchButton" title="Hapus pencarian">
                                        ×
                                    </button>
                                    <button class="btn btn-primary rounded-circle position-absolute end-0 top-50 translate-middle-y"
                                            style="margin-right: 5px; width: 35px; height: 35px; z-index: 10; padding: 2px;"
                                            type="submit" id="stokBahanSearchButton">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-4 col-lg-3">
                                <select name="satuan" id="stokBahanSatuanFilter" class="form-select border-primary rounded-pill">
                                    <option value="">Semua Satuan</option>
                                    @foreach($satuanOptions ?? [] as $satuan)
                                        <option value="{{ $satuan }}" @selected(($satuanFilter ?? '') === $satuan)>
                                            {{ strtoupper($satuan) }}
                                        </option>
                                    @endforeach
                                </select>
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
                            <th style="width: 60px;">No</th>
                            <th>Nama Bahan</th>
                            <th class="text-end">Stok</th>
                            <th>Satuan</th>
                            <th>Keterangan</th>
                            <th style="width: 130px;" class="text-center">Aksi</th>
                        </tr>
                        </thead>
                        <tbody id="bahanTableBody">
                        @include('manajer.bahan-baku.partials.table-rows')
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-footer bg-white border-0 py-3" id="bahanPaginationContainer">
                {{ $bahanList->links('pagination::custom') }}
            </div>
        </div>
    </div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const totalBahanEl = document.getElementById('totalBahanValue');
            const totalStokEl = document.getElementById('totalStokValue');
            const stokMenipisCountEl = document.getElementById('stokMenipisCountValue');
            const stokHabisCountEl = document.getElementById('stokHabisCountValue');

            const listSearchForm = document.getElementById('stokBahanSearchForm');
            const bahanTableBody = document.getElementById('bahanTableBody');
            const paginationContainer = document.getElementById('bahanPaginationContainer');
            const searchInput = document.getElementById('stokBahanSearchInput');
            const clearSearchButton = document.getElementById('stokBahanClearSearchButton');

            function formatNumber(value, fractionDigits) {
                return new Intl.NumberFormat('id-ID', {
                    minimumFractionDigits: fractionDigits,
                    maximumFractionDigits: fractionDigits,
                }).format(Number(value || 0));
            }

            function attachDeleteHandlers() {
                const deleteForms = document.querySelectorAll('.form-delete-bahan-baku');
                if (!deleteForms.length) {
                    return;
                }

                deleteForms.forEach(function (formEl) {
                    if (formEl.dataset.ajaxBound === 'true') {
                        return;
                    }

                    formEl.dataset.ajaxBound = 'true';

                    formEl.addEventListener('submit', function (e) {
                        e.preventDefault();

                        const row = formEl.closest('tr');
                        const namaCell = row ? row.querySelector('td:nth-child(2)') : null;
                        const namaBahan = namaCell ? namaCell.textContent.trim() : 'bahan baku ini';

                        const performDelete = function () {
                            const formData = new FormData(formEl);
                            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                            const csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';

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
                                        if (row) {
                                            row.remove();
                                        }

                                        const tableBody = row ? row.parentElement : null;
                                        if (tableBody && !tableBody.querySelector('tr')) {
                                            tableBody.innerHTML = `
                                                <tr>
                                                    <td colspan="7" class="text-center py-4">
                                                        <i class="fas fa-boxes fa-3x text-muted mb-3"></i>
                                                        <p class="text-muted mb-0">Belum ada data bahan baku.</p>
                                                    </td>
                                                </tr>
                                            `;
                                        }

                                        if (data.meta) {
                                            if (totalBahanEl && Object.prototype.hasOwnProperty.call(data.meta, 'total_bahan')) {
                                                totalBahanEl.textContent = formatNumber(data.meta.total_bahan, 0);
                                            }
                                            if (totalStokEl && Object.prototype.hasOwnProperty.call(data.meta, 'total_stok')) {
                                                totalStokEl.textContent = formatNumber(data.meta.total_stok, 2);
                                            }
                                            if (stokMenipisCountEl && Object.prototype.hasOwnProperty.call(data.meta, 'stok_menipis_count')) {
                                                stokMenipisCountEl.textContent = formatNumber(data.meta.stok_menipis_count, 0);
                                            }
                                            if (stokHabisCountEl && Object.prototype.hasOwnProperty.call(data.meta, 'stok_habis_count')) {
                                                stokHabisCountEl.textContent = formatNumber(data.meta.stok_habis_count, 0);
                                            }
                                        }

                                        if (typeof window.showNotification === 'function') {
                                            window.showNotification('success', 'Sukses', data.message || 'Bahan baku berhasil dihapus.');
                                        }
                                    } else {
                                        const message = (data && data.message) ? data.message : 'Terjadi kesalahan saat menghapus bahan baku.';
                                        if (typeof window.showNotification === 'function') {
                                            window.showNotification('error', 'Error', message);
                                        }
                                    }
                                })
                                .catch(() => {
                                    if (typeof window.showNotification === 'function') {
                                        window.showNotification('error', 'Error', 'Terjadi kesalahan saat menghapus bahan baku.');
                                    }
                                });
                        };

                        if (typeof window.showConfirm === 'function') {
                            window.showConfirm({
                                type: 'delete',
                                title: 'Konfirmasi Hapus Bahan Baku',
                                message: 'Bahan baku <strong>' + namaBahan + '</strong> akan dihapus dan tidak dapat dikembalikan. Lanjutkan?',
                                confirmLabel: 'Hapus',
                                onConfirm: performDelete,
                            });
                        } else if (confirm('Hapus bahan baku ' + namaBahan + '?')) {
                            performDelete();
                        }
                    });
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

            function submitFilters(keepPage = false, pageUrl = null) {
                if (!listSearchForm || !bahanTableBody || !paginationContainer) {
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
                const url = "{{ $bahanIndexRoute }}" + (query ? '?' + query : '');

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
                            bahanTableBody.innerHTML = data.data.rows;
                        }

                        if (typeof data.data.pagination === 'string') {
                            paginationContainer.innerHTML = data.data.pagination;
                        }

                        if (data.meta) {
                            if (totalBahanEl && Object.prototype.hasOwnProperty.call(data.meta, 'total_bahan')) {
                                totalBahanEl.textContent = formatNumber(data.meta.total_bahan, 0);
                            }
                            if (totalStokEl && Object.prototype.hasOwnProperty.call(data.meta, 'total_stok')) {
                                totalStokEl.textContent = formatNumber(data.meta.total_stok, 2);
                            }
                            if (stokMenipisCountEl && Object.prototype.hasOwnProperty.call(data.meta, 'stok_menipis_count')) {
                                stokMenipisCountEl.textContent = formatNumber(data.meta.stok_menipis_count, 0);
                            }
                            if (stokHabisCountEl && Object.prototype.hasOwnProperty.call(data.meta, 'stok_habis_count')) {
                                stokHabisCountEl.textContent = formatNumber(data.meta.stok_habis_count, 0);
                            }
                        }

                        attachDeleteHandlers();
                        attachPaginationHandlers();
                    })
                    .catch(() => {
                        if (typeof window.showNotification === 'function') {
                            window.showNotification('error', 'Error', 'Terjadi kesalahan saat memuat data stok bahan.');
                        }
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

            if (listSearchForm) {
                listSearchForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    submitFilters(false, null);
                });
            }

            const satuanSelect = document.getElementById('stokBahanSatuanFilter');
            if (satuanSelect) {
                satuanSelect.addEventListener('change', function () {
                    submitFilters(false, null);
                });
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
        });
    </script>
@endpush
@endsection
