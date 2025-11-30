@extends('layouts.dashboard')

@section('title', 'Tambah Karyawan')

@php($activePage = 'Karyawan')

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
                    <i class="fas fa-plus-circle me-2"></i>Tambah Karyawan
                </h4>
                <a href="{{ route('manajer.karyawan') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
                </a>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form id="karyawanCreateForm" method="POST" action="{{ route('manajer.karyawan.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-4">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="namaKaryawan" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-user me-2" style="color: #e67e22;"></i>Nama Karyawan *
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text border-0" style="background-color: #ecf0f1; color: #2c3e50;">
                                        <i class="fas fa-id-card"></i>
                                    </span>
                                    <input type="text" class="form-control border-0 shadow-sm" id="namaKaryawan" name="nama" required
                                           style="padding: 0.75rem; background-color: #ffffff; border-radius: 0 8px 8px 0 !important;"
                                           placeholder="Masukkan nama lengkap" value="{{ old('nama') }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 mt-0">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="jabatanKaryawan" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-id-badge me-2" style="color: #9b59b6;"></i>Jabatan *
                                </label>
                                <select class="form-select border-0 shadow-sm" id="jabatanKaryawan" name="id_jabatan"
                                        style="padding: 0.75rem; background-color: #ffffff; border-radius: 8px;" required>
                                    <option value="" disabled @selected(!old('id_jabatan'))>-- Pilih Jabatan --</option>
                                    @foreach ($jabatanList as $jabatan)
                                        <option value="{{ $jabatan->id_jabatan }}" @selected(old('id_jabatan') === $jabatan->id_jabatan)>
                                            {{ $jabatan->nama_jabatan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="statusAktif" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-user-check me-2" style="color: #27ae60;"></i>Status
                                </label>
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" id="statusAktif" name="status_aktif"
                                           style="width: 3em; height: 1.5em;" {{ old('status_aktif', 'on') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="statusAktif">Aktif</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 mt-0">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="noHp" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-phone me-2" style="color: #16a085;"></i>No HP *
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text border-0" style="background-color: #ecf0f1; color: #2c3e50;">
                                        <i class="fas fa-phone-alt"></i>
                                    </span>
                                    <input type="text" class="form-control border-0 shadow-sm" id="noHp" name="no_hp" required
                                           style="padding: 0.75rem; background-color: #ffffff; border-radius: 0 8px 8px 0 !important;"
                                           placeholder="Masukkan nomor HP" value="{{ old('no_hp') }}">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="emailKaryawan" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-envelope me-2" style="color: #2980b9;"></i>Email *
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text border-0" style="background-color: #ecf0f1; color: #2c3e50;">
                                        <i class="fas fa-at"></i>
                                    </span>
                                    <input type="email" class="form-control border-0 shadow-sm" id="emailKaryawan" name="email" required
                                           style="padding: 0.75rem; background-color: #ffffff; border-radius: 0 8px 8px 0 !important;"
                                           placeholder="Masukkan email" value="{{ old('email') }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 mt-0">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="alamatKaryawan" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-map-marker-alt me-2" style="color: #c0392b;"></i>Alamat
                                </label>
                                <textarea class="form-control border-0 shadow-sm" id="alamatKaryawan" name="alamat" rows="3"
                                          style="padding: 0.75rem; background-color: #ffffff; border-radius: 8px;"
                                          placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 mt-0">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="fotoProfil" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-camera me-2" style="color: #f39c12;"></i>Foto Profil
                                </label>
                                <input type="file" class="form-control border-0 shadow-sm" id="fotoProfil" name="foto_profil" accept="image/*"
                                       style="padding: 0.75rem; background-color: #ffffff; border-radius: 8px;">
                                <div class="form-text mt-2" style="color: #95a5a6;">
                                    <i class="fas fa-info-circle me-1"></i> Format: JPG, PNG, GIF. Maksimal 5MB
                                </div>
                                <div id="fotoProfilPreview" class="mt-3"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <a href="{{ route('manajer.karyawan') }}" class="btn btn-light border-0 shadow-sm px-4 py-2"
                           style="color: #2c3e50; border-radius: 8px; font-weight: 500;">
                            <i class="fas fa-times me-2"></i>Batal
                        </a>
                        <button type="submit" class="btn text-white border-0 shadow-sm px-4 py-2"
                                style="background: linear-gradient(135deg, #27ae60 0%, #1e8449 100%); border-radius: 8px; font-weight: 500;">
                            <i class="fas fa-save me-2"></i>Simpan Karyawan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const fotoInput = document.getElementById('fotoProfil');
                const fotoPreview = document.getElementById('fotoProfilPreview');
                const form = document.getElementById('karyawanCreateForm');
                const namaInput = document.getElementById('namaKaryawan');
                const jabatanSelect = document.getElementById('jabatanKaryawan');
                const statusCheckbox = document.getElementById('statusAktif');
                const noHpInput = document.getElementById('noHp');
                const emailInput = document.getElementById('emailKaryawan');

                if (fotoInput && fotoPreview) {
                    fotoInput.addEventListener('change', function () {
                        const file = this.files && this.files[0] ? this.files[0] : null;

                        if (!file || !file.type.startsWith('image/')) {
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
                                '<p class="small text-muted mt-1 mb-0">Preview foto profil</p>';
                        };
                        reader.readAsDataURL(file);
                    });
                }

                if (form) {
                    form.addEventListener('submit', function (e) {
                        if (form.dataset.confirmed === 'true') {
                            return;
                        }

                        e.preventDefault();

                        if (jabatanSelect && !jabatanSelect.value) {
                            if (typeof window.showNotification === 'function') {
                                window.showNotification('warning', 'Jabatan wajib dipilih', 'Silakan pilih jabatan karyawan sebelum menyimpan.');
                            } else {
                                alert('Silakan pilih jabatan karyawan terlebih dahulu.');
                            }
                            return;
                        }

                        // Validasi nomor HP
                        if (noHpInput && !noHpInput.value.trim()) {
                            if (typeof window.showNotification === 'function') {
                                window.showNotification('warning', 'Nomor HP wajib diisi', 'Silakan masukkan nomor HP karyawan.');
                            } else {
                                alert('Nomor HP wajib diisi.');
                            }
                            noHpInput.focus();
                            return;
                        }

                        // Validasi email
                        if (emailInput && !emailInput.value.trim()) {
                            if (typeof window.showNotification === 'function') {
                                window.showNotification('warning', 'Email wajib diisi', 'Silakan masukkan email karyawan.');
                            } else {
                                alert('Email wajib diisi.');
                            }
                            emailInput.focus();
                            return;
                        }

                        const namaText = namaInput ? (namaInput.value || '').trim() : '-';

                        let jabatanText = 'Tanpa Jabatan';
                        if (jabatanSelect && jabatanSelect.selectedIndex >= 0) {
                            const opt = jabatanSelect.options[jabatanSelect.selectedIndex];
                            jabatanText = opt ? opt.text.trim() : 'Tanpa Jabatan';
                        }

                        const statusText = statusCheckbox && statusCheckbox.checked ? 'Aktif' : 'Non-aktif';

                        const messageLines = [
                            'Apakah Anda yakin ingin menambahkan karyawan berikut?',
                            '',
                            'Nama    : ' + namaText,
                            'No HP   : ' + (noHpInput ? noHpInput.value.trim() : '-'),
                            'Email   : ' + (emailInput ? emailInput.value.trim() : '-'),
                            'Jabatan : ' + jabatanText,
                            'Status  : ' + statusText,
                        ];

                        const doSubmit = function () {
                            form.dataset.confirmed = 'true';
                            form.submit();
                        };

                        if (typeof window.showConfirm === 'function') {
                            window.showConfirm({
                                type: 'create',
                                title: 'Konfirmasi Tambah Karyawan',
                                message: messageLines.join('\n'),
                                confirmLabel: 'Simpan',
                                onConfirm: doSubmit,
                            });
                        } else {
                            if (confirm('Apakah Anda yakin ingin menambahkan karyawan ini?')) {
                                doSubmit();
                            }
                        }
                    });
                }
            });
        </script>
    @endpush
@endsection
