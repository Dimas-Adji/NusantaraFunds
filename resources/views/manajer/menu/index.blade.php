@extends('layouts.dashboard')

@section('title', 'Menu Manajer')

@php($activePage = 'Menu')
@php($userRole = auth()->user()?->role)
@php($isOwner = $userRole === \App\Models\User::ROLE_OWNER)
@php($menuIndexRoute = $isOwner ? route('owner.menu') : route('manajer.menu'))

@section('content')
    <div class="container-fluid">
        <div class="row mb-3 summary-cards">
            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Total Menu</h6>
                            <i class="fas fa-utensils text-primary"></i>
                        </div>
                        <h3 class="fw-bold mb-0" id="totalMenuCount">{{ $totalMenuCount ?? $menuList->total() }}</h3>
                        <small class="text-muted">Jumlah menu tersedia</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.1s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Kategori</h6>
                            <i class="fas fa-tags text-success"></i>
                        </div>
                        <h3 class="fw-bold mb-0" id="menuCategoryCount">{{ $categoryCount ?? $categories->count() }}</h3>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">Jumlah kategori menu</small>
                            <a href="{{ route('manajer.menu.kategori') }}" class="btn btn-sm btn-outline-primary" title="Kelola Kategori Menu">
                                <i class="fas fa-cog"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.2s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Harga Rata-rata</h6>
                            <i class="fas fa-money-bill-wave text-warning"></i>
                        </div>
                        <h3 class="fw-bold mb-0" id="avgMenuPrice">{{ $avgPriceDisplay ?? 'Rp 0' }}</h3>
                        <small class="text-muted">Harga rata-rata menu</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.3s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Stok Rendah</h6>
                            <i class="fas fa-exclamation-triangle text-danger"></i>
                        </div>
                        <h3 class="fw-bold mb-0" id="lowStockCount">{{ $lowStockCount ?? 0 }}</h3>
                        <small class="text-muted">Menu dengan stok &lt;= 5</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm animate__animated animate__fadeIn" style="animation-delay: 0.3s;">
            <div class="card-header bg-white py-3">
                <div class="row align-items-center g-3">
                    <div class="col-12 d-flex justify-content-between align-items-center mb-2 mb-md-0">
                        <h5 class="mb-0"><i class="fas fa-list-alt me-2"></i>Daftar Menu</h5>
                        <div class="d-flex gap-2">
                            <div class="dropdown">
                                <button class="btn btn-outline-primary dropdown-toggle" type="button" id="menuViewDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-table me-1"></i> Tampilan
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="menuViewDropdown">
                                    <li>
                                        <a class="dropdown-item menu-view-option active" href="#" data-view="table">
                                            <i class="fas fa-table me-2"></i> Tabel
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item menu-view-option" href="#" data-view="card">
                                            <i class="fas fa-th-large me-2"></i> Card
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            @unless($isOwner)
                                <a href="{{ route('manajer.menu.create') }}" class="btn btn-success">
                                    <i class="fas fa-plus-circle me-2"></i>Tambah Menu
                                </a>
                            @endunless
                        </div>
                    </div>

                    <div class="col-12">
                        <form id="menuSearchForm" method="GET" class="row g-2">
                            <div class="col-md-8 col-lg-9">
                                <div class="input-group position-relative">
                                    <input type="text" name="search" id="menuSearchInput"
                                           class="form-control border-primary rounded-pill"
                                           style="padding: 10px;"
                                           placeholder="Cari menu..."
                                           value="{{ $searchQuery }}">
                                    <button class="btn btn-primary rounded-circle position-absolute end-0 top-50 translate-middle-y"
                                            style="margin-right: 5px; width: 35px; height: 35px; z-index: 10; padding: 2px;"
                                            type="submit" id="menuSearchButton">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-4 col-lg-3">
                                <select name="category" id="menuCategoryFilter" class="form-select border-primary rounded-pill">
                                    <option value="">Semua Kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id_kategori }}" @selected(($categoryFilter ?? '') === $category->id_kategori)>
                                            {{ $category->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div id="menuTableViewContainer">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                            <tr>
                                <th style="width: 60px;">No</th>
                                <th>Nama Menu</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th class="text-nowrap">Aksi</th>
                            </tr>
                            </thead>
                            <tbody id="menuTableBody">
                            @include('manajer.menu.partials.table-rows')
                            </tbody>
                        </table>
                    </div>
                </div>

                <div id="menuCardViewContainer" class="d-none">
                    <div class="row g-4" id="menuCardContainer">
                        @include('manajer.menu.partials.card-rows')
                    </div>
                </div>
            </div>

            <div class="card-footer bg-white border-0 py-3" id="menuPaginationContainer">
                {{ $menuList->links('pagination::custom') }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const listSearchForm = document.getElementById('menuSearchForm');
        const categoryFilter = document.getElementById('menuCategoryFilter');
        const menuTableBody = document.getElementById('menuTableBody');
        const paginationContainer = document.getElementById('menuPaginationContainer');
        const tableViewContainer = document.getElementById('menuTableViewContainer');
        const cardViewContainer = document.getElementById('menuCardViewContainer');
        const menuCardContainer = document.getElementById('menuCardContainer');
        const viewDropdown = document.getElementById('menuViewDropdown');

        const totalMenuCountEl = document.getElementById('totalMenuCount');
        const categoryCountEl = document.getElementById('menuCategoryCount');
        const avgMenuPriceEl = document.getElementById('avgMenuPrice');
        const lowStockCountEl = document.getElementById('lowStockCount');

        if (!listSearchForm || !menuTableBody || !paginationContainer) {
            return;
        }

        function updateSummary(stats) {
            if (!stats) {
                return;
            }

            if (totalMenuCountEl && typeof stats.total_menu !== 'undefined') {
                totalMenuCountEl.textContent = stats.total_menu;
            }

            if (categoryCountEl && typeof stats.category_count !== 'undefined') {
                categoryCountEl.textContent = stats.category_count;
            }

            if (avgMenuPriceEl && typeof stats.avg_price_display === 'string') {
                avgMenuPriceEl.textContent = stats.avg_price_display;
            }

            if (lowStockCountEl && typeof stats.low_stock_count !== 'undefined') {
                lowStockCountEl.textContent = stats.low_stock_count;
            }
        }

        function setActiveView(view) {
            if (!tableViewContainer || !cardViewContainer) {
                return;
            }

            if (view === 'card') {
                tableViewContainer.classList.add('d-none');
                cardViewContainer.classList.remove('d-none');
            } else {
                cardViewContainer.classList.add('d-none');
                tableViewContainer.classList.remove('d-none');
            }

            const options = document.querySelectorAll('.menu-view-option');
            options.forEach(function (opt) {
                opt.classList.toggle('active', opt.dataset.view === view);
            });

            if (viewDropdown) {
                let activeOption = null;
                options.forEach(function (opt) {
                    if (opt.classList.contains('active')) {
                        activeOption = opt;
                    }
                });

                if (activeOption) {
                    const icon = activeOption.querySelector('i');
                    const text = activeOption.textContent.trim();
                    viewDropdown.innerHTML = '';
                    if (icon) {
                        viewDropdown.appendChild(icon.cloneNode(true));
                        viewDropdown.appendChild(document.createTextNode(' ' + text));
                    } else {
                        viewDropdown.textContent = text;
                    }
                }
            }
        }

        function attachViewToggleHandlers() {
            const options = document.querySelectorAll('.menu-view-option');
            if (!options.length) {
                return;
            }

            options.forEach(function (option) {
                if (option.dataset.bound === '1') {
                    return;
                }

                option.dataset.bound = '1';

                option.addEventListener('click', function (e) {
                    e.preventDefault();
                    const view = this.dataset.view || 'table';
                    setActiveView(view);
                });
            });
        }

        function submitMenuFilters(keepPage = false, pageUrl = null) {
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
                }
            } else {
                params.delete('page');
            }

            const query = params.toString();
            const url = "{{ $menuIndexRoute }}" + (query ? '?' + query : '');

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
                        menuTableBody.innerHTML = data.data.rows;
                    }

                    if (typeof data.data.cards === 'string' && menuCardContainer) {
                        menuCardContainer.innerHTML = data.data.cards;
                    }

                    if (typeof data.data.pagination === 'string') {
                        paginationContainer.innerHTML = data.data.pagination;
                        attachPaginationHandlers();
                    }

                    if (data.data.stats) {
                        updateSummary(data.data.stats);
                    }

                    attachDeleteHandlers();
                })
                .catch(() => {
                    if (typeof window.showNotification === 'function') {
                        window.showNotification('error', 'Error', 'Terjadi kesalahan saat memuat data menu.');
                    }
                });
        }

        function attachPaginationHandlers() {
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
                    e.preventDefault();
                    submitMenuFilters(true, this.href);
                });
            });
        }

        function attachDeleteHandlers() {
            const deleteForms = document.querySelectorAll('.form-delete-menu');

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
                                    if (typeof window.showNotification === 'function') {
                                        window.showNotification('success', 'Sukses', data.message || 'Menu berhasil dihapus.');
                                    }

                                    submitMenuFilters(true, window.location.href);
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
                            title: 'Konfirmasi Hapus Menu',
                            message: 'Menu ini akan dihapus dan tidak dapat dikembalikan. Lanjutkan?',
                            confirmLabel: 'Hapus',
                            onConfirm: performDelete,
                        });
                    } else {
                        if (confirm('Hapus menu ini?')) {
                            performDelete();
                        }
                    }
                });
            });
        }

        listSearchForm.addEventListener('submit', function (e) {
            e.preventDefault();
            submitMenuFilters(false);
        });

        if (categoryFilter) {
            categoryFilter.addEventListener('change', function () {
                submitMenuFilters(false);
            });
        }

        attachPaginationHandlers();
        attachViewToggleHandlers();
        setActiveView('table');
        attachDeleteHandlers();
    });
</script>
@endpush
