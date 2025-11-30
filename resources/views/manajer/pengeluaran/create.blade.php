@extends('layouts.dashboard')

@section('title', 'Tambah Pengeluaran')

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
                    <i class="fas fa-plus-circle me-2"></i>Tambah Pengeluaran
                </h4>
                <a href="{{ route('manajer.pengeluaran') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
                </a>
            </div>
        </div>

        @isset($modalSaldo)
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <i class="fas fa-wallet me-2"></i>
                Saldo Modal Saat Ini:
                <div class="d-inline-flex justify-content-between align-items-center" style="min-width: 120px;">
                    <span>Rp</span>
                    <span class="text-end">{{ number_format($modalSaldo, 0, ',', '.') }}</span>
                </div>
                Semua pengeluaran akan mengurangi saldo ini.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endisset

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form id="pengeluaranCreateForm" method="POST" action="{{ route('manajer.pengeluaran.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="kategoriPengeluaran" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-tag me-2" style="color: #e67e22;"></i>Kategori Pengeluaran *
                                </label>
                                <select class="form-select border-0 shadow-sm" id="kategoriPengeluaran" name="id_kategori" required
                                        style="padding: 0.75rem; background-color: #ffffff; border-radius: 8px;">
                                    <option value="">Pilih Kategori</option>
                                    @foreach ($expenseCategories as $category)
                                        <option value="{{ $category->id_kategori }}" @selected(old('id_kategori') === $category->id_kategori)>
                                            {{ $category->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="namaPengeluaran" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-file-alt me-2" style="color: #8e44ad;"></i>Nama Pengeluaran *
                                </label>
                                <input type="text" class="form-control border-0 shadow-sm" id="namaPengeluaran" name="nama_pengeluaran" required
                                       style="padding: 0.75rem; background-color: #ffffff; border-radius: 8px;" placeholder="Contoh: Pembelian gas, Biaya transport"
                                       value="{{ old('nama_pengeluaran') }}">
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 mt-0">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="jumlahPengeluaran" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-money-bill-wave me-2" style="color: #e74c3c;"></i>Jumlah Pengeluaran *
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text border-0 fw-bold" style="background-color: #e74c3c; color: white;">Rp</span>
                                    <input type="number" class="form-control border-0 shadow-sm" id="jumlahPengeluaran" name="jumlah" required min="0"
                                           style="padding: 0.75rem; background-color: #ffffff; border-radius: 0 8px 8px 0 !important;" placeholder="0"
                                           value="{{ old('jumlah') }}">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tanggalPengeluaran" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-calendar-alt me-2" style="color: #3498db;"></i>Tanggal &amp; Waktu *
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text border-0" style="background-color: #ecf0f1; color: #2c3e50;">
                                        <i class="fas fa-clock"></i>
                                    </span>
                                    <input type="datetime-local" class="form-control border-0 shadow-sm" id="tanggalPengeluaran" name="tanggal" required
                                           style="padding: 0.75rem; background-color: #ffffff; border-radius: 0 8px 8px 0 !important;"
                                           value="{{ old('tanggal', $defaultDateTime) }}">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="keteranganPengeluaran" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-comment-alt me-2" style="color: #95a5a6;"></i>Keterangan
                                </label>
                                <textarea class="form-control border-0 shadow-sm" id="keteranganPengeluaran" name="keterangan" rows="3"
                                          style="padding: 0.75rem; background-color: #ffffff; border-radius: 8px; resize: vertical;"
                                          placeholder="Keterangan tambahan (opsional)">{{ old('keterangan') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 mt-0">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="fotoBukti" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-camera me-2" style="color: #f39c12;"></i>Foto Bukti
                                </label>
                                <input type="file" class="form-control border-0 shadow-sm" id="fotoBukti" name="foto_bukti" accept="image/*"
                                       style="padding: 0.75rem; background-color: #ffffff; border-radius: 8px;">
                                <div class="form-text mt-2" style="color: #95a5a6;">
                                    <i class="fas fa-info-circle me-1"></i> Format: JPG, PNG, GIF. Maksimal 5MB
                                </div>
                                <div id="fotoBuktiPreview" class="mt-3"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <a href="{{ route('manajer.pengeluaran') }}" class="btn btn-light border-0 shadow-sm px-4 py-2"
                           style="color: #2c3e50; border-radius: 8px; font-weight: 500;">
                            <i class="fas fa-times me-2"></i>Batal
                        </a>
                        <button type="submit" class="btn text-white border-0 shadow-sm px-4 py-2"
                                style="background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%); border-radius: 8px; font-weight: 500;">
                            <i class="fas fa-save me-2"></i>Simpan Pengeluaran
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const form = document.getElementById('pengeluaranCreateForm');
                const fotoInput = document.getElementById('fotoBukti');
                const fotoPreview = document.getElementById('fotoBuktiPreview');

                if (fotoInput && fotoPreview) {
                    fotoInput.addEventListener('change', function () {
                        const file = this.files && this.files[0] ? this.files[0] : null;

                        if (!file) {
                            fotoPreview.innerHTML = '';
                            return;
                        }

                        if (!file.type.startsWith('image/')) {
                            fotoPreview.innerHTML = '';
                            return;
                        }

                        const reader = new FileReader();
                        reader.onload = function (e) {
                            const src = e.target && e.target.result ? e.target.result : '';
                            if (!src) {
                                fotoPreview.innerHTML = '';
                                return;
                            }

                            fotoPreview.innerHTML = '<img src="' + src + '" class="img-thumbnail" style="max-height: 150px;">' +
                                '<p class="small text-muted mt-1 mb-0">Preview foto bukti</p>';
                        };
                        reader.readAsDataURL(file);
                    });
                }

                if (!form) {
                    return;
                }

                form.addEventListener('submit', function (e) {
                    if (form.dataset.confirmed === 'true') {
                        return;
                    }

                    e.preventDefault();

                    const kategoriSelect = document.getElementById('kategoriPengeluaran');
                    const namaInput = document.getElementById('namaPengeluaran');
                    const jumlahInput = document.getElementById('jumlahPengeluaran');

                    let kategoriText = '-';
                    if (kategoriSelect && kategoriSelect.selectedIndex >= 0) {
                        kategoriText = kategoriSelect.options[kategoriSelect.selectedIndex].text.trim();
                    }

                    const namaText = namaInput ? namaInput.value.trim() : '-';
                    const jumlahValue = jumlahInput ? (jumlahInput.value || '0') : '0';
                    const jumlahFormatted = new Intl.NumberFormat('id-ID').format(Number(jumlahValue));

                    const messageLines = [
                        'Apakah Anda yakin ingin menambahkan pengeluaran berikut?',
                        '',
                        'Kategori : ' + kategoriText,
                        'Nama     : ' + namaText,
                        'Jumlah   : Rp ' + jumlahFormatted,
                    ];

                    const doSubmit = function () {
                        form.dataset.confirmed = 'true';
                        form.submit();
                    };

                    if (typeof window.showConfirm === 'function') {
                        window.showConfirm({
                            type: 'create',
                            title: 'Konfirmasi Tambah Pengeluaran',
                            message: messageLines.join('\n'),
                            confirmLabel: 'Simpan',
                            onConfirm: doSubmit,
                        });
                    } else {
                        if (confirm('Apakah Anda yakin ingin menambahkan pengeluaran ini?')) {
                            doSubmit();
                        }
                    }
                });
            });
        </script>
    @endpush
@endsection
