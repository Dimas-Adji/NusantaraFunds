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
            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3">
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

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3">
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

        <div class="card border-0 shadow-sm mb-4">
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
                        <form id="searchForm" method="GET" class="row g-2">
                            <input type="hidden" name="period" id="periodInput" value="{{ $period ?? '' }}">

                            <div class="col-md-5 col-lg-6">
                                <div class="input-group position-relative">
                                    <input type="text" name="search" id="searchInput"
                                           class="form-control border-primary rounded-pill"
                                           style="padding: 10px;"
                                           placeholder="Cari pemakaian bahan..."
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
                            <th class="text-end">Total Pemakaian</th>
                            <th>Keterangan</th>
                            <th>Input Oleh</th>
                            <th class="text-nowrap">Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($pemakaianList ?? [] as $pemakaian)
                            <tr>
                                <td>{{ $loop->iteration + (($pemakaianList->currentPage() - 1) * $pemakaianList->perPage()) }}</td>
                                <td>{{ optional($pemakaian->tanggal)->locale('id')->translatedFormat('d M Y') ?? '-' }}</td>
                                <td class="text-end">{{ $pemakaian->item_count ?? 0 }} bahan</td>
                                <td class="text-end fw-semibold">{{ number_format($pemakaian->total_jumlah_transaksi ?? 0, 2, ',', '.') }}</td>
                                <td>{{ $pemakaian->keterangan ?? '-' }}</td>
                                <td>
                                    @if($pemakaian->manajerInput)
                                        <small class="text-muted">{{ $pemakaian->manajerInput->full_name }}</small>
                                    @else
                                        <small class="text-muted">-</small>
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    <a href="{{ $isOwner ? route('owner.pemakaian-bahan.show', $pemakaian) : route('manajer.pemakaian-bahan.show', $pemakaian) }}" class="btn btn-sm btn-outline-info" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @unless($isOwner)
                                        <form method="POST" action="{{ route('manajer.pemakaian-bahan.destroy', $pemakaian) }}" class="d-inline form-delete-pemakaian">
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
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="fas fa-balance-scale-right fa-3x text-muted mb-3"></i>
                                    <p class="mb-0">Belum ada data pemakaian.</p>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if(isset($pemakaianList))
                <div class="card-footer bg-white border-0">
                    <div class="d-flex justify-content-end">
                        {{ $pemakaianList->links() }}
                    </div>
                </div>
            @endif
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
        });
    </script>
@endpush
