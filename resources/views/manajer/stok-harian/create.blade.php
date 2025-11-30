@extends('layouts.dashboard')

@section('title', 'Input Stok Harian Bahan Baku')

@php($activePage = 'Stok Bahan')

@section('header_icon', 'fas fa-edit')
@section('header_title', 'Input Stok Harian Bahan Baku')
@section('header_subtitle', 'Pencatatan stok fisik harian untuk audit dan kontrol kualitas.')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-edit me-2"></i>Input Stok Harian
                    <small class="text-muted ms-2">({{ \Carbon\Carbon::parse($tanggal)->format('d F Y') }})</small>
                </h4>
                <div class="d-flex gap-2">
                    <a href="{{ route('manajer.stok-rekonsiliasi', ['tanggal' => $tanggal]) }}" class="btn btn-outline-primary">
                        <i class="fas fa-balance-scale me-1"></i> Rekonsiliasi Stok
                    </a>
                    <a href="{{ route('manajer.stok-harian.index', ['tanggal' => $tanggal]) }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($bahanList->isEmpty())
            <div class="text-center py-5">
                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Belum ada data bahan baku</h5>
                <p class="text-muted">Tambahkan bahan baku terlebih dahulu sebelum melakukan input stok harian.</p>
                <a href="{{ route('manajer.bahan-baku.create') }}" class="btn btn-success">
                    <i class="fas fa-plus-circle me-2"></i>Tambah Bahan Baku
                </a>
            </div>
        @else
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Informasi Input
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="badge bg-primary me-2">
                                    <i class="fas fa-database me-1"></i>
                                </div>
                                <div>
                                    <strong>Stok Sistem:</strong> Stok real-time dari transaksi
                                </div>
                            </div>
                            <div class="d-flex align-items-center mb-3">
                                <div class="badge bg-success me-2">
                                    <i class="fas fa-clipboard-check me-1"></i>
                                </div>
                                <div>
                                    <strong>Stok Fisik:</strong> Hasil stock opname hari ini
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="badge bg-warning me-2">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                </div>
                                <div>
                                    <strong>Stok Menipis:</strong> Stok ≤ 5 unit
                                </div>
                            </div>
                            <div class="d-flex align-items-center mb-3">
                                <div class="badge bg-danger me-2">
                                    <i class="fas fa-times-circle me-1"></i>
                                </div>
                                <div>
                                    <strong>Stok Habis:</strong> Stok = 0 unit
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-3">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-edit me-2"></i>Form Input Stok Harian
                        <small class="text-muted ms-2">({{ \Carbon\Carbon::parse($tanggal)->format('d F Y') }})</small>
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('manajer.stok-harian.store') }}">
                        @csrf
                        <input type="hidden" name="tanggal" value="{{ $tanggal }}">

                        <div class="mb-4">
                            <label for="keterangan" class="form-label fw-semibold">
                                <i class="fas fa-comment me-1"></i>Keterangan Umum (opsional)
                            </label>
                            <textarea name="keterangan" id="keterangan" rows="2" class="form-control"
                                      placeholder="Catatan umum untuk stok harian hari ini...">{{ $stokHarian->keterangan ?? '' }}</textarea>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                <tr>
                                    <th style="width: 40px;">No</th>
                                    <th>Nama Bahan</th>
                                    <th style="width: 120px;" class="text-end">Stok Sistem</th>
                                    <th style="width: 140px;" class="text-end">Stok Fisik</th>
                                    <th style="width: 120px;" class="text-center">Status</th>
                                    <th style="width: 200px;">Catatan</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($bahanList as $index => $bahan)
                                    <?php
                                    $stokSistem = $bahan->stok ?? 0;
                                    $stokFisik = isset($detailMap[$bahan->id_bahan]) 
                                        ? $detailMap[$bahan->id_bahan]->stok_akhir 
                                        : '';
                                    $catatan = isset($detailMap[$bahan->id_bahan]) 
                                        ? $detailMap[$bahan->id_bahan]->catatan 
                                        : '';
                                    
                                    // Status logic
                                    $statusClass = 'text-muted';
                                    $statusText = 'Belum Input';
                                    $statusIcon = 'fas fa-clock';
                                    
                                    if ($stokFisik !== '') {
                                        $stokFisikValue = (float) $stokFisik;
                                        if ($stokFisikValue <= 0) {
                                            $statusClass = 'text-danger';
                                            $statusText = 'Habis';
                                            $statusIcon = 'fas fa-times-circle';
                                        } elseif ($stokFisikValue <= 5) {
                                            $statusClass = 'text-warning';
                                            $statusText = 'Menipis';
                                            $statusIcon = 'fas fa-exclamation-triangle';
                                        } else {
                                            $statusClass = 'text-success';
                                            $statusText = 'Aman';
                                            $statusIcon = 'fas fa-check-circle';
                                        }
                                    }
                                    ?>
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <strong>{{ $bahan->nama_bahan }}</strong>
                                            @if($bahan->keterangan)
                                                <br><small class="text-muted">{{ $bahan->keterangan }}</small>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <span class="badge bg-primary">{{ number_format($stokSistem, 2) }}</span>
                                            <br><small class="text-muted">{{ $bahan->satuan }}</small>
                                        </td>
                                        <td>
                                            <div class="input-group input-group-sm">
                                                <input type="number" 
                                                       name="stok_akhir[{{ $bahan->id_bahan }}]" 
                                                       class="form-control text-end"
                                                       step="0.01" 
                                                       min="0"
                                                       value="{{ $stokFisik }}"
                                                       placeholder="0.00">
                                                <span class="input-group-text">{{ $bahan->satuan }}</span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <span class="{{ $statusClass }}">
                                                <i class="{{ $statusIcon }} me-1"></i>{{ $statusText }}
                                            </span>
                                        </td>
                                        <td>
                                            <input type="text" 
                                                   name="catatan[{{ $bahan->id_bahan }}]" 
                                                   class="form-control form-control-sm"
                                                   value="{{ $catatan }}"
                                                   placeholder="Catatan opsional...">
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div class="small text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Input stok fisik hasil stock opname hari ini. Kosongkan jika tidak ada perubahan.
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('manajer.stok-harian.index', ['tanggal' => $tanggal]) }}" 
                                   class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-1"></i>Batal
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i>Simpan Stok Harian
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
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
    </div>
@endsection
