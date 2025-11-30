@extends('layouts.dashboard')

@section('title', 'Edit Pendapatan')

@php($activePage = 'Pendapatan')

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
                    <i class="fas fa-edit me-2"></i>Edit Pendapatan
                </h4>
                <a href="{{ route('manajer.pendapatan') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
                </a>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form id="pendapatanEditForm" method="POST" action="{{ route('manajer.pendapatan.update', $pendapatan) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="sumberPendapatan" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-tag me-2" style="color: #e67e22;"></i>Sumber Pendapatan *
                                </label>
                                <input type="text" class="form-control border-0 shadow-sm" id="sumberPendapatan" name="sumber_pendapatan" required
                                       style="padding: 0.75rem; background-color: #ffffff; border-radius: 8px;" placeholder="Contoh: Catering acara, Penjualan produk"
                                       value="{{ old('sumber_pendapatan', $pendapatan->sumber_pendapatan) }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="jumlahPendapatan" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-money-bill-wave me-2" style="color: #27ae60;"></i>Jumlah Pendapatan *
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text border-0 fw-bold" style="background-color: #27ae60; color: white;">Rp</span>
                                    <input type="number" class="form-control border-0 shadow-sm" id="jumlahPendapatan" name="jumlah_pendapatan" required min="0"
                                           style="padding: 0.75rem; background-color: #ffffff; border-radius: 0 8px 8px 0 !important;" placeholder="0"
                                           value="{{ old('jumlah_pendapatan', $pendapatan->jumlah_pendapatan) }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 mt-0">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="kategoriPendapatan" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-folder-open me-2" style="color: #3498db;"></i>Kategori Pendapatan
                                </label>
                                <select class="form-select border-0 shadow-sm" id="kategoriPendapatan" name="id_kategori"
                                        style="padding: 0.75rem; background-color: #ffffff; border-radius: 8px;">
                                    <option value="">Tanpa Kategori</option>
                                    @foreach ($incomeCategories as $category)
                                        <option value="{{ $category->id_kategori }}" @selected(old('id_kategori', $pendapatan->id_kategori) === $category->id_kategori)>
                                            {{ $category->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 mt-0">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tanggalPendapatan" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-calendar-alt me-2" style="color: #3498db;"></i>Tanggal &amp; Waktu *
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text border-0" style="background-color: #ecf0f1; color: #2c3e50;">
                                        <i class="fas fa-clock"></i>
                                    </span>
                                    <input type="datetime-local" class="form-control border-0 shadow-sm" id="tanggalPendapatan" name="tanggal_pendapatan" required
                                           style="padding: 0.75rem; background-color: #ffffff; border-radius: 0 8px 8px 0 !important;"
                                           value="{{ old('tanggal_pendapatan', $pendapatan->tanggal_pendapatan ? \Carbon\Carbon::parse($pendapatan->tanggal_pendapatan)->format('Y-m-d\TH:i') : '') }}">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="keteranganPendapatan" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-comment-alt me-2" style="color: #95a5a6;"></i>Keterangan
                                </label>
                                <textarea class="form-control border-0 shadow-sm" id="keteranganPendapatan" name="keterangan" rows="3"
                                          style="padding: 0.75rem; background-color: #ffffff; border-radius: 8px; resize: vertical;"
                                          placeholder="Keterangan tambahan (opsional)">{{ old('keterangan', $pendapatan->keterangan) }}</textarea>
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
                                @if ($pendapatan->foto_bukti_url)
                                    <div class="mt-3">
                                        <img src="{{ $pendapatan->foto_bukti_url }}" alt="Foto Bukti" class="img-thumbnail" style="max-height: 150px;">
                                        <p class="small text-muted mt-1 mb-0">Foto bukti saat ini</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <a href="{{ route('manajer.pendapatan') }}" class="btn btn-light border-0 shadow-sm px-4 py-2"
                           style="color: #2c3e50; border-radius: 8px; font-weight: 500;">
                            <i class="fas fa-times me-2"></i>Batal
                        </a>
                        <button type="submit" class="btn text-white border-0 shadow-sm px-4 py-2"
                                style="background: linear-gradient(135deg, #f1c40f 0%, #d68910 100%); border-radius: 8px; font-weight: 500;">
                            <i class="fas fa-save me-2"></i>Update Pendapatan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const form = document.getElementById('pendapatanEditForm');
                if (!form) {
                    return;
                }

                const kategoriSelect = document.getElementById('kategoriPendapatan');
                const sumberInput = document.getElementById('sumberPendapatan');
                const jumlahInput = document.getElementById('jumlahPendapatan');
                const tanggalInput = document.getElementById('tanggalPendapatan');
                const keteranganInput = document.getElementById('keteranganPendapatan');
                const fotoInput = document.getElementById('fotoBukti');
                const submitBtn = form.querySelector('button[type="submit"]');

                const initialState = {
                    kategori: kategoriSelect ? kategoriSelect.value : '',
                    sumber: sumberInput ? sumberInput.value : '',
                    jumlah: jumlahInput ? jumlahInput.value : '',
                    tanggal: tanggalInput ? tanggalInput.value : '',
                    keterangan: keteranganInput ? (keteranganInput.value || '') : '',
                };

                let hasChanges = false;

                function checkChanges() {
                    const currentState = {
                        kategori: kategoriSelect ? kategoriSelect.value : '',
                        sumber: sumberInput ? sumberInput.value : '',
                        jumlah: jumlahInput ? jumlahInput.value : '',
                        tanggal: tanggalInput ? tanggalInput.value : '',
                        keterangan: keteranganInput ? (keteranganInput.value || '') : '',
                    };

                    const baseChanged = currentState.kategori !== initialState.kategori ||
                        currentState.sumber !== initialState.sumber ||
                        currentState.jumlah !== initialState.jumlah ||
                        currentState.tanggal !== initialState.tanggal ||
                        currentState.keterangan !== initialState.keterangan;

                    const fotoChanged = !!(fotoInput && fotoInput.files && fotoInput.files.length > 0);

                    hasChanges = baseChanged || fotoChanged;

                    if (submitBtn) {
                        submitBtn.disabled = !hasChanges;
                    }
                }

                ['change', 'input'].forEach(function (evt) {
                    if (kategoriSelect) kategoriSelect.addEventListener(evt, checkChanges);
                    if (sumberInput) sumberInput.addEventListener(evt, checkChanges);
                    if (jumlahInput) jumlahInput.addEventListener(evt, checkChanges);
                    if (tanggalInput) tanggalInput.addEventListener(evt, checkChanges);
                    if (keteranganInput) keteranganInput.addEventListener(evt, checkChanges);
                });

                if (fotoInput) {
                    fotoInput.addEventListener('change', checkChanges);
                }

                checkChanges();

                form.addEventListener('submit', function (e) {
                    if (form.dataset.confirmed === 'true') {
                        return;
                    }

                    if (!hasChanges) {
                        e.preventDefault();
                        if (typeof window.showNotification === 'function') {
                            window.showNotification('error', 'Tidak ada Perubahan', 'Tidak ada data yang diubah. Silakan ubah data terlebih dahulu sebelum menyimpan.');
                        }
                        return;
                    }

                    e.preventDefault();

                    const sumberText = sumberInput ? sumberInput.value.trim() : '-';
                    const jumlahValue = jumlahInput ? (jumlahInput.value || '0') : '0';
                    const jumlahFormatted = new Intl.NumberFormat('id-ID').format(Number(jumlahValue));

                    const messageLines = [
                        'Simpan perubahan pendapatan berikut?',
                        '',
                        'Sumber : ' + sumberText,
                        'Jumlah : Rp ' + jumlahFormatted,
                    ];

                    const doSubmit = function () {
                        form.dataset.confirmed = 'true';
                        form.submit();
                    };

                    if (typeof window.showConfirm === 'function') {
                        window.showConfirm({
                            type: 'update',
                            title: 'Konfirmasi Edit Pendapatan',
                            message: messageLines.join('\n'),
                            confirmLabel: 'Simpan',
                            onConfirm: doSubmit,
                        });
                    } else {
                        if (confirm('Simpan perubahan pendapatan ini?')) {
                            doSubmit();
                        }
                    }
                });
            });
        </script>
    @endpush
@endsection
