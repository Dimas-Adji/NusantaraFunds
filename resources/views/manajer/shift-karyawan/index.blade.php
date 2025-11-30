@extends('layouts.dashboard')

@section('title', 'Shift Karyawan')

@php($activePage = 'Karyawan')
@php($userRole = auth()->user()?->role)
@php($isOwner = $userRole === \App\Models\User::ROLE_OWNER)
@php($hariOptions = ['senin','selasa','rabu','kamis','jumat','sabtu','minggu'])

@section('header_icon', 'fas fa-business-time')
@section('header_title', 'Shift Karyawan')
@section('header_subtitle', 'Kelola jadwal dan kombinasi hari kerja untuk setiap shift karyawan.')

@section('content')

    <div class="container-fluid">
        <div class="row mb-3 summary-cards">
            <div class="col-xl-4 col-lg-4 col-md-6 col-12 mb-3 animate__animated animate__fadeInRight">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Total Shift (Digabung)</h6>
                            <i class="fas fa-business-time text-primary"></i>
                        </div>
                        <h3 class="fw-bold mb-0" id="shiftTotalGrouped">{{ $totalGroupedShifts ?? 0 }}</h3>
                        <small class="text-muted">Berdasarkan kombinasi nama & jam</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-4 col-md-6 col-12 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.1s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Total Kombinasi Hari Shift</h6>
                            <i class="fas fa-calendar-alt text-success"></i>
                        </div>
                        <h3 class="fw-bold mb-0" id="shiftTotalRows">{{ $totalShiftRows ?? 0 }}</h3>
                        <small class="text-muted">Jumlah shift x hari yang terdaftar</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-lg-4 col-md-6 col-12 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.2s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Total Relasi ke Karyawan</h6>
                            <i class="fas fa-users text-warning"></i>
                        </div>
                        <h3 class="fw-bold mb-0" id="shiftTotalKaryawanLinked">{{ $totalKaryawanLinked ?? 0 }}</h3>
                        <small class="text-muted">Total penugasan shift ke karyawan</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm animate__animated animate__fadeIn" style="animation-delay: 0.3s;">
            <div class="card-header bg-white py-3">
                <div class="row align-items-center g-3">
                    <div class="col-12 d-flex justify-content-between align-items-center mb-2 mb-md-0">
                        <h5 class="mb-0">
                            <i class="fas fa-list me-2"></i>Daftar Shift
                        </h5>
                        @unless($isOwner)
                            <a href="{{ route('manajer.shift-karyawan.create') }}" class="btn btn-success">
                                <i class="fas fa-plus-circle me-2"></i>Tambah Shift
                            </a>
                        @endunless
                    </div>

                    <div class="col-12">
                        <form id="shiftSearchForm" method="GET" class="row g-2">
                            <div class="col-md-8 col-lg-9">
                                <div class="input-group position-relative">
                                    <input type="text" name="search" id="shiftSearchInput"
                                           class="form-control border-primary rounded-pill"
                                           style="padding: 10px;"
                                           placeholder="Cari shift (nama / keterangan / hari)..."
                                           value="{{ $search ?? '' }}">
                                    <button class="position-absolute end-0 top-50 translate-middle-y"
                                            style="margin-right: 45px; width: 35px; height: 35px; z-index: 15; padding: 2px; display: none; background: none; border: none; color: #6c757d; font-size: 18px; font-weight: bold; cursor: pointer; border-radius: 50%;"
                                            type="button" id="shiftClearSearchButton" title="Hapus pencarian">
                                        ×
                                    </button>
                                    <button class="btn btn-primary rounded-circle position-absolute end-0 top-50 translate-middle-y"
                                            style="margin-right: 5px; width: 35px; height: 35px; z-index: 10; padding: 2px;"
                                            type="submit" id="shiftSearchButton">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-4 col-lg-3">
                                <select name="hari" id="hariFilter" class="form-select border-primary rounded-pill">
                                    <option value="">Semua Hari</option>
                                    @foreach($hariOptions as $hari)
                                        <option value="{{ $hari }}" @selected(($hariFilter ?? '') === $hari)>
                                            {{ ucfirst($hari) }}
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
                    <table class="table align-middle">
                        <thead>
                        <tr>
                            <th style="width: 60px;">No</th>
                            <th>Nama Shift</th>
                            <th>Hari</th>
                            <th>Jam</th>
                            <th>Keterangan</th>
                            <th>Karyawan</th>
                            <th style="width: 110px;" class="text-center">Aksi</th>
                        </tr>
                        </thead>
                        <tbody id="shiftTableBody">
                        @include('manajer.shift-karyawan.partials.table-rows')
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
            console.log('DOM Loaded - Initializing shift search functionality');
            
            var tableBody = document.getElementById('shiftTableBody');
            var totalGroupedEl = document.getElementById('shiftTotalGrouped');
            var totalRowsEl = document.getElementById('shiftTotalRows');
            var totalKaryawanEl = document.getElementById('shiftTotalKaryawanLinked');
            var headerTotalEl = document.getElementById('shiftHeaderTotal');

            // Search and filter functionality
            const searchForm = document.getElementById('shiftSearchForm');
            const searchInput = document.getElementById('shiftSearchInput');
            const clearSearchButton = document.getElementById('shiftClearSearchButton');
            const hariFilter = document.getElementById('hariFilter');

            console.log('Elements found:', {
                searchForm: !!searchForm,
                searchInput: !!searchInput,
                clearSearchButton: !!clearSearchButton,
                hariFilter: !!hariFilter
            });

            function updateShiftStats(stats) {
                if (!stats) {
                    return;
                }

                if (typeof stats.total_grouped_shifts !== 'undefined' && totalGroupedEl) {
                    totalGroupedEl.textContent = stats.total_grouped_shifts;
                }
                if (typeof stats.total_shift_rows !== 'undefined' && totalRowsEl) {
                    totalRowsEl.textContent = stats.total_shift_rows;
                }
                if (typeof stats.total_karyawan_linked !== 'undefined' && totalKaryawanEl) {
                    totalKaryawanEl.textContent = stats.total_karyawan_linked;
                }
                if (headerTotalEl && typeof stats.total_grouped_shifts !== 'undefined') {
                    headerTotalEl.textContent = stats.total_grouped_shifts;
                }
            }

            // Function to submit filters
            function submitShiftFilters() {
                console.log('submitShiftFilters called');
                if (!searchForm) {
                    console.log('Search form not found');
                    return;
                }

                const formData = new FormData(searchForm);
                const params = new URLSearchParams(formData);
                const url = "{{ url('manajer/shift-karyawan') }}" + '?' + params.toString();
                console.log('Loading URL:', url);
                reloadShiftList(url);
            }

            // Function to reload shift list via AJAX
            function reloadShiftList(url) {
                console.log('reloadShiftList called with URL:', url);
                if (!tableBody) {
                    console.log('Table body not found');
                    return;
                }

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
                        console.log('Response data:', data);
                        if (!data || !data.success || !data.data) {
                            return;
                        }

                        // Update table body
                        if (tableBody && data.data.rows) {
                            tableBody.innerHTML = data.data.rows;
                        }

                        // Update stats
                        if (data.data.stats) {
                            updateShiftStats(data.data.stats);
                        }

                        // Re-bind event handlers
                        bindShiftHandlers();
                    })
                    .catch((error) => {
                        console.error('Error loading shift data:', error);
                        window.showNotification('error', 'Gagal', 'Gagal memuat ulang data shift.');
                    });
            }

            // Handle search form submission - hanya untuk Enter atau klik button search
            if (searchForm) {
                searchForm.addEventListener('submit', function (e) {
                    console.log('Search form submit event triggered');
                    e.preventDefault();
                    e.stopPropagation();
                    submitShiftFilters();
                    return false;
                });
            } else {
                console.log('Search form not found during event binding');
            }

            // Handle hari filter change - auto search langsung ketika dipilih
            if (hariFilter) {
                hariFilter.addEventListener('change', function () {
                    console.log('Hari filter changed');
                    submitShiftFilters();
                });
            }

            // Clear search functionality
            function updateClearButtonVisibility() {
                console.log('updateClearButtonVisibility called');
                if (searchInput && clearSearchButton) {
                    const hasValue = searchInput.value.trim() !== '';
                    console.log('Search input value:', searchInput.value, 'Has value:', hasValue);
                    
                    if (hasValue) {
                        clearSearchButton.style.display = 'block';
                        clearSearchButton.style.visibility = 'visible';
                        clearSearchButton.style.opacity = '1';
                    } else {
                        clearSearchButton.style.display = 'none';
                        clearSearchButton.style.visibility = 'hidden';
                        clearSearchButton.style.opacity = '0';
                    }
                }
            }

            // Clear search button event listener - reset search dan trigger submit
            if (clearSearchButton) {
                clearSearchButton.addEventListener('click', function (e) {
                    console.log('Clear search button clicked');
                    e.preventDefault();
                    e.stopPropagation();
                    if (searchInput) {
                        searchInput.value = '';
                        updateClearButtonVisibility();
                        // Trigger search setelah clear
                        submitShiftFilters();
                    }
                    return false;
                });
            }

            // Search input event listener - hanya update clear button visibility
            if (searchInput) {
                searchInput.addEventListener('input', function () {
                    console.log('Search input changed:', searchInput.value);
                    updateClearButtonVisibility();
                });

                // Also listen for keyup to catch all changes
                searchInput.addEventListener('keyup', function () {
                    console.log('Search input keyup:', searchInput.value);
                    updateClearButtonVisibility();
                });
            }

            // Initialize clear button visibility
            console.log('Initializing clear button visibility');
            updateClearButtonVisibility();

            function bindShiftHandlers() {
                var editForms = document.querySelectorAll('.form-edit-shift');
                var deleteForms = document.querySelectorAll('.form-delete-shift');

                Array.prototype.forEach.call(editForms, function (form) {
                    if (form.dataset.bound === '1') {
                        return;
                    }
                    form.dataset.bound = '1';

                    form.addEventListener('submit', function (e) {
                        if (form.dataset.confirmed === 'true') {
                            return;
                        }

                        e.preventDefault();

                        var nama = (form.querySelector('input[name="nama_shift"]')?.value || '').trim() || '-';
                        var hariSelect = form.querySelector('select[name="hari"]');
                        var hariText = '-';
                        if (hariSelect && hariSelect.selectedIndex >= 0) {
                            var opt = hariSelect.options[hariSelect.selectedIndex];
                            hariText = (opt && opt.text ? opt.text : '').trim() || '-';
                        }
                        var jamMasuk = (form.querySelector('input[name="jam_masuk"]')?.value || '').trim() || '-';
                        var jamKeluar = (form.querySelector('input[name="jam_keluar"]')?.value || '').trim() || '-';
                        var keterangan = (form.querySelector('textarea[name="keterangan_shift"]')?.value || '').trim() || '-';

                        var messageLines = [
                            'Apakah Anda yakin ingin menyimpan perubahan shift berikut?',
                            '',
                            'Nama Shift : ' + nama,
                            'Hari       : ' + hariText,
                            'Jam        : ' + jamMasuk + ' - ' + jamKeluar,
                            'Keterangan : ' + keterangan,
                        ];

                        var doSubmit = function () {
                            form.dataset.confirmed = 'true';
                            form.submit();
                        };

                        if (typeof window.showConfirm === 'function') {
                            window.showConfirm({
                                type: 'update',
                                title: 'Konfirmasi Edit Shift',
                                message: messageLines.join('\n'),
                                confirmLabel: 'Simpan',
                                onConfirm: doSubmit,
                            });
                        } else {
                            if (confirm(messageLines.join('\n'))) {
                                doSubmit();
                            }
                        }
                    });
                });

                Array.prototype.forEach.call(deleteForms, function (form) {
                    if (form.dataset.bound === '1') {
                        return;
                    }
                    form.dataset.bound = '1';

                    form.addEventListener('submit', function (e) {
                        if (form.dataset.confirmed === 'true') {
                            return;
                        }

                        e.preventDefault();

                        var nama = (form.getAttribute('data-nama') || '').trim() || '-';
                        var hari = (form.getAttribute('data-hari') || '').trim() || '-';
                        var jamMasuk = (form.getAttribute('data-jam-masuk') || '').trim() || '-';
                        var jamKeluar = (form.getAttribute('data-jam-keluar') || '').trim() || '-';

                        var messageLines = [
                            'Shift berikut akan dihapus dan tidak dapat dikembalikan.',
                            '',
                            'Nama Shift : ' + nama,
                            'Hari       : ' + hari,
                            'Jam        : ' + jamMasuk + ' - ' + jamKeluar,
                            '',
                            'Lanjutkan hapus?',
                        ];

                        var doDelete = function () {
                            var formData = new FormData(form);
                            var csrfEl = document.querySelector('meta[name="csrf-token"]');
                            var csrfToken = csrfEl ? csrfEl.getAttribute('content') : '';

                            fetch(form.action, {
                                method: 'POST',
                                headers: Object.assign({
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Accept': 'application/json',
                                }, csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {}),
                                body: formData,
                            }).then(function (response) {
                                return response.json().then(function (json) {
                                    return { ok: response.ok, status: response.status, json: json };
                                });
                            }).then(function (result) {
                                var json = result.json || {};

                                if (result.ok && json && json.success) {
                                    // Hapus baris dari tabel segera agar perubahan langsung terlihat
                                    var row = form.closest('tr');
                                    if (row && row.parentNode) {
                                        row.parentNode.removeChild(row);
                                    }

                                    if (typeof window.showNotification === 'function') {
                                        window.showNotification('success', 'Sukses', json.message || 'Shift karyawan berhasil dihapus.');
                                    }

                                    // Sinkronkan ulang data dan statistik dari server (tanpa refresh halaman)
                                    reloadShiftList(window.location.href);
                                } else {
                                    var message = (json && json.message) ? json.message : 'Terjadi kesalahan saat menghapus shift.';
                                    if (typeof window.showNotification === 'function') {
                                        window.showNotification('error', 'Error', message);
                                    }
                                }
                            }).catch(function () {
                                if (typeof window.showNotification === 'function') {
                                    window.showNotification('error', 'Error', 'Terjadi kesalahan saat menghapus shift.');
                                }
                            });
                        };

                        if (typeof window.showConfirm === 'function') {
                            window.showConfirm({
                                type: 'delete',
                                title: 'Konfirmasi Hapus Shift',
                                message: messageLines.join('\n'),
                                confirmLabel: 'Hapus',
                                onConfirm: doDelete,
                            });
                        } else {
                            if (confirm(messageLines.join('\n'))) {
                                doDelete();
                            }
                        }
                    });
                });
            }

            bindShiftHandlers();
        });
    </script>
@endpush
