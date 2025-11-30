@extends('layouts.dashboard')

@section('title', 'Karyawan Manajer')

@php($activePage = 'Karyawan')
@php($userRole = auth()->user()?->role)
@php($isOwner = $userRole === \App\Models\User::ROLE_OWNER)

@section('content')
    <div class="container-fluid">
        <div class="summary-cards row mb-2">
            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Total Karyawan</h6>
                            <i class="fas fa-users text-primary"></i>
                        </div>
                        <h3 class="fw-bold mb-0" id="statsTotalKaryawan">
                            {{ number_format($statsKaryawan['total_karyawan'] ?? 0, 0, ',', '.') }}
                        </h3>
                        <small class="text-muted" id="statsCurrentDate">{{ $currentDate }}</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.1s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Aktif</h6>
                            <i class="fas fa-user-check text-success"></i>
                        </div>
                        <h3 class="fw-bold mb-0" id="statsKaryawanAktif">
                            {{ number_format($statsKaryawan['aktif'] ?? 0, 0, ',', '.') }}
                        </h3>
                        <small class="text-muted">Karyawan aktif</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.2s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Non-Aktif</h6>
                            <i class="fas fa-user-slash text-danger"></i>
                        </div>
                        <h3 class="fw-bold mb-0" id="statsKaryawanNonAktif">
                            {{ number_format($statsKaryawan['non_aktif'] ?? 0, 0, ',', '.') }}
                        </h3>
                        <small class="text-muted">Karyawan non-aktif</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3 animate__animated animate__fadeInRight" style="animation-delay: 0.3s;">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Jabatan</h6>
                            <i class="fas fa-id-card text-info"></i>
                        </div>
                        <h3 class="fw-bold mb-0" id="statsTotalJabatan">
                            {{ number_format($statsKaryawan['total_jabatan'] ?? 0, 0, ',', '.') }}
                        </h3>
                        @unless($isOwner)
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">Jenis jabatan</small>
                                <a href="{{ route('manajer.karyawan.jabatan') }}" class="btn btn-sm btn-outline-primary" title="Kelola Jabatan Karyawan">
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
                        <h5 class="mb-0"><i class="fas fa-users me-2"></i>Daftar Karyawan</h5>
                        @unless($isOwner)
                            <a href="{{ route('manajer.karyawan.create') }}" class="btn btn-success">
                                <i class="fas fa-plus-circle me-2"></i>Tambah Karyawan
                            </a>
                        @endunless
                    </div>

                    <div class="col-12">
                        <form id="karyawanSearchForm" method="GET" class="row g-2">
                            <div class="col-md-8 col-lg-9">
                                <div class="input-group position-relative">
                                    <input type="text" name="search" id="karyawanSearchInput"
                                           class="form-control border-primary rounded-pill"
                                           style="padding: 10px;"
                                           placeholder="Cari karyawan..."
                                           value="{{ $searchQuery }}">
                                    <button class="position-absolute end-0 top-50 translate-middle-y"
                                            style="margin-right: 45px; width: 35px; height: 35px; z-index: 10; padding: 2px; display: none; background: none; border: none; color: #6c757d; font-size: 16px;"
                                            type="button" id="karyawanClearSearchButton" title="Hapus pencarian">
                                        ×
                                    </button>
                                    <button class="btn btn-primary rounded-circle position-absolute end-0 top-50 translate-middle-y"
                                            style="margin-right: 5px; width: 35px; height: 35px; z-index: 10; padding: 2px;"
                                            type="submit" id="karyawanSearchButton">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-4 col-lg-3">
                                <select name="jabatan" id="jabatanFilter" class="form-select border-primary rounded-pill">
                                    <option value="">Semua Jabatan</option>
                                    @foreach ($jabatanList as $jabatan)
                                        <option value="{{ $jabatan->id_jabatan }}" @selected(($jabatanFilter ?? '') === $jabatan->id_jabatan)>
                                            {{ $jabatan->nama_jabatan }}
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
                            <th>No</th>
                            <th>Foto</th>
                            <th>Nama</th>
                            <th>Jabatan</th>
                            <th>Shift</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                        </thead>
                        <tbody id="karyawanTableBody">
                        @if($karyawanList->isEmpty())
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                    <p class="text-muted mb-0">Belum ada data karyawan.</p>
                                </td>
                            </tr>
                        @else
                            @foreach($karyawanList as $index => $karyawan)
                                <tr>
                                    <td>{{ $karyawanList->firstItem() + $index }}</td>
                                    <td>
                                        @if($karyawan->poto_profile)
                                            <img src="{{ $karyawan->foto_profil_url ?: asset('storage/foto_karyawan/' . $karyawan->poto_profile) }}" 
                                                 alt="{{ $karyawan->nama }}" 
                                                 class="rounded-circle" 
                                                 style="width: 40px; height: 40px; object-fit: cover;">
                                        @else
                                            <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center" 
                                                 style="width: 40px; height: 40px;">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>{{ $karyawan->nama }}</td>
                                    <td>{{ $karyawan->jabatan?->nama_jabatan ?? '-' }}</td>
                                    <td>
                                        @if($karyawan->shifts && $karyawan->shifts->count() > 0)
                                            @foreach($karyawan->shifts->take(2) as $shift)
                                                <span class="badge bg-primary me-1">{{ $shift->nama_shift }}</span>
                                            @endforeach
                                            @if($karyawan->shifts->count() > 2)
                                                <span class="badge bg-secondary">+{{ $karyawan->shifts->count() - 2 }}</span>
                                            @endif
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($karyawan->status_aktif)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-danger">Non-Aktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('manajer.karyawan.show', $karyawan->id_karyawan) }}" 
                                               class="btn btn-sm btn-outline-info" 
                                               title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('manajer.karyawan.edit', $karyawan->id_karyawan) }}" 
                                               class="btn btn-sm btn-outline-warning" 
                                               title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-danger btn-delete" 
                                                    data-id="{{ $karyawan->id_karyawan }}" 
                                                    data-nama="{{ $karyawan->nama }}" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#confirmDeleteModal" 
                                                    title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @endif
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="card-footer bg-white border-0 py-3" id="karyawanPaginationContainer">
                {{ $karyawanList->links('pagination::custom') }}
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 15px; overflow: hidden;">
                <div class="modal-header text-white position-relative" style="background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%); padding: 1.5rem;">
                    <div class="d-flex align-items-center">
                        <div class="p-2 rounded-circle me-3" style="background-color: rgba(255,255,255,0.2);">
                            <i class="fas fa-exclamation-triangle fs-5"></i>
                        </div>
                        <div>
                            <h5 class="modal-title mb-0" id="confirmDeleteModalLabel">Konfirmasi Hapus</h5>
                            <small class="opacity-75">Tindakan ini tidak dapat dibatalkan</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center" style="padding: 2rem; background-color: #fafbfc; max-height: 60vh; overflow-y: auto;">
                    <div class="p-4 rounded-circle d-inline-flex align-items-center justify-content-center mb-4" style="background-color: rgba(231, 76, 60, 0.1); width: 80px; height: 80px;">
                        <i class="fas fa-trash fs-1" style="color: #e74c3c;"></i>
                    </div>
                    <h6 class="mb-3" style="color: #2c3e50; font-weight: 600;">Apakah Anda yakin ingin menghapus data karyawan ini?</h6>

                    <div class="alert alert-light border mt-3 mb-3 text-start">
                        <div class="row">
                            <div class="col-4 fw-bold">ID:</div>
                            <div class="col-8" id="deleteIdDisplay"></div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-4 fw-bold">Nama:</div>
                            <div class="col-8" id="deleteNamaDisplay"></div>
                        </div>
                    </div>

                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="d-flex justify-content-center gap-2 mt-4">
                            <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-danger px-4">Hapus</button>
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
            const baseUrl = "{{ url('manajer/karyawan') }}";
            const tableBody = document.getElementById('karyawanTableBody');
            const paginationContainer = document.getElementById('karyawanPaginationContainer');
            const deleteForm = document.getElementById('deleteForm');
            const deleteIdDisplay = document.getElementById('deleteIdDisplay');
            const deleteNamaDisplay = document.getElementById('deleteNamaDisplay');
            const confirmDeleteModalEl = document.getElementById('confirmDeleteModal');
            const searchForm = document.getElementById('karyawanSearchForm');
            const searchInput = document.getElementById('karyawanSearchInput');
            const clearSearchButton = document.getElementById('karyawanClearSearchButton');
            const jabatanFilter = document.getElementById('jabatanFilter');

            const statsTotalKaryawan = document.getElementById('statsTotalKaryawan');
            const statsKaryawanAktif = document.getElementById('statsKaryawanAktif');
            const statsKaryawanNonAktif = document.getElementById('statsKaryawanNonAktif');
            const statsTotalJabatan = document.getElementById('statsTotalJabatan');
            const statsCurrentDate = document.getElementById('statsCurrentDate');

            let deleteModalInstance = null;
            if (confirmDeleteModalEl && window.bootstrap && bootstrap.Modal) {
                if (typeof bootstrap.Modal.getOrCreateInstance === 'function') {
                    deleteModalInstance = bootstrap.Modal.getOrCreateInstance(confirmDeleteModalEl);
                } else {
                    deleteModalInstance = new bootstrap.Modal(confirmDeleteModalEl);
                }
            }

            function formatNumberId(value) {
                const num = Number(value) || 0;
                if (window.Intl && Intl.NumberFormat) {
                    return new Intl.NumberFormat('id-ID').format(num);
                }
                return num.toString();
            }

            function updateStats(stats) {
                if (!stats) {
                    return;
                }

                if (statsTotalKaryawan && typeof stats.total_karyawan !== 'undefined') {
                    statsTotalKaryawan.textContent = formatNumberId(stats.total_karyawan);
                }
                if (statsKaryawanAktif && typeof stats.aktif !== 'undefined') {
                    statsKaryawanAktif.textContent = formatNumberId(stats.aktif);
                }
                if (statsKaryawanNonAktif && typeof stats.non_aktif !== 'undefined') {
                    statsKaryawanNonAktif.textContent = formatNumberId(stats.non_aktif);
                }
                if (statsTotalJabatan && typeof stats.total_jabatan !== 'undefined') {
                    statsTotalJabatan.textContent = formatNumberId(stats.total_jabatan);
                }
                if (statsCurrentDate && stats.current_date) {
                    statsCurrentDate.textContent = stats.current_date;
                }
            }

            function attachDeleteButtons() {
                document.querySelectorAll('.btn-delete').forEach(function (button) {
                    button.addEventListener('click', function () {
                        const id = this.dataset.id;
                        const nama = this.dataset.nama || '';

                        if (deleteForm) {
                            deleteForm.action = baseUrl + '/' + id;
                        }
                        if (deleteIdDisplay) {
                            deleteIdDisplay.textContent = id;
                        }
                        if (deleteNamaDisplay) {
                            deleteNamaDisplay.textContent = nama;
                        }
                    });
                });
            }

            function attachPaginationLinks() {
                document.querySelectorAll('.pagination-link').forEach(function (link) {
                    link.addEventListener('click', function (e) {
                        e.preventDefault();
                        reloadKaryawanList(this.href);
                    });
                });
            }

            function reloadKaryawanList(url) {
                if (!tableBody || !paginationContainer) {
                    return;
                }

                const targetUrl = url || window.location.href;

                fetch(targetUrl, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                }).then(function (response) {
                    console.log('Response status:', response.status);
                    
                    if (!response.ok) {
                        return response.text().then(function (text) {
                            console.log('Error response:', text);
                            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                        });
                    }
                    return response.json();
                }).then(function (json) {
                    console.log('JSON response:', json);
                    
                    if (!json || !json.success) {
                        const message = json?.message || 'Format respons tidak valid';
                        throw new Error(message);
                    }

                    if (!json.data) {
                        throw new Error('Data tidak ditemukan dalam respons');
                    }

                    // Update content immediately without loading state
                    if (json.data.rows) {
                        tableBody.innerHTML = json.data.rows;
                    }
                    if (json.data.pagination) {
                        paginationContainer.innerHTML = json.data.pagination;
                    }

                    if (json.data.stats) {
                        updateStats(json.data.stats);
                    }

                    // Re-attach event listeners
                    attachDeleteButtons();
                    attachPaginationLinks();
                }).catch(function (error) {
                    console.error('AJAX Error:', error);
                    
                    // Only show error state, not loading state
                    tableBody.innerHTML = `
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-exclamation-triangle fa-2x text-danger mb-2"></i>
                                <p class="text-danger mb-0">Gagal memuat data. Silakan coba lagi.</p>
                                <small class="text-muted">${error.message}</small>
                                <button class="btn btn-sm btn-outline-primary mt-2" onclick="reloadKaryawanList('${targetUrl}')">
                                    <i class="fas fa-redo me-1"></i>Coba Lagi
                                </button>
                            </td>
                        </tr>
                    `;
                    if (typeof window.showNotification === 'function') {
                        window.showNotification('error', 'Gagal', error.message || 'Gagal memuat ulang data karyawan.');
                    }
                });
            }

            // Handle search form submission
            if (searchForm) {
                searchForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const formData = new FormData(searchForm);
                    const params = new URLSearchParams(formData);
                    const url = baseUrl + '?' + params.toString();
                    reloadKaryawanList(url);
                });
            }

            // Handle jabatan filter change - auto search when changed
            if (jabatanFilter) {
                jabatanFilter.addEventListener('change', function () {
                    if (searchForm) {
                        searchForm.dispatchEvent(new Event('submit'));
                    }
                });
            }

            // Clear search functionality
            function updateClearButtonVisibility() {
                if (searchInput && clearSearchButton) {
                    if (searchInput.value.trim() !== '') {
                        clearSearchButton.style.display = 'block';
                    } else {
                        clearSearchButton.style.display = 'none';
                    }
                }
            }

            // Clear search button event listener - now triggers search
            if (clearSearchButton) {
                clearSearchButton.addEventListener('click', function () {
                    if (searchInput) {
                        searchInput.value = '';
                        updateClearButtonVisibility();
                        // Trigger search form submission after clearing
                        if (searchForm) {
                            searchForm.dispatchEvent(new Event('submit'));
                        }
                    }
                });
            }

            // Search input event listener - only update clear button visibility
            searchInput.addEventListener('input', function () {
                updateClearButtonVisibility();
            });

            // Initialize clear button visibility
            updateClearButtonVisibility();

            // Initial attachment of event listeners
            attachDeleteButtons();
            attachPaginationLinks();

            if (deleteForm) {
                deleteForm.addEventListener('submit', function (e) {
                    e.preventDefault();

                    const formData = new FormData(deleteForm);

                    fetch(deleteForm.action, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json',
                        },
                        body: formData,
                    }).then(function (response) {
                        return response.json().then(function (json) {
                            return { ok: response.ok, status: response.status, json: json };
                        });
                    }).then(function (result) {
                        const json = result.json || {};

                        if (!result.ok || !json.success) {
                            const message = json.message || 'Gagal menghapus data karyawan.';
                            if (typeof window.showNotification === 'function') {
                                window.showNotification('error', 'Gagal', message);
                            }
                            return;
                        }

                        if (deleteModalInstance) {
                            deleteModalInstance.hide();
                        } else if (confirmDeleteModalEl && window.bootstrap && bootstrap.Modal) {
                            const instance = bootstrap.Modal.getInstance(confirmDeleteModalEl);
                            if (instance) {
                                instance.hide();
                            }
                        }

                        if (typeof window.showNotification === 'function') {
                            window.showNotification('success', 'Berhasil', json.message || 'Data karyawan berhasil dihapus.');
                        }

                        reloadKaryawanList(window.location.href);
                    }).catch(function () {
                        if (typeof window.showNotification === 'function') {
                            window.showNotification('error', 'Gagal', 'Terjadi kesalahan saat menghapus data karyawan.');
                        }
                    });
                });
            }
        });
    </script>
@endpush
