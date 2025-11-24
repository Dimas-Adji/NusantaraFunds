@php
    $activePage = 'verifikasi user';
    $bodyClass = 'admin-dashboard user-verification';
@endphp
@extends('layouts.dashboard')

@section('title', 'Verifikasi Pengguna')

@push('styles')
<style>
    .verification-stats .card {
        border-radius: 12px;
        transition: transform 0.2s ease;
    }
    .verification-stats .card:hover { transform: translateY(-3px); }
    .verification-table .status-badge { font-size: 0.75rem; }
    .verification-table .status-badge.pending { background-color: #f6c23e; color: #fff; }
    .verification-table .status-badge.approved { background-color: #1cc88a; color: #fff; }
    .verification-table .status-badge.rejected { background-color: #e74a3b; color: #fff; }
    .filter-chip { font-size: 0.85rem; }
</style>
@endpush

@section('content')
<div class="container-fluid">
    @if (session('status'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row mb-2 summary-cards verification-stats">
        @php
            $statCards = [
                [
                    'label' => 'Total Pengguna',
                    'value' => $stats['total'],
                    'icon' => 'fa-users',
                    'variant' => 'primary',
                    'small' => 'Total akun terdaftar',
                ],
                [
                    'label' => 'Menunggu Verifikasi',
                    'value' => $stats['pending'],
                    'icon' => 'fa-user-clock',
                    'variant' => 'warning',
                    'small' => 'Akun yang masih pending',
                ],
                [
                    'label' => 'Disetujui',
                    'value' => $stats['approved'],
                    'icon' => 'fa-user-check',
                    'variant' => 'success',
                    'small' => 'Akun yang sudah aktif',
                ],
                [
                    'label' => 'Ditolak',
                    'value' => $stats['rejected'],
                    'icon' => 'fa-user-times',
                    'variant' => 'danger',
                    'small' => 'Akun yang ditolak',
                ],
            ];
        @endphp
        @foreach ($statCards as $card)
            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">{{ $card['label'] }}</h6>
                            <i class="fas {{ $card['icon'] }} text-{{ $card['variant'] }}"></i>
                        </div>
                        <h3 class="fw-bold mb-0">{{ $card['value'] }}</h3>
                        <small class="text-muted">{{ $card['small'] }}</small>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card border-0 shadow-sm animate__animated animate__fadeIn">
        <div class="card-header bg-white py-3">
            <div class="row align-items-center g-3">
                <div class="col-12 d-flex justify-content-between align-items-center mb-2 mb-md-0">
                    <h5 class="mb-0"><i class="fas fa-users me-2"></i>Daftar Pengguna</h5>
                </div>

                <div class="col-12">
                    <form id="userVerificationFilterForm" method="GET" class="row g-2">
                        <div class="col-md-5 col-lg-6">
                            <div class="input-group position-relative">
                                <input type="text" name="search" id="searchInput"
                                       class="form-control border-primary rounded-pill"
                                       style="padding: 10px;"
                                       placeholder="Cari pengguna (nama, email, username, no. HP)..."
                                       value="{{ $filters['search'] }}">
                                <button class="btn btn-primary rounded-circle position-absolute end-0 top-50 translate-middle-y"
                                        style="margin-right: 5px; width: 35px; height: 35px; z-index: 10; padding: 2px;"
                                        type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-md-3 col-lg-3">
                            <select class="form-select border-primary rounded-pill" name="status">
                                <option value="all" {{ $filters['status'] === 'all' ? 'selected' : '' }}>Semua Status</option>
                                <option value="pending" {{ $filters['status'] === 'pending' ? 'selected' : '' }}>Menunggu</option>
                                <option value="approved" {{ $filters['status'] === 'approved' ? 'selected' : '' }}>Disetujui</option>
                                <option value="rejected" {{ $filters['status'] === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>

                        <div class="col-md-4 col-lg-3">
                            <select class="form-select border-primary rounded-pill" name="role">
                                <option value="all" {{ $filters['role'] === 'all' ? 'selected' : '' }}>Semua Role</option>
                                <option value="admin" {{ $filters['role'] === 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="owner" {{ $filters['role'] === 'owner' ? 'selected' : '' }}>Owner</option>
                                <option value="manajer" {{ $filters['role'] === 'manajer' ? 'selected' : '' }}>Manajer</option>
                                <option value="kasir" {{ $filters['role'] === 'kasir' ? 'selected' : '' }}>Kasir</option>
                            </select>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="card-body verification-table">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Kontak</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Tanggal Daftar</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="userVerificationTableBody">
                        @include('admin.user-verification.partials.table-rows')
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-white border-0" id="paginationContainer">
            <div class="d-flex justify-content-end">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const filterForm = document.getElementById('userVerificationFilterForm');
        const tableBody = document.getElementById('userVerificationTableBody');
        const paginationContainer = document.getElementById('paginationContainer');

        if (!filterForm || !tableBody || !paginationContainer) {
            return;
        }

        function submitFilters(pageUrl = null) {
            const formData = new FormData(filterForm);
            const params = new URLSearchParams(formData);

            if (pageUrl) {
                try {
                    const parsedUrl = new URL(pageUrl, window.location.origin);
                    const page = parsedUrl.searchParams.get('page');
                    if (page) {
                        params.set('page', page);
                    }
                } catch (e) {
                    // ignore URL parse error
                }
            } else {
                params.delete('page');
            }

            const query = params.toString();
            const url = "{{ route('admin.user-verification.index') }}" + (query ? '?' + query : '');

            fetch(url, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
                credentials: 'same-origin',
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
                        tableBody.innerHTML = data.data.rows;
                    }

                    if (typeof data.data.pagination === 'string') {
                        paginationContainer.innerHTML = '<div class="d-flex justify-content-end">' + data.data.pagination + '</div>';
                    }

                    attachPaginationHandlers();
                })
                .catch(() => {
                    if (typeof window.showNotification === 'function') {
                        window.showNotification('error', 'Error', 'Terjadi kesalahan saat memuat data verifikasi pengguna.');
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
                    submitFilters(this.href);
                });
            });
        }

        filterForm.addEventListener('submit', function (e) {
            e.preventDefault();
            submitFilters(null);
        });

        // Auto-submit saat filter status/role berubah
        const statusSelect = filterForm.querySelector('select[name="status"]');
        const roleSelect = filterForm.querySelector('select[name="role"]');

        if (statusSelect) {
            statusSelect.addEventListener('change', function () {
                submitFilters(null);
            });
        }

        if (roleSelect) {
            roleSelect.addEventListener('change', function () {
                submitFilters(null);
            });
        }

        attachPaginationHandlers();
    });
</script>
@endpush
