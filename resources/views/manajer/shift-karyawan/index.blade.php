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
            <div class="col-xl-4 col-lg-4 col-md-6 col-12 mb-3">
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

            <div class="col-xl-4 col-lg-4 col-md-6 col-12 mb-3">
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

            <div class="col-xl-4 col-lg-4 col-md-6 col-12 mb-3">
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

        <div class="card border-0 shadow-sm">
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
                        <form method="GET" class="row g-2">
                            <div class="col-md-8 col-lg-9">
                                <div class="input-group position-relative">
                                    <input type="text" name="search"
                                           class="form-control border-primary rounded-pill"
                                           style="padding: 10px;"
                                           placeholder="Cari shift (nama / keterangan)..."
                                           value="{{ $search ?? '' }}">
                                    <button class="btn btn-primary rounded-circle position-absolute end-0 top-50 translate-middle-y"
                                            style="margin-right: 5px; width: 35px; height: 35px; z-index: 10; padding: 2px;"
                                            type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-4 col-lg-3">
                                <select name="hari" class="form-select border-primary rounded-pill">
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
            var tableBody = document.getElementById('shiftTableBody');
            var totalGroupedEl = document.getElementById('shiftTotalGrouped');
            var totalRowsEl = document.getElementById('shiftTotalRows');
            var totalKaryawanEl = document.getElementById('shiftTotalKaryawanLinked');
            var headerTotalEl = document.getElementById('shiftHeaderTotal');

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

            function reloadShiftList(url) {
                if (!tableBody) {
                    return;
                }

                var targetUrl = url || window.location.href;

                fetch(targetUrl, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                }).then(function (response) {
                    return response.json().then(function (json) {
                        return { ok: response.ok, status: response.status, json: json };
                    });
                }).then(function (result) {
                    var json = result.json || {};
                    if (!result.ok || !json.success || !json.data) {
                        return;
                    }

                    if (typeof json.data.rows === 'string') {
                        tableBody.innerHTML = json.data.rows;
                    }

                    if (json.data.stats) {
                        updateShiftStats(json.data.stats);
                    }

                    bindShiftHandlers();
                }).catch(function () {
                    if (typeof window.showNotification === 'function') {
                        window.showNotification('error', 'Error', 'Terjadi kesalahan saat memuat data shift.');
                    }
                });
            }

            bindShiftHandlers();
        });
    </script>
@endpush
