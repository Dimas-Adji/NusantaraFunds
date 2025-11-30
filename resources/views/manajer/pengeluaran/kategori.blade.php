@extends('layouts.dashboard')

@section('title', 'Kelola Kategori Pengeluaran')

@php($activePage = 'Pengeluaran')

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

        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-tags me-2"></i>Kelola Kategori Pengeluaran
                </h4>
                <a href="{{ route('manajer.pengeluaran') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Pengeluaran
                </a>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title mb-3"><i class="fas fa-plus-circle me-2 text-success"></i>Tambah Kategori</h5>
                        <form id="formTambahKategori" method="POST" action="{{ route('manajer.pengeluaran.kategori.store') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="namaKategori" class="form-label fw-semibold" style="color: #2c3e50;">
                                    Nama Kategori *
                                </label>
                                <input type="text" class="form-control border-0 shadow-sm" id="namaKategori" name="nama_kategori" required
                                       style="padding: 0.75rem; background-color: #ffffff; border-radius: 8px;"
                                       placeholder="Contoh: Bahan baku, Operasional" value="{{ old('nama_kategori') }}">
                            </div>
                            <div class="d-flex justify-content-end mb-3">
                                <button type="submit" class="btn text-white border-0 shadow-sm px-4 py-2"
                                        style="background: linear-gradient(135deg, #27ae60 0%, #1e8449 100%); border-radius: 8px; font-weight: 500;">
                                    <i class="fas fa-save me-2"></i>Simpan
                                </button>
                            </div>
                        </form>

                        <hr class="my-4">

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="card-title mb-0"><i class="fas fa-list me-2"></i>Daftar Kategori</h5>
                            <span class="badge bg-primary-subtle text-primary fw-semibold" id="kategoriTotalBadge">Total: {{ $categories->count() }}</span>
                        </div>

                        @if ($categories->isEmpty())
                            <div class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted mb-0">Belum ada kategori pengeluaran.</p>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table align-middle">
                                    <thead>
                                    <tr>
                                        <th style="width: 60px;">No</th>
                                        <th>Nama Kategori</th>
                                        <th style="width: 120px;" class="text-center">Aksi</th>
                                    </tr>
                                    </thead>
                                    <tbody id="kategoriTableBody">
                                    @foreach ($categories as $category)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <form method="POST" action="{{ route('manajer.pengeluaran.kategori.update', $category) }}" class="kategori-update-form">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="input-group input-group-sm">
                                                        <input type="text" name="nama_kategori" class="form-control" value="{{ $category->nama_kategori }}">
                                                        <button type="submit" class="btn btn-primary">
                                                            <i class="fas fa-save"></i>
                                                        </button>
                                                    </div>
                                                </form>
                                            </td>
                                            <td class="text-center">
                                                <form method="POST" action="{{ route('manajer.pengeluaran.kategori.destroy', $category) }}" class="d-inline form-delete-kategori">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" @if($category->pengeluaran_count > 0) disabled @endif>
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
                {{ $categories->links('pagination::custom') }}
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const createForm = document.getElementById('formTambahKategori');
                const tableBody = document.getElementById('kategoriTableBody');
                const totalBadge = document.getElementById('kategoriTotalBadge');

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

                    const textInput = form.querySelector('input[name="nama_kategori"]');
                    const submitBtn = form.querySelector('button[type="submit"]');
                    let initialValue = textInput ? textInput.value : '';
                    let hasChanges = false;

                    function checkChanges() {
                        const current = textInput ? textInput.value : '';
                        hasChanges = current.trim() !== initialValue.trim();
                        if (submitBtn) {
                            submitBtn.disabled = !hasChanges;
                        }
                    }

                    if (textInput) {
                        textInput.addEventListener('input', checkChanges);
                        textInput.addEventListener('change', checkChanges);
                    }

                    checkChanges();

                    form.addEventListener('submit', function (e) {
                        if (!hasChanges) {
                            e.preventDefault();
                            if (typeof window.showNotification === 'function') {
                                window.showNotification('error', 'Tidak ada Perubahan', 'Tidak ada perubahan pada nama kategori. Silakan ubah nama kategori terlebih dahulu sebelum menyimpan.');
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
                                    // ignore JSON parse error
                                }
                                return { ok: response.ok, status: response.status, data };
                            })
                            .then(({ ok, status, data }) => {
                                if (ok && data && data.success) {
                                    if (data.meta && typeof data.meta.total_categories !== 'undefined') {
                                        updateTotalBadge(data.meta.total_categories);
                                    }

                                    if (textInput) {
                                        initialValue = textInput.value;
                                        checkChanges();
                                    }

                                    if (typeof window.showNotification === 'function') {
                                        window.showNotification('success', 'Sukses', data.message || 'Kategori pengeluaran berhasil diperbarui.');
                                    }
                                } else {
                                    let message = (data && data.message) ? data.message : 'Terjadi kesalahan saat menyimpan kategori.';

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
                                    window.showNotification('error', 'Error', 'Terjadi kesalahan saat menyimpan kategori.');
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
                            // Jika tombol disabled (kategori masih dipakai), biarkan server handle pesan error standar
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
                                        // ignore JSON parse error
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

                                        if (data.meta && typeof data.meta.total_categories !== 'undefined') {
                                            updateTotalBadge(data.meta.total_categories);
                                        }

                                        if (typeof window.showNotification === 'function') {
                                            window.showNotification('success', 'Sukses', data.message || 'Kategori pengeluaran berhasil dihapus.');
                                        }
                                    } else {
                                        const message = (data && data.message) ? data.message : 'Terjadi kesalahan saat menghapus kategori.';
                                        if (typeof window.showNotification === 'function') {
                                            window.showNotification('error', 'Error', message);
                                        }
                                    }
                                })
                                .catch(() => {
                                    if (typeof window.showNotification === 'function') {
                                        window.showNotification('error', 'Error', 'Terjadi kesalahan saat menghapus kategori.');
                                    }
                                });
                        };

                        if (typeof window.showConfirm === 'function') {
                            window.showConfirm({
                                type: 'delete',
                                title: 'Konfirmasi Hapus Kategori',
                                message: 'Kategori ini akan dihapus dan tidak dapat dikembalikan. Lanjutkan?',
                                confirmLabel: 'Hapus',
                                onConfirm: performDelete,
                            });
                        } else {
                            if (confirm('Hapus kategori ini?')) {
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
                                    // ignore JSON parse error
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
                                        const id = data.data.id_kategori;
                                        const updateUrl = baseUrl + '/' + encodeURIComponent(id);
                                        const deleteUrl = updateUrl;

                                        newRow.innerHTML = `
                                            <td></td>
                                            <td>
                                                <form method="POST" action="${updateUrl}" class="kategori-update-form">
                                                    <input type="hidden" name="_method" value="PUT">
                                                    <div class="input-group input-group-sm">
                                                        <input type="text" name="nama_kategori" class="form-control" value="${data.data.nama_kategori}">
                                                        <button type="submit" class="btn btn-primary">
                                                            <i class="fas fa-save"></i>
                                                        </button>
                                                    </div>
                                                </form>
                                            </td>
                                            <td class="text-center">
                                                <form method="POST" action="${deleteUrl}" class="d-inline form-delete-kategori">
                                                    <input type="hidden" name="_method" value="DELETE">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        `;

                                        tableBody.appendChild(newRow);
                                        reindexRows();

                                        const updateForm = newRow.querySelector('.kategori-update-form');
                                        const deleteForm = newRow.querySelector('.form-delete-kategori');
                                        setupUpdateForm(updateForm);
                                        setupDeleteForm(deleteForm);
                                    }

                                    if (data.meta && typeof data.meta.total_categories !== 'undefined') {
                                        updateTotalBadge(data.meta.total_categories);
                                    }

                                    createForm.reset();

                                    const namaField = document.getElementById('namaKategori');
                                    if (namaField) {
                                        namaField.focus();
                                    }

                                    if (typeof window.showNotification === 'function') {
                                        window.showNotification('success', 'Sukses', data.message || 'Kategori pengeluaran berhasil ditambahkan.');
                                    }
                                } else {
                                    let message = (data && data.message) ? data.message : 'Terjadi kesalahan saat menyimpan kategori.';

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
                                    window.showNotification('error', 'Error', 'Terjadi kesalahan saat menyimpan kategori.');
                                }
                            });
                    });
                }

                document.querySelectorAll('.kategori-update-form').forEach(setupUpdateForm);
                document.querySelectorAll('.form-delete-kategori').forEach(setupDeleteForm);
            });
        </script>
    @endpush
@endsection
