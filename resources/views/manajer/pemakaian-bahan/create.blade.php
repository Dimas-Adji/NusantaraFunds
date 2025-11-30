@extends('layouts.dashboard')

@section('title', 'Input Pemakaian Bahan')

@php
    $activePage = 'Stok Bahan';
@endphp

@push('styles')
<style>
    .stock-warning {
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0% { opacity: 1; }
        50% { opacity: 0.7; }
        100% { opacity: 1; }
    }
    
    .jumlah-input.is-invalid {
        border-color: #dc3545;
        box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
    }
    
    .stock-info.text-danger {
        animation: pulse 2s infinite;
    }
    
    .table tbody tr:hover {
        background-color: rgba(0, 0, 0, 0.075);
    }
    
    .table tbody tr.table-success:hover {
        background-color: rgba(25, 135, 84, 0.1);
    }
</style>
@endpush

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-minus-circle me-2"></i>Input Pemakaian Bahan Baku
                </h4>
                <a href="{{ route('manajer.pemakaian-bahan') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Riwayat Pemakaian
                </a>
            </div>
        </div>

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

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

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form id="pemakaianBahanForm" method="POST" action="{{ route('manajer.pemakaian-bahan.store') }}">
                    @csrf

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="tanggal_pemakaian" class="form-label fw-semibold">Tanggal Pemakaian *</label>
                            <input type="date" name="tanggal_pemakaian" id="tanggal_pemakaian" class="form-control" required
                                   value="{{ old('tanggal_pemakaian', now()->toDateString()) }}">
                        </div>

                        <div class="col-md-8">
                            <label for="global_keterangan" class="form-label fw-semibold">Keterangan Umum</label>
                            <input type="text" name="global_keterangan" id="global_keterangan" class="form-control"
                                   placeholder="Misal: Pemakaian untuk produksi hari ini" value="{{ old('global_keterangan') }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="input-group position-relative">
                                <input type="text" id="searchBahan"
                                       class="form-control border-primary rounded-pill"
                                       style="padding: 10px;"
                                       placeholder="Cari bahan...">
                                <button class="position-absolute end-0 top-50 translate-middle-y"
                                        style="margin-right: 45px; width: 35px; height: 35px; z-index: 10; padding: 2px; display: none; background: none; border: none; color: #6c757d; font-size: 16px;"
                                        type="button" id="clearSearchButton" title="Hapus pencarian">
                                    ×
                                </button>
                                <button class="btn btn-primary rounded-circle position-absolute end-0 top-50 translate-middle-y"
                                        style="margin-right: 5px; width: 35px; height: 35px; z-index: 10; padding: 2px;"
                                        type="button" id="searchButton">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                            <div class="small text-muted mt-1">
                                <span id="searchInfo"></span>
                            </div>
                        </div>
                        <div class="col-md-6 d-flex align-items-end justify-content-end">
                            <div class="small text-muted">
                                Gunakan tombol <i class="fas fa-plus"></i> untuk memilih bahan. Baris yang dipilih akan naik ke atas.
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive" style="max-height: 450px; overflow-y: auto;">
                        <table class="table table-hover align-middle" id="pemakaianTable">
                            <thead>
                            <tr>
                                <th style="width: 40px;">No</th>
                                <th>Bahan</th>
                                <th style="width: 150px;" class="text-end">Jumlah Digunakan</th>
                                <th>Keterangan</th>
                                <th style="width: 80px;" class="text-center">Pilih</th>
                            </tr>
                            </thead>
                            <tbody id="bahanTableBody">
                            @php
                                $oldBahan = old('bahan_id', []);
                                $oldJumlah = old('jumlah', []);
                                $oldKet = old('keterangan', []);
                            @endphp

                            @foreach($bahanList as $index => $bahan)
                                @php
                                    $initialJumlah = null;
                                    $initialKet = null;

                                    if (!empty($oldBahan)) {
                                        foreach ($oldBahan as $i => $oldId) {
                                            if ($oldId === $bahan->id_bahan) {
                                                $initialJumlah = $oldJumlah[$i] ?? null;
                                                $initialKet = $oldKet[$i] ?? null;
                                                break;
                                            }
                                        }
                                    }
                                @endphp
                                <tr class="bahan-row"
                                    data-bahan-id="{{ $bahan->id_bahan }}"
                                    data-original-index="{{ $index + 1 }}"
                                    @if($initialJumlah !== null)
                                        data-initial-selected="1"
                                    @endif
                                    data-initial-jumlah="{{ $initialJumlah ?? '' }}">
                                    <td class="row-index">{{ $index + 1 }}</td>
                                    <td class="bahan-name">
                                        {{ $bahan->nama_bahan }} ({{ strtoupper($bahan->satuan) }})
                                        <br><small class="stock-info text-muted">Stok: <span class="stock-amount">{{ $bahan->stok ?? 0 }}</span> {{ strtoupper($bahan->satuan) }}</small>
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" min="0"
                                               class="form-control form-control-sm text-end jumlah-input"
                                               placeholder="0"
                                               data-stock-available="{{ $bahan->stok ?? 0 }}"
                                               data-satuan="{{ $bahan->satuan }}"
                                               value="{{ $initialJumlah ?? '' }}">
                                        <div class="invalid-feedback">
                                            Jumlah melebihi stok tersedia
                                        </div>
                                    </td>
                                    <td>
                                        <input type="text"
                                               class="form-control form-control-sm keterangan-input"
                                               placeholder="Keterangan per baris (opsional)"
                                               value="{{ $initialKet ?? '' }}">
                                    </td>
                                    <td class="text-center">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-primary btn-toggle-bahan"
                                                data-bahan-id="{{ $bahan->id_bahan }}">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                        <input type="hidden"
                                               class="bahan-id-input"
                                               value="{{ $bahan->id_bahan }}">
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <div class="small text-muted">
                            Gunakan tombol <i class="fas fa-plus"></i> untuk memilih bahan. Baris yang dipilih akan naik ke atas.
                        </div>
                        <div class="fw-semibold">
                            Total Bahan Dipilih: <span id="selectedCountText">0</span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-1"></i>Simpan Pemakaian
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const table = document.getElementById('pemakaianTable');
                const tableBody = document.getElementById('bahanTableBody');
                const selectedCountEl = document.getElementById('selectedCountText');
                const searchInput = document.getElementById('searchBahan');
                const clearSearchButton = document.getElementById('clearSearchButton');
                const searchButton = document.getElementById('searchButton');
                const searchInfo = document.getElementById('searchInfo');
                const form = document.getElementById('pemakaianBahanForm');

                if (!table || !tableBody) {
                    return;
                }

                const bahanState = new Map();
                let selectionCounter = 0;
                let selectedCount = 0;

                // Search functionality
                function filterBahan(searchTerm) {
                    const rows = tableBody.querySelectorAll('tr.bahan-row');
                    const term = searchTerm.toLowerCase().trim();
                    let visibleCount = 0;
                    let totalCount = 0;
                    
                    rows.forEach(function(row) {
                        const bahanName = row.querySelector('.bahan-name');
                        if (bahanName) {
                            const text = bahanName.textContent.toLowerCase();
                            const matches = text.includes(term);
                            row.style.display = matches ? '' : 'none';
                            totalCount++;
                            if (matches) visibleCount++;
                        }
                    });

                    // Update search info
                    if (searchInfo) {
                        if (term) {
                            searchInfo.textContent = `Menampilkan ${visibleCount} dari ${totalCount} bahan`;
                            searchInfo.className = 'text-primary fw-semibold';
                        } else {
                            searchInfo.textContent = '';
                        }
                    }

                    // Update clear button visibility
                    updateClearButtonVisibility();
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

                if (searchInput) {
                    searchInput.addEventListener('input', function(e) {
                        updateClearButtonVisibility();
                    });

                    searchInput.addEventListener('keydown', function(e) {
                        if (e.key === 'Enter') {
                            e.preventDefault();
                            filterBahan(searchInput.value);
                        } else if (e.key === 'Escape') {
                            searchInput.value = '';
                            filterBahan('');
                            searchInput.blur();
                        }
                    });

                    // Set initial visibility
                    updateClearButtonVisibility();
                }

                if (clearSearchButton) {
                    clearSearchButton.addEventListener('click', function() {
                        if (searchInput) {
                            searchInput.value = '';
                            filterBahan('');
                            searchInput.focus();
                        }
                    });
                }

                if (searchButton) {
                    searchButton.addEventListener('click', function() {
                        filterBahan(searchInput.value);
                    });
                }

                function getState(bahanId) {
                    if (!bahanState.has(bahanId)) {
                        bahanState.set(bahanId, {
                            selected: false,
                            jumlah: 0,
                            selectedAt: 0,
                        });
                    }
                    return bahanState.get(bahanId);
                }

                function updateRowView(row, state, preserveFocus = false) {
                    const btn = row.querySelector('.btn-toggle-bahan');
                    const jumlahInput = row.querySelector('.jumlah-input');
                    const ketInput = row.querySelector('.keterangan-input');
                    const hiddenIdInput = row.querySelector('.bahan-id-input');

                    if (btn) {
                        if (state.selected) {
                            btn.classList.remove('btn-outline-primary');
                            btn.classList.add('btn-success');
                            btn.innerHTML = '<i class="fas fa-check"></i>';
                        } else {
                            btn.classList.remove('btn-success');
                            btn.classList.add('btn-outline-primary');
                            btn.innerHTML = '<i class="fas fa-plus"></i>';
                        }
                    }

                    if (state.selected) {
                        row.classList.add('table-success');
                    } else {
                        row.classList.remove('table-success');
                    }

                    // Simpan elemen yang sedang fokus sebelum mengubah disabled state
                    const activeElement = preserveFocus ? document.activeElement : null;
                    const isJumlahFocused = activeElement === jumlahInput;
                    const isKetFocused = activeElement === ketInput;

                    if (jumlahInput && !isJumlahFocused) {
                        jumlahInput.disabled = !state.selected;
                    }

                    if (ketInput && !isKetFocused) {
                        ketInput.disabled = !state.selected;
                    }

                    const validForSubmit = state.selected && state.jumlah > 0;

                    if (hiddenIdInput) {
                        if (validForSubmit) {
                            hiddenIdInput.name = 'bahan_id[]';
                        } else {
                            hiddenIdInput.removeAttribute('name');
                        }
                    }

                    if (jumlahInput) {
                        if (validForSubmit) {
                            jumlahInput.name = 'jumlah[]';
                        } else {
                            jumlahInput.removeAttribute('name');
                        }
                    }

                    if (ketInput) {
                        if (validForSubmit) {
                            ketInput.name = 'keterangan[]';
                        } else {
                            ketInput.removeAttribute('name');
                        }
                    }
                }

                function updateSelectedCount() {
                    selectedCount = 0;
                    bahanState.forEach(function (state) {
                        if (state.selected && state.jumlah > 0) {
                            selectedCount++;
                        }
                    });

                    if (selectedCountEl) {
                        selectedCountEl.textContent = selectedCount;
                    }
                }

                function updateRowNumbers() {
                    const rows = tableBody.querySelectorAll('tr.bahan-row');
                    rows.forEach(function (row, index) {
                        const cell = row.querySelector('.row-index');
                        if (cell) {
                            cell.textContent = index + 1;
                        }
                    });
                }

                function reorderRows() {
                    const rows = Array.from(tableBody.querySelectorAll('tr.bahan-row'));
                    
                    // Separate visible and hidden rows
                    const visibleRows = rows.filter(row => row.style.display !== 'none');
                    const hiddenRows = rows.filter(row => row.style.display === 'none');

                    // Sort only visible rows
                    visibleRows.sort(function (a, b) {
                        const idA = a.dataset.bahanId || '';
                        const idB = b.dataset.bahanId || '';
                        const stateA = bahanState.get(idA) || { selected: false, selectedAt: 0 };
                        const stateB = bahanState.get(idB) || { selected: false, selectedAt: 0 };

                        const selA = stateA.selected;
                        const selB = stateB.selected;

                        if (selA && !selB) {
                            return -1;
                        }
                        if (!selA && selB) {
                            return 1;
                        }

                        if (selA && selB) {
                            const sa = stateA.selectedAt || 0;
                            const sb = stateB.selectedAt || 0;
                            return sb - sa; // yang terbaru di atas
                        }

                        const idxA = parseInt(a.dataset.originalIndex || '0', 10) || 0;
                        const idxB = parseInt(b.dataset.originalIndex || '0', 10) || 0;
                        return idxA - idxB;
                    });

                    // Clear table body and re-append rows in correct order
                    tableBody.innerHTML = '';
                    
                    // Append visible rows first (sorted)
                    visibleRows.forEach(function (row) {
                        tableBody.appendChild(row);
                    });
                    
                    // Append hidden rows last (maintain original order)
                    hiddenRows.forEach(function (row) {
                        tableBody.appendChild(row);
                    });

                    updateRowNumbers();
                }

                function validateStock(row, jumlah) {
                    const stockAvailable = parseFloat(row.querySelector('.jumlah-input').dataset.stockAvailable || '0');
                    const satuan = row.querySelector('.jumlah-input').dataset.satuan || '';
                    
                    if (jumlah > stockAvailable) {
                        // Update visual indicator
                        const stockInfo = row.querySelector('.stock-info');
                        const stockAmount = row.querySelector('.stock-amount');
                        
                        if (stockInfo) {
                            stockInfo.classList.remove('text-muted');
                            stockInfo.classList.add('text-danger', 'fw-semibold');
                        }
                        
                        if (stockAmount) {
                            stockAmount.classList.add('text-danger');
                        }
                        
                        // Add invalid class to input
                        const jumlahInput = row.querySelector('.jumlah-input');
                        if (jumlahInput) {
                            jumlahInput.classList.add('is-invalid');
                        }
                        
                        return {
                            valid: false,
                            message: `Jumlah melebihi stok tersedia (${stockAvailable} ${satuan})`
                        };
                    } else {
                        // Reset visual indicator
                        const stockInfo = row.querySelector('.stock-info');
                        const stockAmount = row.querySelector('.stock-amount');
                        
                        if (stockInfo) {
                            stockInfo.classList.remove('text-danger', 'fw-semibold');
                            stockInfo.classList.add('text-muted');
                        }
                        
                        if (stockAmount) {
                            stockAmount.classList.remove('text-danger');
                        }
                        
                        // Remove invalid class from input
                        const jumlahInput = row.querySelector('.jumlah-input');
                        if (jumlahInput) {
                            jumlahInput.classList.remove('is-invalid');
                        }
                        
                        return { valid: true };
                    }
                }

                function updateStateFromRow(row, skipValidation = false) {
                    const bahanId = row.dataset.bahanId;
                    if (!bahanId) {
                        return;
                    }

                    const jumlahInput = row.querySelector('.jumlah-input');

                    const jumlah = parseFloat(jumlahInput?.value || '0') || 0;

                    const state = getState(bahanId);
                    state.jumlah = jumlah;

                    // Hanya validasi dan hapus selection jika skipValidation = false (saat blur/submit)
                    if (!skipValidation && state.selected) {
                        const jumlahValue = jumlahInput?.value?.trim() || '';
                        
                        // Hapus selection hanya jika input benar-benar kosong
                        if (jumlahValue === '') {
                            state.selected = false;
                            state.selectedAt = 0;
                        }
                    }

                    // Gunakan preserveFocus=true saat skipValidation=true (saat input aktif)
                    updateRowView(row, state, skipValidation);
                    
                    // Hanya reorder saat tidak sedang input aktif
                    if (!skipValidation) {
                        reorderRows();
                    }
                    updateSelectedCount();
                }

                function toggleSelection(row) {
                    const bahanId = row.dataset.bahanId;
                    if (!bahanId) {
                        return;
                    }

                    const state = getState(bahanId);
                    const currentlySelected = state.selected;

                    if (currentlySelected) {
                        state.selected = false;
                        state.selectedAt = 0;
                    } else {
                        const jumlahInput = row.querySelector('.jumlah-input');
                        if (jumlahInput) {
                            const currentJumlah = parseFloat(jumlahInput.value || '0') || 0;
                            if (currentJumlah <= 0) {
                                jumlahInput.value = '1';
                                state.jumlah = 1;
                            }
                        }

                        if (!state.selectedAt) {
                            state.selectedAt = ++selectionCounter;
                        }
                        state.selected = true;
                    }

                    updateRowView(row, state, false);
                    reorderRows();
                    updateSelectedCount();
                }

                tableBody.querySelectorAll('tr.bahan-row').forEach(function (row) {
                    const bahanId = row.dataset.bahanId;
                    if (!bahanId) {
                        return;
                    }

                    const state = getState(bahanId);

                    const jumlahInput = row.querySelector('.jumlah-input');
                    const ketInput = row.querySelector('.keterangan-input');
                    const btnToggle = row.querySelector('.btn-toggle-bahan');

                    if (jumlahInput) {
                        jumlahInput.addEventListener('input', function (e) {
                            // Validasi stok real-time saat input
                            const jumlah = parseFloat(e.target.value || '0') || 0;
                            validateStock(row, jumlah);
                            
                            // Saat input, skip validation agar tidak kehilangan selection
                            updateStateFromRow(row, true);
                        });

                        // Tambahkan event listener untuk blur validation
                        jumlahInput.addEventListener('blur', function (e) {
                            // Validasi saat input kehilangan fokus
                            updateStateFromRow(row, false);
                        });

                        // Pastikan input tidak kehilangan fokus saat sedang aktif
                        jumlahInput.addEventListener('focus', function (e) {
                            // Biarkan input tetap fokus
                            e.target.select();
                        });
                    }

                    if (ketInput) {
                        ketInput.addEventListener('input', function () {
                            const st = getState(bahanId);
                            // Saat input keterangan, preserve focus juga
                            updateRowView(row, st, true);
                        });
                    }

                    if (btnToggle) {
                        btnToggle.addEventListener('click', function () {
                            toggleSelection(row);
                        });
                    }

                    const initialSelected = row.dataset.initialSelected === '1';
                    const initialJumlah = parseFloat(row.dataset.initialJumlah || '0') || 0;

                    if (initialSelected && initialJumlah > 0) {
                        state.selected = true;
                        state.jumlah = initialJumlah;
                        state.selectedAt = ++selectionCounter;

                        if (jumlahInput && !jumlahInput.value) {
                            jumlahInput.value = initialJumlah;
                        }
                    } else {
                        state.selected = false;
                        state.jumlah = parseFloat(jumlahInput?.value || '0') || 0;
                        state.selectedAt = 0;
                    }

                    updateRowView(row, state, false);
                });

                reorderRows();
                updateSelectedCount();

                if (form) {
                    form.addEventListener('submit', function (e) {
                        if (form.dataset.submitting === '1') {
                            return;
                        }

                        // Bersihkan state yang tidak valid sebelum validasi submit
                        bahanState.forEach(function (state, bahanId) {
                            if (state.selected) {
                                const row = tableBody.querySelector(`tr[data-bahan-id="${bahanId}"]`);
                                if (row) {
                                    // Gunakan updateStateFromRow dengan skipValidation=false untuk validasi yang tepat
                                    updateStateFromRow(row, false);
                                }
                            }
                        });

                        // Reorder rows setelah pembersihan
                        reorderRows();

                        // Validasi stok untuk semua bahan yang dipilih
                        let insufficientStockItems = [];
                        bahanState.forEach(function (state, bahanId) {
                            if (state.selected && state.jumlah > 0) {
                                const row = tableBody.querySelector(`tr[data-bahan-id="${bahanId}"]`);
                                if (row) {
                                    const validation = validateStock(row, state.jumlah);
                                    if (!validation.valid) {
                                        insufficientStockItems.push({
                                            bahanId: bahanId,
                                            message: validation.message
                                        });
                                    }
                                }
                            }
                        });

                        if (insufficientStockItems.length > 0) {
                            e.preventDefault();
                            let errorMessage = 'Stok tidak mencukupi untuk beberapa bahan:<br>';
                            insufficientStockItems.forEach(function (item) {
                                errorMessage += `- ${item.message}<br>`;
                            });
                            
                            if (typeof window.showNotification === 'function') {
                                window.showNotification('error', 'Stok Tidak Mencukupi', errorMessage);
                            } else {
                                alert(errorMessage);
                            }
                            return;
                        }

                        let hasSelected = false;
                        bahanState.forEach(function (state) {
                            if (state.selected && state.jumlah > 0) {
                                hasSelected = true;
                            }
                        });

                        if (!hasSelected) {
                            e.preventDefault();
                            if (typeof window.showNotification === 'function') {
                                window.showNotification('warning', 'Tidak ada bahan dipilih', 'Pilih minimal satu bahan dengan jumlah sebelum menyimpan.');
                            } else {
                                alert('Pilih minimal satu bahan dengan jumlah sebelum menyimpan.');
                            }
                            return;
                        }

                        e.preventDefault();

                        const performSubmit = function () {
                            form.dataset.submitting = '1';
                            form.submit();
                        };

                        if (typeof window.showConfirm === 'function') {
                            window.showConfirm({
                                type: 'info',
                                title: 'Konfirmasi Simpan Pemakaian',
                                message: 'Data pemakaian bahan baku akan disimpan dan stok sistem akan berkurang secara otomatis. Total bahan dipilih: ' + selectedCount + ' item. Lanjutkan?',
                                confirmLabel: 'Simpan',
                                onConfirm: performSubmit,
                            });
                        } else {
                            if (confirm('Simpan pemakaian bahan baku ini? Total ' + selectedCount + ' item akan diproses.')) {
                                performSubmit();
                            }
                        }
                    });
                }
            });
        </script>
    @endpush
@endsection
