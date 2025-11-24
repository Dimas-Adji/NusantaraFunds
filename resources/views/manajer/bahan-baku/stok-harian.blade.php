@extends('layouts.dashboard')

@section('title', 'Stok Harian Bahan Baku')

@php($activePage = 'Stok Bahan')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-clipboard-list me-2"></i>Stok Harian Bahan Baku
                </h4>
                <a href="{{ route('manajer.bahan-baku') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar Bahan
                </a>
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

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <form method="GET" action="{{ route('manajer.stok-harian') }}" class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label for="tanggal" class="form-label fw-semibold">Tanggal</label>
                        <input type="date" id="tanggal" name="tanggal" class="form-control"
                               value="{{ $tanggal }}">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary mt-3 mt-md-0">
                            <i class="fas fa-sync-alt me-1"></i>Tampilkan
                        </button>
                    </div>
                    <div class="col-md-5 text-md-end">
                        @if($stokHarian)
                            <div class="small text-muted">
                                Terakhir disimpan:
                                {{ optional($stokHarian->updated_at)->locale('id')->translatedFormat('l, d M Y H:i') ?? '-' }}
                            </div>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form method="POST" action="{{ route('manajer.stok-harian.store') }}">
                    @csrf

                    <input type="hidden" name="tanggal" value="{{ $tanggal }}">

                    <div class="mb-3">
                        <label for="keterangan" class="form-label fw-semibold">Keterangan (opsional)</label>
                        <textarea name="keterangan" id="keterangan" rows="2" class="form-control"
                                  placeholder="Catatan umum stok hari ini..."></textarea>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                            <tr>
                                <th style="width: 60px;">No</th>
                                <th>Nama Bahan</th>
                                <th>Satuan</th>
                                <th style="width: 180px;" class="text-end">Stok Akhir</th>
                                <th>Catatan</th>
                            </tr>
                            </thead>
                            <tbody>
                            @php($no = 1)
                            @forelse($bahanList as $bahan)
                                @php($detail = $detailMap[$bahan->id_bahan] ?? null)
                                <tr>
                                    <td>{{ $no++ }}</td>
                                    <td>{{ $bahan->nama_bahan }}</td>
                                    <td>{{ strtoupper($bahan->satuan) }}</td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <input type="number" step="0.01" min="0"
                                                   name="stok_akhir[{{ $bahan->id_bahan }}]"
                                                   class="form-control text-end"
                                                   placeholder="0"
                                                   value="{{ old('stok_akhir.' . $bahan->id_bahan, optional($detail)->stok_akhir) }}">
                                            <span class="input-group-text">{{ $bahan->satuan }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="text" name="catatan[{{ $bahan->id_bahan }}]"
                                               class="form-control form-control-sm"
                                               placeholder="Catatan (opsional)"
                                               value="{{ old('catatan.' . $bahan->id_bahan, optional($detail)->catatan) }}">
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <i class="fas fa-boxes fa-3x text-muted mb-3"></i>
                                        <p class="text-muted mb-0">Belum ada data bahan baku.</p>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3 d-flex justify-content-end">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-1"></i>Simpan Stok Harian
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
