@extends('layouts.dashboard')

@section('title', 'Edit Keterangan Pembelian Bahan')

@php
    $activePage = 'Pembelian Bahan';
@endphp

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-edit me-2"></i>Edit Keterangan Pembelian
                </h4>
                <a href="{{ auth()->user()->role === 'owner' ? route('owner.pembelian-bahan.show', $pembelian) : route('manajer.pembelian-bahan.show', $pembelian) }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Detail
                </a>
            </div>
        </div>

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
                <form id="pembelianBahanEditForm" method="POST" action="{{ route('manajer.pembelian-bahan.update', $pembelian) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Bahan</label>
                        <input type="text" class="form-control" value="{{ $pembelian->bahan->nama_bahan ?? '-' }}" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan" rows="3" class="form-control" placeholder="Keterangan pembelian">{{ old('keterangan', $pembelian->keterangan) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Foto Bukti</label>
                        @if($pembelian->foto_bukti)
                            <div class="mb-2">
                                <img src="{{ asset('storage/pembelian_bahan/' . $pembelian->foto_bukti) }}" alt="Foto bukti" class="img-thumbnail" style="max-height: 200px;">
                            </div>
                        @endif
                        <input type="file" name="foto_bukti" class="form-control" accept="image/*">
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah foto.</small>
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        <button type="submit" id="saveButton" class="btn text-white border-0 shadow-sm px-4 py-2" disabled
                                style="background: linear-gradient(135deg, #f1c40f 0%, #d68910 100%); border-radius: 8px; font-weight: 500;">
                            <i class="fas fa-save me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const form = document.getElementById('pembelianBahanEditForm');
                const saveButton = document.getElementById('saveButton');
                const keteranganTextarea = form.querySelector('textarea[name="keterangan"]');
                const fotoBuktiInput = form.querySelector('input[name="foto_bukti"]');

                if (!form || !saveButton) {
                    return;
                }

                // Simpan nilai awal
                const originalValues = {
                    keterangan: keteranganTextarea.value.trim(),
                    foto_bukti: null // File input tidak bisa dibaca nilainya
                };

                // Fungsi untuk mengecek ada perubahan atau tidak
                function checkForChanges() {
                    const keteranganChanged = keteranganTextarea.value.trim() !== originalValues.keterangan;
                    const fotoChanged = fotoBuktiInput.files.length > 0;
                    
                    const hasChanges = keteranganChanged || fotoChanged;
                    
                    // Enable/disable button berdasarkan ada/tidaknya perubahan
                    saveButton.disabled = !hasChanges;
                    
                    // Update button opacity untuk visual feedback
                    if (hasChanges) {
                        saveButton.style.opacity = '1';
                        saveButton.style.cursor = 'pointer';
                    } else {
                        saveButton.style.opacity = '0.6';
                        saveButton.style.cursor = 'not-allowed';
                    }
                }

                // Event listener untuk deteksi perubahan
                keteranganTextarea.addEventListener('input', checkForChanges);
                fotoBuktiInput.addEventListener('change', checkForChanges);

                form.addEventListener('submit', function (e) {
                    if (form.dataset.confirmed === 'true') {
                        return;
                    }

                    e.preventDefault();

                    const messageLines = [
                        'Apakah Anda yakin ingin menyimpan perubahan keterangan pembelian?',
                        '',
                        'Perubahan ini akan diperbarui pada riwayat pembelian.',
                    ];

                    const doSubmit = function () {
                        form.dataset.confirmed = 'true';
                        form.submit();
                    };

                    if (typeof window.showConfirm === 'function') {
                        window.showConfirm({
                            type: 'update',
                            title: 'Konfirmasi Simpan Perubahan',
                            message: messageLines.join('\n'),
                            confirmLabel: 'Simpan',
                            onConfirm: doSubmit,
                        });
                    } else if (confirm(messageLines.join('\n'))) {
                        doSubmit();
                    }
                });

                // Initialize button state
                checkForChanges();
            });
        </script>
    @endpush
@endsection
