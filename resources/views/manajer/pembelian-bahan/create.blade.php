@extends('layouts.dashboard')

@section('title', 'Input Pembelian Bahan')

@php
    $activePage = 'Pembelian Bahan';
@endphp

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-plus-circle me-2"></i>Input Pembelian Bahan Baku
                </h4>
                <a href="{{ route('manajer.pembelian-bahan') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Riwayat Pembelian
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

        @isset($modalSaldo)
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <i class="fas fa-wallet me-2"></i>
                Saldo Modal Saat Ini:
                <strong>Rp {{ number_format($modalSaldo, 0, ',', '.') }}</strong>.
                Total pembelian bahan akan mengurangi saldo ini.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endisset

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form id="pembelianBahanForm" method="POST" action="{{ route('manajer.pembelian-bahan.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="tanggal_pembelian" class="form-label fw-semibold">Tanggal Pembelian *</label>
                            <input type="date" name="tanggal_pembelian" id="tanggal_pembelian" class="form-control" required
                                   value="{{ old('tanggal_pembelian', now()->toDateString()) }}">
                        </div>

                        <div class="col-md-4">
                            <label for="global_keterangan" class="form-label fw-semibold">Keterangan Umum</label>
                            <input type="text" name="global_keterangan" id="global_keterangan" class="form-control"
                                   placeholder="Misal: Belanja pasar pagi" value="{{ old('global_keterangan') }}">
                        </div>

                        <div class="col-md-4">
                            <label for="foto_bukti" class="form-label fw-semibold">Foto Bukti (opsional)</label>
                            <input type="file" name="foto_bukti" id="foto_bukti" class="form-control" accept="image/*">
                        </div>
                    </div>

                    <div class="table-responsive" style="max-height: 450px; overflow-y: auto;">
                        <table class="table table-hover align-middle" id="pembelianTable">
                            <thead>
                            <tr>
                                <th style="width: 40px;">No</th>
                                <th>Bahan</th>
                                <th style="width: 120px;" class="text-end">Jumlah</th>
                                <th style="width: 150px;" class="text-end">Harga / Satuan</th>
                                <th style="width: 160px;" class="text-end">Total</th>
                                <th>Keterangan</th>
                                <th style="width: 80px;" class="text-center">Pilih</th>
                            </tr>
                            </thead>
                            <tbody id="bahanTableBody">
                            @php
                                $oldBahan = old('bahan_id', []);
                                $oldJumlah = old('jumlah', []);
                                $oldHarga = old('harga_satuan', []);
                                $oldKet = old('keterangan', []);
                            @endphp

                            @foreach($bahanList as $index => $bahan)
                                @php
                                    $initialJumlah = null;
                                    $initialHarga = null;
                                    $initialKet = null;

                                    if (!empty($oldBahan)) {
                                        foreach ($oldBahan as $i => $oldId) {
                                            if ($oldId === $bahan->id_bahan) {
                                                $initialJumlah = $oldJumlah[$i] ?? null;
                                                $initialHarga = $oldHarga[$i] ?? null;
                                                $initialKet = $oldKet[$i] ?? null;
                                                break;
                                            }
                                        }
                                    }
                                @endphp
                                <tr class="bahan-row"
                                    data-bahan-id="{{ $bahan->id_bahan }}"
                                    data-original-index="{{ $index + 1 }}"
                                    @if($initialJumlah !== null || $initialHarga !== null)
                                        data-initial-selected="1"
                                    @endif
                                    data-initial-jumlah="{{ $initialJumlah ?? '' }}"
                                    data-initial-harga="{{ $initialHarga ?? '' }}">
                                    <td class="row-index">{{ $index + 1 }}</td>
                                    <td class="bahan-name">
                                        {{ $bahan->nama_bahan }} ({{ strtoupper($bahan->satuan) }})
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" min="0"
                                               class="form-control form-control-sm text-end jumlah-input"
                                               placeholder="0"
                                               value="{{ $initialJumlah ?? '' }}">
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" min="0"
                                               class="form-control form-control-sm text-end harga-input"
                                               placeholder="0"
                                               value="{{ $initialHarga ?? '' }}">
                                    </td>
                                    <td class="text-end total-cell">0</td>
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
                            Subtotal Pembelian: <span id="grandTotalText">Rp 0</span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-1"></i>Simpan Pembelian
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const table = document.getElementById('pembelianTable');
                const tableBody = document.getElementById('bahanTableBody');
                const grandTotalEl = document.getElementById('grandTotalText');
                const form = document.getElementById('pembelianBahanForm');

                if (!table || !tableBody) {
                    return;
                }

                const bahanState = new Map();
                let selectionCounter = 0;
                let grandTotal = 0;

                function formatCurrency(value) {
                    return new Intl.NumberFormat('id-ID', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2,
                    }).format(value);
                }

                function getState(bahanId) {
                    if (!bahanState.has(bahanId)) {
                        bahanState.set(bahanId, {
                            selected: false,
                            jumlah: 0,
                            harga: 0,
                            total: 0,
                            selectedAt: 0,
                        });
                    }
                    return bahanState.get(bahanId);
                }

                function updateRowView(row, state, preserveFocus = false) {
                    const btn = row.querySelector('.btn-toggle-bahan');
                    const jumlahInput = row.querySelector('.jumlah-input');
                    const hargaInput = row.querySelector('.harga-input');
                    const ketInput = row.querySelector('.keterangan-input');
                    const totalCell = row.querySelector('.total-cell');
                    const hiddenIdInput = row.querySelector('.bahan-id-input');

                    if (totalCell) {
                        totalCell.textContent = formatCurrency(state.total || 0);
                    }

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
                    const isHargaFocused = activeElement === hargaInput;
                    const isKetFocused = activeElement === ketInput;

                    if (jumlahInput && !isJumlahFocused) {
                        jumlahInput.disabled = !state.selected;
                    }

                    if (hargaInput && !isHargaFocused) {
                        hargaInput.disabled = !state.selected;
                    }

                    if (ketInput && !isKetFocused) {
                        ketInput.disabled = !state.selected;
                    }

                    const validForSubmit = state.selected && state.jumlah > 0 && state.harga >= 0;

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

                    if (hargaInput) {
                        if (validForSubmit) {
                            hargaInput.name = 'harga_satuan[]';
                        } else {
                            hargaInput.removeAttribute('name');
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

                function recalcGrandTotal() {
                    grandTotal = 0;
                    bahanState.forEach(function (state) {
                        if (state.selected && state.total > 0) {
                            grandTotal += state.total;
                        }
                    });

                    if (grandTotalEl) {
                        grandTotalEl.textContent = 'Rp ' + formatCurrency(grandTotal);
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

                    rows.sort(function (a, b) {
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

                    rows.forEach(function (row) {
                        tableBody.appendChild(row);
                    });

                    updateRowNumbers();
                }

                function updateStateFromRow(row, skipValidation = false) {
                    const bahanId = row.dataset.bahanId;
                    if (!bahanId) {
                        return;
                    }

                    const jumlahInput = row.querySelector('.jumlah-input');
                    const hargaInput = row.querySelector('.harga-input');

                    const jumlah = parseFloat(jumlahInput?.value || '0') || 0;
                    const harga = parseFloat(hargaInput?.value || '0') || 0;

                    const state = getState(bahanId);
                    state.jumlah = jumlah;
                    state.harga = harga;
                    state.total = jumlah * harga;

                    // Hanya validasi dan hapus selection jika skipValidation = false (saat blur/submit)
                    if (!skipValidation && state.selected) {
                        const jumlahValue = jumlahInput?.value?.trim() || '';
                        const hargaValue = hargaInput?.value?.trim() || '';
                        
                        // Hapus selection hanya jika kedua input benar-benar kosong
                        if (jumlahValue === '' && hargaValue === '') {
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
                    recalcGrandTotal();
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

                        const hargaInput = row.querySelector('.harga-input');
                        if (hargaInput) {
                            const currentHarga = parseFloat(hargaInput.value || '0') || 0;
                            if (isNaN(currentHarga)) {
                                hargaInput.value = '0';
                                state.harga = 0;
                            }
                        }

                        if (!state.selectedAt) {
                            state.selectedAt = ++selectionCounter;
                        }
                        state.selected = true;
                    }

                    const jumlah = parseFloat(row.querySelector('.jumlah-input')?.value || '0') || 0;
                    const harga = parseFloat(row.querySelector('.harga-input')?.value || '0') || 0;
                    state.total = jumlah * harga;

                    updateRowView(row, state, false);
                    reorderRows();
                    recalcGrandTotal();
                }

                tableBody.querySelectorAll('tr.bahan-row').forEach(function (row) {
                    const bahanId = row.dataset.bahanId;
                    if (!bahanId) {
                        return;
                    }

                    const state = getState(bahanId);

                    const jumlahInput = row.querySelector('.jumlah-input');
                    const hargaInput = row.querySelector('.harga-input');
                    const ketInput = row.querySelector('.keterangan-input');
                    const btnToggle = row.querySelector('.btn-toggle-bahan');

                    if (jumlahInput) {
                        jumlahInput.addEventListener('input', function (e) {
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

                    if (hargaInput) {
                        hargaInput.addEventListener('input', function (e) {
                            // Saat input, skip validation agar tidak kehilangan selection
                            updateStateFromRow(row, true);
                        });

                        // Tambahkan event listener untuk blur validation
                        hargaInput.addEventListener('blur', function (e) {
                            // Validasi saat input kehilangan fokus
                            updateStateFromRow(row, false);
                        });

                        // Pastikan input tidak kehilangan fokus saat sedang aktif
                        hargaInput.addEventListener('focus', function (e) {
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
                    const initialHarga = parseFloat(row.dataset.initialHarga || '0') || 0;

                    if (initialSelected && (initialJumlah > 0 || initialHarga >= 0)) {
                        state.selected = true;
                        state.jumlah = initialJumlah;
                        state.harga = initialHarga;
                        state.total = initialJumlah * initialHarga;
                        state.selectedAt = ++selectionCounter;

                        if (jumlahInput && !jumlahInput.value) {
                            jumlahInput.value = initialJumlah;
                        }
                        if (hargaInput && !hargaInput.value) {
                            hargaInput.value = initialHarga;
                        }
                    } else {
                        state.selected = false;
                        state.jumlah = parseFloat(jumlahInput?.value || '0') || 0;
                        state.harga = parseFloat(hargaInput?.value || '0') || 0;
                        state.total = state.jumlah * state.harga;
                        state.selectedAt = 0;
                    }

                    updateRowView(row, state, false);
                });

                reorderRows();
                recalcGrandTotal();

                if (form) {
                    form.addEventListener('submit', function (e) {
                        if (form.dataset.confirmed === 'true') {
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

                        let hasSelected = false;
                        bahanState.forEach(function (state) {
                            if (state.selected && state.jumlah > 0 && state.harga >= 0) {
                                hasSelected = true;
                            }
                        });

                        if (!hasSelected) {
                            e.preventDefault();
                            if (typeof window.showNotification === 'function') {
                                window.showNotification('warning', 'Tidak ada bahan dipilih', 'Pilih minimal satu bahan dengan jumlah dan harga sebelum menyimpan.');
                            } else {
                                alert('Pilih minimal satu bahan dengan jumlah dan harga sebelum menyimpan.');
                            }
                            return;
                        }

                        e.preventDefault();

                        const tanggalInput = document.getElementById('tanggal_pembelian');
                        const tanggalValue = tanggalInput ? tanggalInput.value : '';

                        const formatter = new Intl.NumberFormat('id-ID', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2,
                        });

                        const messageLines = [
                            'Apakah Anda yakin ingin menyimpan pembelian bahan baku ini?',
                            '',
                            'Tanggal           : ' + (tanggalValue || '-'),
                            'Total Pembelian : Rp ' + formatter.format(grandTotal),
                        ];

                        const doSubmit = function () {
                            form.dataset.confirmed = 'true';
                            form.submit();
                        };

                        if (typeof window.showConfirm === 'function') {
                            window.showConfirm({
                                type: 'create',
                                title: 'Konfirmasi Simpan Pembelian',
                                message: messageLines.join('\n'),
                                confirmLabel: 'Simpan',
                                onConfirm: doSubmit,
                            });
                        } else if (confirm(messageLines.join('\n'))) {
                            doSubmit();
                        }
                    });
                }
            });
        </script>
    @endpush
@endsection
