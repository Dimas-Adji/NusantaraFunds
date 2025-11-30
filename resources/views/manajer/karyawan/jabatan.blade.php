@extends('layouts.dashboard')

@section('title', 'Kelola Jabatan Karyawan')

@php($activePage = 'Karyawan')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-id-card me-2"></i>Kelola Jabatan Karyawan
                </h4>
                <a href="{{ route('manajer.karyawan') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Karyawan
                </a>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title mb-3"><i class="fas fa-plus-circle me-2 text-success"></i>Tambah Jabatan</h5>
                        <form id="formTambahJabatan" method="POST" action="{{ route('manajer.karyawan.jabatan.store') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="namaJabatan" class="form-label fw-semibold" style="color: #2c3e50;">
                                    Nama Jabatan *
                                </label>
                                <input type="text" class="form-control border-0 shadow-sm" id="namaJabatan" name="nama_jabatan" required
                                       style="padding: 0.75rem; background-color: #ffffff; border-radius: 8px;"
                                       placeholder="Contoh: Kasir, Manajer, Koki" value="{{ old('nama_jabatan') }}">
                            </div>
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label for="gajiPokokDasar" class="form-label fw-semibold small" style="color: #2c3e50;">
                                        Gaji Pokok Dasar
                                    </label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text border-0 fw-bold" style="background-color: #27ae60; color: white;">Rp</span>
                                        <input type="number" class="form-control border-0 shadow-sm" id="gajiPokokDasar" name="gaji_pokok_dasar" min="0"
                                               placeholder="0" value="{{ old('gaji_pokok_dasar', 0) }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label for="tunjanganDasar" class="form-label fw-semibold small" style="color: #2c3e50;">
                                        Tunjangan Dasar
                                    </label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text border-0 fw-bold" style="background-color: #f39c12; color: white;">Rp</span>
                                        <input type="number" class="form-control border-0 shadow-sm" id="tunjanganDasar" name="tunjangan_dasar" min="0"
                                               placeholder="0" value="{{ old('tunjangan_dasar', 0) }}">
                                    </div>
                                </div>
                            </div>
                            <div class="row g-2 mt-2 align-items-end">
                                <div class="col-md-4">
                                    <label for="periodeKenaikan" class="form-label fw-semibold small" style="color: #2c3e50;">
                                        Periode Kenaikan (bulan)
                                    </label>
                                    <input type="number" class="form-control border-0 shadow-sm" id="periodeKenaikan" name="periode_kenaikan_bulan" min="1"
                                           placeholder="Contoh: 24" value="{{ old('periode_kenaikan_bulan') }}">
                                </div>
                                <div class="col-md-4">
                                    <label for="persentaseKenaikan" class="form-label fw-semibold small" style="color: #2c3e50;">
                                        Persentase Kenaikan (%)
                                    </label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" step="0.01" class="form-control border-0 shadow-sm" id="persentaseKenaikan" name="persentase_kenaikan" min="0"
                                               placeholder="Contoh: 5" value="{{ old('persentase_kenaikan') }}">
                                        <span class="input-group-text border-0 fw-bold" style="background-color: #3498db; color: white;">%</span>
                                    </div>
                                </div>
                                <div class="col-md-4 text-end mt-3 mt-md-0">
                                    <button type="submit" class="btn text-white border-0 shadow-sm px-4 py-2 mb-1"
                                            style="background: linear-gradient(135deg, #27ae60 0%, #1e8449 100%); border-radius: 8px; font-weight: 500;">
                                        <i class="fas fa-save me-2"></i>Simpan
                                    </button>
                                </div>
                            </div>
                        </form>

                        <hr class="my-4">

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title mb-0"><i class="fas fa-list me-2"></i>Daftar Jabatan</h5>
                            <span class="badge bg-primary-subtle text-primary fw-semibold">Total: {{ $jabatanList->count() }}</span>
                        </div>

                        @if ($jabatanList->isEmpty())
                            <div class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted mb-0">Belum ada jabatan yang terdaftar.</p>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table align-middle">
                                    <thead>
                                    <tr>
                                        <th style="width: 60px;">No</th>
                                        <th>Nama Jabatan</th>
                                        <th style="width: 120px;" class="text-center">Aksi</th>
                                    </tr>
                                    </thead>
                                    <tbody id="jabatanTableBody">
                                    @foreach ($jabatanList as $jabatan)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <form method="POST" action="{{ route('manajer.karyawan.jabatan.update', $jabatan) }}" class="jabatan-update-form">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="row g-2">
                                                        <div class="col-12">
                                                            <label class="form-label fw-semibold small mb-1" style="color: #2c3e50;">Nama Jabatan</label>
                                                            <input type="text" name="nama_jabatan" class="form-control form-control-sm" value="{{ $jabatan->nama_jabatan }}">
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="row g-2">
                                                                <div class="col-sm-6">
                                                                    <label class="form-label small mb-1">Gaji Dasar</label>
                                                                    <div class="input-group input-group-sm">
                                                                        <span class="input-group-text border-0 fw-bold" style="background-color: #27ae60; color: white;">Rp</span>
                                                                        <input type="number" name="gaji_pokok_dasar" class="form-control" min="0"
                                                                               value="{{ $jabatan->gaji_pokok_dasar ?? 0 }}">
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-6">
                                                                    <label class="form-label small mb-1">Tunjangan</label>
                                                                    <div class="input-group input-group-sm">
                                                                        <span class="input-group-text border-0 fw-bold" style="background-color: #f39c12; color: white;">Rp</span>
                                                                        <input type="number" name="tunjangan_dasar" class="form-control" min="0"
                                                                               value="{{ $jabatan->tunjangan_dasar ?? 0 }}">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row g-2 mt-1 align-items-end">
                                                                <div class="col-sm-6 col-md-4">
                                                                    <label class="form-label small mb-1">Periode (bln)</label>
                                                                    <input type="number" name="periode_kenaikan_bulan" class="form-control form-control-sm" min="1"
                                                                           value="{{ $jabatan->periode_kenaikan_bulan }}">
                                                                </div>
                                                                <div class="col-sm-6 col-md-4">
                                                                    <label class="form-label small mb-1">Kenaikan (%)</label>
                                                                    <div class="input-group input-group-sm">
                                                                        <input type="number" step="0.01" name="persentase_kenaikan" class="form-control" min="0"
                                                                               value="{{ $jabatan->persentase_kenaikan ?? 0 }}">
                                                                        <span class="input-group-text border-0 fw-bold" style="background-color: #3498db; color: white;">%</span>
                                                                    </div>
                                                                </div>
                                                                <div class="col-sm-12 col-md-4 text-end mt-2 mt-md-0">
                                                                    <button type="submit" class="btn btn-sm btn-primary">
                                                                        <i class="fas fa-save"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </td>
                                            <td class="text-center">
                                                <form method="POST" action="{{ route('manajer.karyawan.jabatan.destroy', $jabatan) }}" class="form-delete-jabatan">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" @if($jabatan->karyawan_count > 0) disabled @endif>
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="card-footer bg-white border-0 py-3">
                {{ $jabatanList->links('pagination::custom') }}
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const createForm = document.getElementById('formTambahJabatan');
            const tableBody = document.getElementById('jabatanTableBody');
            const totalBadge = document.querySelector('.badge.bg-primary-subtle.text-primary');

            const csrfTokenEl = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = csrfTokenEl ? csrfTokenEl.getAttribute('content') : '';

            function reindexRows() {
                if (!tableBody) {
                    return;
                }
                const rows = tableBody.querySelectorAll('tr');
                rows.forEach(function (row, index) {
                    const firstCell = row.querySelector('td');
                    if (firstCell) {
                        firstCell.textContent = index + 1;
                    }
                });
            }

            function updateTotalBadge(total) {
                if (totalBadge && typeof total !== 'undefined') {
                    totalBadge.textContent = 'Total: ' + total;
                }
            }

            function setupUpdateForm(form) {
                if (!form || form.dataset.ajaxBound === 'true') {
                    return;
                }
                form.dataset.ajaxBound = 'true';

                const textInput = form.querySelector('input[name="nama_jabatan"]');
                const submitBtn = form.querySelector('button[type="submit"]');
                const inputs = Array.from(form.querySelectorAll('input[name]'));
                let initialValues = inputs.map(function (el) { return (el.value || '').trim(); });
                let hasChanges = false;

                function checkChanges() {
                    const currentValues = inputs.map(function (el) { return (el.value || '').trim(); });
                    hasChanges = currentValues.some(function (val, idx) { return val !== initialValues[idx]; });
                    if (submitBtn) {
                        submitBtn.disabled = !hasChanges;
                    }
                }

                inputs.forEach(function (el) {
                    el.addEventListener('input', checkChanges);
                    el.addEventListener('change', checkChanges);
                });

                checkChanges();

                form.addEventListener('submit', function (e) {
                    if (!hasChanges) {
                        e.preventDefault();
                        if (typeof window.showNotification === 'function') {
                            window.showNotification('error', 'Tidak ada Perubahan', 'Tidak ada perubahan pada nama jabatan. Silakan ubah nama jabatan terlebih dahulu sebelum menyimpan.');
                        }
                        return;
                    }

                    e.preventDefault();

                    const formData = new FormData(form);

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
                            }
                            return { ok: response.ok, status: response.status, data };
                        })
                        .then(({ ok, status, data }) => {
                            if (ok && data && data.success) {
                                if (data.meta && typeof data.meta.total_jabatan !== 'undefined') {
                                    updateTotalBadge(data.meta.total_jabatan);
                                }

                                initialValues = inputs.map(function (el) { return (el.value || '').trim(); });
                                checkChanges();

                                if (typeof window.showNotification === 'function') {
                                    window.showNotification('success', 'Sukses', data.message || 'Jabatan berhasil diperbarui.');
                                }
                            } else {
                                let message = (data && data.message) ? data.message : 'Terjadi kesalahan saat menyimpan jabatan.';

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
                            if (typeof window.showNotification === 'function') {
                                window.showNotification('error', 'Error', 'Terjadi kesalahan saat menyimpan jabatan.');
                            }
                        });
                });
            }

            function setupDeleteForm(form) {
                if (!form || form.dataset.ajaxBound === 'true') {
                    return;
                }
                form.dataset.ajaxBound = 'true';

                form.addEventListener('submit', function (e) {
                    const disabledButton = form.querySelector('button[disabled]');
                    if (disabledButton) {
                        return;
                    }

                    e.preventDefault();

                    const performDelete = function () {
                        const formData = new FormData(form);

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
                                }
                                return { ok: response.ok, status: response.status, data };
                            })
                            .then(({ ok, data }) => {
                                if (ok && data && data.success) {
                                    const row = form.closest('tr');
                                    if (row && tableBody) {
                                        row.remove();
                                        reindexRows();
                                    }

                                    if (data.meta && typeof data.meta.total_jabatan !== 'undefined') {
                                        updateTotalBadge(data.meta.total_jabatan);
                                    }

                                    if (typeof window.showNotification === 'function') {
                                        window.showNotification('success', 'Sukses', data.message || 'Jabatan berhasil dihapus.');
                                    }
                                } else {
                                    const message = (data && data.message) ? data.message : 'Terjadi kesalahan saat menghapus jabatan.';
                                    if (typeof window.showNotification === 'function') {
                                        window.showNotification('error', 'Error', message);
                                    }
                                }
                            })
                            .catch(() => {
                                if (typeof window.showNotification === 'function') {
                                    window.showNotification('error', 'Error', 'Terjadi kesalahan saat menghapus jabatan.');
                                }
                            });
                    };

                    if (typeof window.showConfirm === 'function') {
                        window.showConfirm({
                            type: 'delete',
                            title: 'Konfirmasi Hapus Jabatan',
                            message: 'Jabatan ini akan dihapus dan tidak dapat dikembalikan. Lanjutkan?',
                            confirmLabel: 'Hapus',
                            onConfirm: performDelete,
                        });
                    } else {
                        if (confirm('Hapus jabatan ini?')) {
                            performDelete();
                        }
                    }
                });
            }

            if (createForm) {
                createForm.addEventListener('submit', function (e) {
                    e.preventDefault();

                    const formData = new FormData(createForm);
                    const submitBtn = createForm.querySelector('button[type="submit"]');
                    if (submitBtn) {
                        submitBtn.disabled = true;
                    }

                    fetch(createForm.action, {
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
                        .then(({ ok, status, data }) => {
                            if (submitBtn) {
                                submitBtn.disabled = false;
                            }

                            if (ok && data && data.success && data.data) {
                                if (tableBody) {
                                    const newRow = document.createElement('tr');
                                    const baseUrl = createForm.action.replace(/\/$/, '');
                                    const id = data.data.id_jabatan;
                                    const updateUrl = baseUrl + '/' + encodeURIComponent(id);
                                    const deleteUrl = updateUrl;

                                    newRow.innerHTML = `
                                        <td></td>
                                        <td>
                                            <form method="POST" action="${updateUrl}" class="jabatan-update-form">
                                                <input type="hidden" name="_method" value="PUT">
                                                <div class="row g-2">
                                                    <div class="col-12">
                                                        <label class="form-label fw-semibold small mb-1" style="color: #2c3e50;">Nama Jabatan</label>
                                                        <input type="text" name="nama_jabatan" class="form-control form-control-sm" value="${data.data.nama_jabatan}">
                                                    </div>
                                                    <div class="col-sm-6 col-md-3">
                                                        <label class="form-label small mb-1">Gaji Dasar</label>
                                                        <div class="input-group input-group-sm">
                                                            <span class="input-group-text border-0 fw-bold" style="background-color: #27ae60; color: white;">Rp</span>
                                                            <input type="number" name="gaji_pokok_dasar" class="form-control" min="0"
                                                                   value="${data.data.gaji_pokok_dasar ?? 0}">
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 col-md-3">
                                                        <label class="form-label small mb-1">Tunjangan</label>
                                                        <div class="input-group input-group-sm">
                                                            <span class="input-group-text border-0 fw-bold" style="background-color: #f39c12; color: white;">Rp</span>
                                                            <input type="number" name="tunjangan_dasar" class="form-control" min="0"
                                                                   value="${data.data.tunjangan_dasar ?? 0}">
                                                        </div>
                                                    </div>
                                                    <div class="col-sm-6 col-md-3">
                                                        <label class="form-label small mb-1">Periode (bln)</label>
                                                        <input type="number" name="periode_kenaikan_bulan" class="form-control form-control-sm" min="1"
                                                               value="${data.data.periode_kenaikan_bulan ?? ''}">
                                                    </div>
                                                    <div class="col-sm-6 col-md-3">
                                                        <label class="form-label small mb-1">Kenaikan (%)</label>
                                                        <div class="input-group input-group-sm">
                                                            <input type="number" step="0.01" name="persentase_kenaikan" class="form-control" min="0"
                                                                   value="${data.data.persentase_kenaikan ?? 0}">
                                                            <span class="input-group-text border-0 fw-bold" style="background-color: #3498db; color: white;">%</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mt-2 text-end">
                                                    <button type="submit" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-save"></i>
                                                    </button>
                                                </div>
                                            </form>
                                        </td>
                                        <td class="text-center">
                                            <form method="POST" action="${deleteUrl}" class="form-delete-jabatan">
                                                <input type="hidden" name="_method" value="DELETE">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    `;

                                    tableBody.appendChild(newRow);
                                    reindexRows();

                                    const updateForm = newRow.querySelector('.jabatan-update-form');
                                    const deleteForm = newRow.querySelector('.form-delete-jabatan');
                                    setupUpdateForm(updateForm);
                                    setupDeleteForm(deleteForm);
                                }

                                if (data.meta && typeof data.meta.total_jabatan !== 'undefined') {
                                    updateTotalBadge(data.meta.total_jabatan);
                                }

                                createForm.reset();

                                const namaField = document.getElementById('namaJabatan');
                                if (namaField) {
                                    namaField.focus();
                                }

                                if (typeof window.showNotification === 'function') {
                                    window.showNotification('success', 'Sukses', data.message || 'Jabatan berhasil ditambahkan.');
                                }
                            } else {
                                let message = (data && data.message) ? data.message : 'Terjadi kesalahan saat menyimpan jabatan.';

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
                            if (submitBtn) {
                                submitBtn.disabled = false;
                            }
                            if (typeof window.showNotification === 'function') {
                                window.showNotification('error', 'Error', 'Terjadi kesalahan saat menyimpan jabatan.');
                            }
                        });
                });
            }

            document.querySelectorAll('.jabatan-update-form').forEach(setupUpdateForm);
            document.querySelectorAll('.form-delete-jabatan').forEach(setupDeleteForm);
        });
    </script>
@endpush
