@extends('layouts.dashboard')

@section('title', 'Pembelian Bahan Manajer')

@php($activePage = 'Pembelian Bahan')
@php($userRole = auth()->user()?->role)
@php($isOwner = $userRole === \App\Models\User::ROLE_OWNER)

@section('content')
    <div class="container-fluid">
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

        <div class="row mb-2 summary-cards">
            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Total Hari Ini</h6>
                            <i class="fas fa-money-bill-wave text-success"></i>
                        </div>
                        <h3 class="fw-bold mb-0">
                            <span>Rp {{ number_format($statsHarian->total_harian ?? 0, 0, ',', '.') }}</span>
                        </h3>
                        <small class="text-muted">{{ $currentDate ?? '' }}</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3">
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

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Rata-rata</h6>
                            <i class="fas fa-calculator text-warning"></i>
                        </div>
                        <h3 class="fw-bold mb-0">
                            <span>Rp {{ number_format($statsHarian->rata_transaksi ?? 0, 0, ',', '.') }}</span>
                        </h3>
                        <small class="text-muted">Per transaksi</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Bahan Aktif</h6>
                            <i class="fas fa-boxes text-info"></i>
                        </div>
                        <h3 class="fw-bold mb-0">{{ $bahanCount ?? 0 }}</h3>
                        <small class="text-muted">Jenis bahan terdaftar</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <div class="row align-items-center g-2">
                    <div class="col-12 d-flex justify-content-between align-items-center mb-2 mb-md-0">
                        <h5 class="mb-0"><i class="fas fa-history me-2"></i>Riwayat Pembelian Bahan</h5>
                        @unless($isOwner)
                            <a href="{{ route('manajer.pembelian-bahan.create') }}" class="btn btn-success">
                                <i class="fas fa-plus-circle me-1"></i> Input Pembelian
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
                                           placeholder="Cari pembelian bahan..."
                                           value="{{ $search ?? '' }}">
                                    <button class="btn btn-primary rounded-circle position-absolute end-0 top-50 translate-middle-y"
                                            style="margin-right: 5px; width: 35px; height: 35px; z-index: 10; padding: 2px;"
                                            type="submit" id="searchButton">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-3 col-lg-3">
                                <select name="bahan_filter" id="bahanFilter" class="form-select border-primary rounded-pill">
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
                                                   id="filterStartDate" value="{{ $startDate ?? '' }}">
                                        </div>
                                        <div class="mb-3">
                                            <label for="filterEndDate" class="form-label text-muted small">Sampai Tanggal:</label>
                                            <input type="date" name="end_date" class="form-control form-control-sm border-primary"
                                                   id="filterEndDate" value="{{ $endDate ?? '' }}">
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
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th class="text-end">Jumlah Item</th>
                            <th class="text-end">Total Transaksi</th>
                            <th>Keterangan</th>
                            <th>Input Oleh</th>
                            <th class="text-nowrap">Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($pembelianList ?? [] as $pembelian)
                            <tr>
                                <td>{{ $loop->iteration + (($pembelianList->currentPage() - 1) * $pembelianList->perPage()) }}</td>
                                <td>{{ optional($pembelian->tanggal_pembelian)->locale('id')->translatedFormat('d M Y') ?? '-' }}</td>
                                <td class="text-end">{{ $pembelian->item_count ?? 0 }} bahan</td>
                                <td class="text-end fw-semibold">Rp {{ number_format($pembelian->total_harga_transaksi ?? 0, 2, ',', '.') }}</td>
                                <td>{{ $pembelian->keterangan ?? '-' }}</td>
                                <td>
                                    @if($pembelian->manajerInput)
                                        <small class="text-muted">{{ $pembelian->manajerInput->full_name }}</small>
                                    @else
                                        <small class="text-muted">-</small>
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    <a href="{{ $isOwner ? route('owner.pembelian-bahan.show', $pembelian) : route('manajer.pembelian-bahan.show', $pembelian) }}" class="btn btn-sm btn-outline-info" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @unless($isOwner)
                                        <a href="{{ route('manajer.pembelian-bahan.edit', $pembelian) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('manajer.pembelian-bahan.destroy', $pembelian) }}" class="d-inline form-delete-pembelian">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endunless
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="fas fa-cart-plus fa-3x text-muted mb-3"></i>
                                    <p class="text-muted mb-0">Belum ada data pembelian.</p>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if(isset($pembelianList))
                <div class="card-footer bg-white border-0">
                    <div class="d-flex justify-content-end">
                        {{ $pembelianList->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const deleteForms = document.querySelectorAll('.form-delete-pembelian');

            deleteForms.forEach(function (formEl) {
                if (formEl.dataset.ajaxBound === 'true') {
                    return;
                }

                formEl.dataset.ajaxBound = 'true';

                formEl.addEventListener('submit', function (e) {
                    e.preventDefault();

                    const row = formEl.closest('tr');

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
                                        const tableBody = row.parentElement;
                                        row.remove();

                                        if (tableBody && !tableBody.querySelector('tr')) {
                                            tableBody.innerHTML = `
                                                <tr>
                                                    <td colspan="7" class="text-center py-4">
                                                        <i class="fas fa-cart-plus fa-3x text-muted mb-3"></i>
                                                        <p class="text-muted mb-0">Belum ada data pembelian.</p>
                                                    </td>
                                                </tr>
                                            `;
                                        }
                                    }

                                    if (typeof window.showNotification === 'function') {
                                        window.showNotification('success', 'Sukses', data.message || 'Transaksi pembelian berhasil dihapus.');
                                    }
                                } else {
                                    const message = (data && data.message) ? data.message : 'Terjadi kesalahan saat menghapus transaksi pembelian.';
                                    if (typeof window.showNotification === 'function') {
                                        window.showNotification('error', 'Error', message);
                                    }
                                }
                            })
                            .catch(() => {
                                if (typeof window.showNotification === 'function') {
                                    window.showNotification('error', 'Error', 'Terjadi kesalahan saat menghapus transaksi pembelian.');
                                }
                            });
                    };

                    const message = 'Transaksi pembelian ini dan pengeluaran yang tercatat di laporan keuangan akan dihapus. Lanjutkan?';

                    if (typeof window.showConfirm === 'function') {
                        window.showConfirm({
                            type: 'delete',
                            title: 'Konfirmasi Hapus Transaksi Pembelian',
                            message: message,
                            confirmLabel: 'Hapus',
                            onConfirm: performDelete,
                        });
                    } else if (confirm(message)) {
                        performDelete();
                    }
                });
            });
        });
    </script>
@endpush
@endsection
