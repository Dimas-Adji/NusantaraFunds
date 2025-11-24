@extends('layouts.dashboard')

@section('title', 'Input Pemakaian Bahan')

@php($activePage = 'Stok Bahan')

@section('header_title', 'Pemakaian Bahan Baku')
@section('header_subtitle', 'Pantau dan catat pemakaian bahan baku harian untuk mengontrol stok dengan lebih rapi.')
@section('header_icon', 'fas fa-balance-scale-right')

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

                    <div class="table-responsive">
                        <table class="table table-hover align-middle" id="pemakaianTable">
                            <thead>
                            <tr>
                                <th style="width: 40px;">No</th>
                                <th style="width: 260px;">Bahan</th>
                                <th style="width: 180px;" class="text-end">Jumlah Digunakan</th>
                                <th>Keterangan</th>
                                <th style="width: 60px;" class="text-center">Aksi</th>
                            </tr>
                            </thead>
                            <tbody>
                            @php($oldBahan = old('bahan_id', []))
                            @php($oldJumlah = old('jumlah', []))
                            @php($oldKet = old('keterangan', []))

                            @php($rowCount = max(count($oldBahan), 1))

                            @for($i = 0; $i < $rowCount; $i++)
                                <tr>
                                    <td class="row-index">{{ $i + 1 }}</td>
                                    <td>
                                        <select name="bahan_id[]" class="form-select form-select-sm bahan-select" required>
                                            <option value="">-- Pilih Bahan --</option>
                                            @foreach($bahanList as $bahan)
                                                <option value="{{ $bahan->id_bahan }}"
                                                    @selected(($oldBahan[$i] ?? '') === $bahan->id_bahan)>
                                                    {{ $bahan->nama_bahan }} ({{ strtoupper($bahan->satuan) }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" min="0" name="jumlah[]"
                                               class="form-control form-control-sm text-end jumlah-input"
                                               placeholder="0"
                                               value="{{ $oldJumlah[$i] ?? '' }}">
                                    </td>
                                    <td>
                                        <input type="text" name="keterangan[]" class="form-control form-control-sm"
                                               placeholder="Keterangan per baris (opsional)"
                                               value="{{ $oldKet[$i] ?? '' }}">
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-remove-row">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endfor
                            </tbody>
                            <tfoot>
                            <tr>
                                <td colspan="5">
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="btnAddRow">
                                        <i class="fas fa-plus-circle me-1"></i>Tambah Baris
                                    </button>
                                </td>
                            </tr>
                            </tfoot>
                        </table>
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
                const btnAddRow = document.getElementById('btnAddRow');
                const form = document.getElementById('pemakaianBahanForm');

                function updateRowNumbers() {
                    const rows = table.querySelectorAll('tbody tr');
                    rows.forEach((row, index) => {
                        const cell = row.querySelector('.row-index');
                        if (cell) {
                            cell.textContent = index + 1;
                        }
                    });
                }

                function bindRowEvents(row) {
                    const btnRemove = row.querySelector('.btn-remove-row');

                    if (btnRemove) {
                        btnRemove.addEventListener('click', () => {
                            const body = table.querySelector('tbody');
                            if (body && body.rows.length > 1) {
                                row.remove();
                                updateRowNumbers();
                            }
                        });
                    }
                }

                table.querySelectorAll('tbody tr').forEach(bindRowEvents);

                if (btnAddRow) {
                    btnAddRow.addEventListener('click', function () {
                        const body = table.querySelector('tbody');
                        if (!body) return;

                        const firstRow = body.querySelector('tr');
                        if (!firstRow) return;

                        const newRow = firstRow.cloneNode(true);

                        newRow.querySelectorAll('input').forEach(input => {
                            input.value = '';
                        });

                        newRow.querySelectorAll('select').forEach(select => {
                            select.selectedIndex = 0;
                        });

                        body.appendChild(newRow);
                        updateRowNumbers();
                        bindRowEvents(newRow);
                    });
                }

                if (form) {
                    form.addEventListener('submit', function (e) {
                        if (form.dataset.submitting === '1') {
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
                                message: 'Data pemakaian bahan baku akan disimpan dan stok bahan akan berkurang. Lanjutkan?',
                                confirmLabel: 'Simpan',
                                onConfirm: performSubmit,
                            });
                        } else {
                            if (confirm('Simpan pemakaian bahan baku ini dan kurangi stok?')) {
                                performSubmit();
                            }
                        }
                    });
                }
            });
        </script>
    @endpush
@endsection
