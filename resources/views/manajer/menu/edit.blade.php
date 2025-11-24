@extends('layouts.dashboard')

@section('title', 'Edit Menu')

@php($activePage = 'Menu')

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
                    <i class="fas fa-edit me-2"></i>Edit Menu
                </h4>
                <a href="{{ route('manajer.menu') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
                </a>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form id="menuEditForm" method="POST" action="{{ route('manajer.menu.update', $menu) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="namaMenu" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-utensils me-2" style="color: #e67e22;"></i>Nama Menu *
                                </label>
                                <input type="text" class="form-control border-0 shadow-sm" id="namaMenu" name="nama_menu" required
                                       style="padding: 0.75rem; background-color: #ffffff; border-radius: 8px;"
                                       placeholder="Contoh: Nasi Goreng Nusantara"
                                       value="{{ old('nama_menu', $menu->nama_menu) }}">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="kategoriMenu" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-tags me-2" style="color: #3498db;"></i>Kategori *
                                </label>
                                <select class="form-select border-0 shadow-sm" id="kategoriMenu" name="id_kategori" required
                                        style="padding: 0.75rem; background-color: #ffffff; border-radius: 8px;">
                                    <option value="">Pilih Kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id_kategori }}" @selected(old('id_kategori', $menu->id_kategori) === $category->id_kategori)>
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
                                <label for="hargaMenu" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-money-bill-wave me-2" style="color: #27ae60;"></i>Harga *
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text border-0 fw-bold" style="background-color: #27ae60; color: white;">Rp</span>
                                    <input type="number" class="form-control border-0 shadow-sm" id="hargaMenu" name="harga" required min="0"
                                           style="padding: 0.75rem; background-color: #ffffff; border-radius: 0 8px 8px 0 !important;" placeholder="0"
                                           value="{{ old('harga', $menu->harga) }}">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="stokMenu" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-boxes me-2" style="color: #f39c12;"></i>Stok
                                </label>
                                <input type="number" class="form-control border-0 shadow-sm" id="stokMenu" name="stok" min="0"
                                       style="padding: 0.75rem; background-color: #ffffff; border-radius: 8px;" placeholder="0"
                                       value="{{ old('stok', $menu->stok) }}">
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 mt-0">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="fotoMenu" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-camera me-2" style="color: #f39c12;"></i>Foto Menu
                                </label>
                                <input type="file" class="form-control border-0 shadow-sm" id="fotoMenu" name="foto_menu" accept="image/*"
                                       style="padding: 0.75rem; background-color: #ffffff; border-radius: 8px;">
                                <div class="form-text mt-2" style="color: #95a5a6;">
                                    <i class="fas fa-info-circle me-1"></i> Format: JPG, PNG, GIF. Maksimal 5MB
                                </div>
                                @if ($menu->foto_menu_url)
                                    <div class="mt-3">
                                        <img src="{{ $menu->foto_menu_url }}" alt="Foto Menu" class="img-thumbnail" style="max-height: 150px;">
                                        <p class="small text-muted mt-1 mb-0">Foto menu saat ini</p>
                                    </div>
                                @endif
                                <div id="fotoMenuPreview" class="mt-3"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <a href="{{ route('manajer.menu') }}" class="btn btn-light border-0 shadow-sm px-4 py-2"
                           style="color: #2c3e50; border-radius: 8px; font-weight: 500;">
                            <i class="fas fa-times me-2"></i>Batal
                        </a>
                        <button type="submit" class="btn text-white border-0 shadow-sm px-4 py-2"
                                style="background: linear-gradient(135deg, #f1c40f 0%, #d68910 100%); border-radius: 8px; font-weight: 500;">
                            <i class="fas fa-save me-2"></i>Update Menu
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const fotoInput = document.getElementById('fotoMenu');
                const fotoPreview = document.getElementById('fotoMenuPreview');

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
                                '<p class="small text-muted mt-1 mb-0">Preview foto menu baru</p>';
                        };
                        reader.readAsDataURL(file);
                    });
                }

                const form = document.getElementById('menuEditForm');
                const namaInput = document.getElementById('namaMenu');
                const kategoriSelect = document.getElementById('kategoriMenu');
                const hargaInput = document.getElementById('hargaMenu');
                const stokInput = document.getElementById('stokMenu');
                const submitBtn = form ? form.querySelector('button[type="submit"]') : null;

                const initialState = {
                    kategori: kategoriSelect ? kategoriSelect.value : '',
                    nama: namaInput ? namaInput.value : '',
                    harga: hargaInput ? hargaInput.value : '',
                    stok: stokInput ? stokInput.value : '',
                };

                let hasChanges = false;

                function checkChanges() {
                    const currentState = {
                        kategori: kategoriSelect ? kategoriSelect.value : '',
                        nama: namaInput ? namaInput.value : '',
                        harga: hargaInput ? hargaInput.value : '',
                        stok: stokInput ? stokInput.value : '',
                    };

                    const baseChanged = currentState.kategori !== initialState.kategori ||
                        currentState.nama !== initialState.nama ||
                        currentState.harga !== initialState.harga ||
                        currentState.stok !== initialState.stok;

                    const fotoChanged = !!(fotoInput && fotoInput.files && fotoInput.files.length > 0);

                    hasChanges = baseChanged || fotoChanged;

                    if (submitBtn) {
                        submitBtn.disabled = !hasChanges;
                    }
                }

                ['change', 'input'].forEach(function (evt) {
                    if (kategoriSelect) kategoriSelect.addEventListener(evt, checkChanges);
                    if (namaInput) namaInput.addEventListener(evt, checkChanges);
                    if (hargaInput) hargaInput.addEventListener(evt, checkChanges);
                    if (stokInput) stokInput.addEventListener(evt, checkChanges);
                });

                if (fotoInput) {
                    fotoInput.addEventListener('change', checkChanges);
                }

                checkChanges();

                if (form) {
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

                        let kategoriText = '-';
                        if (kategoriSelect && kategoriSelect.selectedIndex >= 0) {
                            const opt = kategoriSelect.options[kategoriSelect.selectedIndex];
                            kategoriText = opt ? opt.text.trim() : '-';
                        }

                        const namaText = namaInput ? namaInput.value.trim() : '-';
                        const hargaValue = hargaInput ? (hargaInput.value || '0') : '0';
                        const stokValue = stokInput ? (stokInput.value || '0') : '0';
                        const hargaFormatted = new Intl.NumberFormat('id-ID').format(Number(hargaValue));

                        const messageLines = [
                            'Simpan perubahan menu berikut?',
                            '',
                            'Nama     : ' + namaText,
                            'Kategori : ' + kategoriText,
                            'Harga    : Rp ' + hargaFormatted,
                            'Stok     : ' + stokValue + ' pcs',
                        ];

                        const doSubmit = function () {
                            form.dataset.confirmed = 'true';
                            form.submit();
                        };

                        if (typeof window.showConfirm === 'function') {
                            window.showConfirm({
                                type: 'update',
                                title: 'Konfirmasi Edit Menu',
                                message: messageLines.join('\n'),
                                confirmLabel: 'Simpan',
                                onConfirm: doSubmit,
                            });
                        } else {
                            if (confirm('Simpan perubahan menu ini?')) {
                                doSubmit();
                            }
                        }
                    });
                }
            });
        </script>
    @endpush
@endsection
