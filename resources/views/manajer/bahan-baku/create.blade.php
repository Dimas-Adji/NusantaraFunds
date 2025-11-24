@extends('layouts.dashboard')

@section('title', 'Tambah Bahan Baku')

@php($activePage = 'Stok Bahan')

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
                    <i class="fas fa-plus-circle me-2"></i>Tambah Bahan Baku
                </h4>
                <a href="{{ route('manajer.bahan-baku') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
                </a>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form id="bahanBakuCreateForm" method="POST" action="{{ route('manajer.bahan-baku.store') }}">
                    @csrf

                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="namaBahan" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-box me-2" style="color: #e67e22;"></i>Nama Bahan *
                                </label>
                                <input type="text" class="form-control border-0 shadow-sm" id="namaBahan" name="nama_bahan" required
                                       style="padding: 0.75rem; background-color: #ffffff; border-radius: 8px;"
                                       placeholder="Contoh: Beras Premium" value="{{ old('nama_bahan') }}">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="satuanBahan" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-ruler-combined me-2" style="color: #3498db;"></i>Satuan *
                                </label>
                                <input type="text" class="form-control border-0 shadow-sm" id="satuanBahan" name="satuan" required
                                       style="padding: 0.75rem; background-color: #ffffff; border-radius: 8px;"
                                       placeholder="Contoh: kg, liter" value="{{ old('satuan') }}">
                            </div>
                        </div>

                        <div class="col-md-3"></div>
                    </div>

                    <div class="row g-4 mt-0">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="keteranganBahan" class="form-label fw-semibold" style="color: #2c3e50;">
                                    <i class="fas fa-align-left me-2" style="color: #7f8c8d;"></i>Keterangan
                                </label>
                                <textarea class="form-control border-0 shadow-sm" id="keteranganBahan" name="keterangan" rows="3"
                                          style="padding: 0.75rem; background-color: #ffffff; border-radius: 8px;"
                                          placeholder="Catatan tambahan mengenai bahan baku...">{{ old('keterangan') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <a href="{{ route('manajer.bahan-baku') }}" class="btn btn-light border-0 shadow-sm px-4 py-2"
                           style="color: #2c3e50; border-radius: 8px; font-weight: 500;">
                            <i class="fas fa-times me-2"></i>Batal
                        </a>
                        <button type="submit" class="btn text-white border-0 shadow-sm px-4 py-2"
                                style="background: linear-gradient(135deg, #27ae60 0%, #1e8449 100%); border-radius: 8px; font-weight: 500;">
                            <i class="fas fa-save me-2"></i>Simpan Bahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const form = document.getElementById('bahanBakuCreateForm');

                if (!form) {
                    return;
                }

                form.addEventListener('submit', function (e) {
                    if (form.dataset.confirmed === 'true') {
                        return;
                    }

                    e.preventDefault();

                    const namaInput = document.getElementById('namaBahan');
                    const satuanInput = document.getElementById('satuanBahan');
                    const stokInput = document.getElementById('stokBahan');

                    const nama = namaInput ? namaInput.value.trim() : '-';
                    const satuan = satuanInput ? satuanInput.value.trim() : '-';
                    const stokValue = stokInput ? (stokInput.value || '0') : '0';
                    const stokFormatted = new Intl.NumberFormat('id-ID', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2,
                    }).format(Number(stokValue));

                    const messageLines = [
                        'Apakah Anda yakin ingin menambahkan bahan baku berikut?',
                        '',
                        'Nama   : ' + nama,
                        'Stok   : ' + stokFormatted + ' ' + satuan,
                    ];

                    const doSubmit = function () {
                        form.dataset.confirmed = 'true';
                        form.submit();
                    };

                    if (typeof window.showConfirm === 'function') {
                        window.showConfirm({
                            type: 'create',
                            title: 'Konfirmasi Tambah Bahan Baku',
                            message: messageLines.join('\n'),
                            confirmLabel: 'Simpan',
                            onConfirm: doSubmit,
                        });
                    } else if (confirm('Apakah Anda yakin ingin menambahkan bahan baku ini?')) {
                        doSubmit();
                    }
                });
            });
        </script>
    @endpush
@endsection
