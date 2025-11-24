@extends('layouts.dashboard')

@section('title', 'Tambah Modal Usaha')

@php($activePage = 'Modal Usaha')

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
                    <i class="fas fa-plus-circle me-2"></i>Tambah Modal Usaha
                </h4>
                <a href="{{ route('manajer.modal') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
                </a>
            </div>
        </div>

        @isset($modalSaldo)
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <i class="fas fa-wallet me-2"></i>
                Saldo Modal Saat Ini:
                <strong>Rp {{ number_format($modalSaldo, 0, ',', '.') }}</strong>.
                Semua modal usaha akan menambah saldo ini.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endisset

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form id="modalCreateForm" method="POST" action="{{ route('manajer.modal.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="modalJumlah" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-money-bill-wave me-2" style="color: #27ae60;"></i>Jumlah Modal *
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text border-0 fw-bold" style="background-color: #27ae60; color: white;">Rp</span>
                                    <input type="number" min="0" step="0.01" class="form-control border-0 shadow-sm" id="modalJumlah" name="jumlah" required
                                           style="padding: 0.75rem; background-color: #ffffff; border-radius: 0 8px 8px 0 !important;" placeholder="0"
                                           value="{{ old('jumlah') }}">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="modalTanggal" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-calendar-alt me-2" style="color: #3498db;"></i>Tanggal &amp; Waktu *
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text border-0" style="background-color: #ecf0f1; color: #2c3e50;">
                                        <i class="fas fa-clock"></i>
                                    </span>
                                    <input type="datetime-local" class="form-control border-0 shadow-sm" id="modalTanggal" name="tanggal" required
                                           style="padding: 0.75rem; background-color: #ffffff; border-radius: 0 8px 8px 0 !important;"
                                           value="{{ old('tanggal', $defaultDateTime) }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 mt-0">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="modalKeterangan" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-comment-alt me-2" style="color: #95a5a6;"></i>Keterangan
                                </label>
                                <textarea class="form-control border-0 shadow-sm" id="modalKeterangan" name="keterangan" rows="3"
                                          style="padding: 0.75rem; background-color: #ffffff; border-radius: 8px; resize: vertical;"
                                          placeholder="Keterangan tambahan (opsional)">{{ old('keterangan') }}</textarea>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="modalFotoBukti" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-camera me-2" style="color: #f39c12;"></i>Foto Bukti
                                </label>
                                <input type="file" class="form-control border-0 shadow-sm" id="modalFotoBukti" name="foto_bukti" accept="image/*"
                                       style="padding: 0.75rem; background-color: #ffffff; border-radius: 8px;">
                                <div class="form-text mt-2" style="color: #95a5a6;">
                                    <i class="fas fa-info-circle me-1"></i> Format: JPG, PNG, GIF. Maksimal 5MB
                                </div>
                                <div id="modalFotoBuktiPreview" class="mt-3"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <a href="{{ route('manajer.modal') }}" class="btn btn-light border-0 shadow-sm px-4 py-2"
                           style="color: #2c3e50; border-radius: 8px; font-weight: 500;">
                            <i class="fas fa-times me-2"></i>Batal
                        </a>
                        <button type="submit" class="btn text-white border-0 shadow-sm px-4 py-2"
                                style="background: linear-gradient(135deg, #27ae60 0%, #1e8449 100%); border-radius: 8px; font-weight: 500;">
                            <i class="fas fa-save me-2"></i>Simpan Modal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const fotoInput = document.getElementById('modalFotoBukti');
                const fotoPreview = document.getElementById('modalFotoBuktiPreview');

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
            });
        </script>
    @endpush
@endsection
