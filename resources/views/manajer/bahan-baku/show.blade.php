@extends('layouts.dashboard')

@section('title', 'Detail Bahan Baku')

@php($activePage = 'Stok Bahan')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-box-open me-2"></i>Detail Bahan Baku
                </h4>
                <div class="d-flex gap-2">
                    <a href="{{ auth()->user()->role === 'owner' ? route('owner.bahan-baku') : route('manajer.bahan-baku') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
                    </a>
                    @if(auth()->user()->role !== 'owner')
                    <a href="{{ route('manajer.bahan-baku.edit', $bahan) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h5 class="mb-3">Informasi Utama</h5>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Nama Bahan</div>
                            <div class="col-sm-8">{{ $bahan->nama_bahan ?? '-' }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Satuan</div>
                            <div class="col-sm-8">{{ strtoupper($bahan->satuan ?? '-') }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Stok</div>
                            <div class="col-sm-8 fw-bold" style="color: #27ae60;">
                                {{ number_format($bahan->stok ?? 0, 2, ',', '.') }} {{ strtoupper($bahan->satuan ?? '') }}
                            </div>
                        </div>
                        {{-- Stok sisa kemarin sekarang dikelola melalui modul stok harian --}}
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Keterangan</div>
                            <div class="col-sm-8">{{ $bahan->keterangan ?? '-' }}</div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="mb-3">Informasi Sistem</h5>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Input Oleh</div>
                            <div class="col-sm-8">{{ optional($bahan->manajerInput)->full_name ?? '-' }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Tanggal Input</div>
                            <div class="col-sm-8">
                                {{ optional($bahan->created_at)->locale('id')->translatedFormat('l, d M Y H:i') ?? '-' }}
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Terakhir Diupdate Oleh</div>
                            <div class="col-sm-8">{{ optional($bahan->manajerUpdate)->full_name ?? '-' }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Tanggal Update Terakhir</div>
                            <div class="col-sm-8">
                                {{ optional($bahan->updated_at)->locale('id')->translatedFormat('l, d M Y H:i') ?? '-' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="mb-3 text-center">
                            <i class="fas fa-box-open me-2"></i>Ringkasan Pergerakan
                        </h5>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Total Dibeli</span>
                                <span class="fw-bold">
                                    {{ number_format($ringkasan['total_dibeli'] ?? 0, 2, ',', '.') }} {{ strtoupper($bahan->satuan ?? '') }}
                                </span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Total Dipakai</span>
                                <span class="fw-bold">
                                    {{ number_format($ringkasan['total_dipakai'] ?? 0, 2, ',', '.') }} {{ strtoupper($bahan->satuan ?? '') }}
                                </span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Saldo (Masuk - Keluar)</span>
                                <span class="fw-bold">
                                    {{ number_format($ringkasan['netto'] ?? 0, 2, ',', '.') }} {{ strtoupper($bahan->satuan ?? '') }}
                                </span>
                            </div>
                        </div>

                        <hr>

                        <h6 class="mb-2">Pembelian Terakhir</h6>
                        <div class="table-responsive mb-3">
                            <table class="table table-sm table-borderless mb-0">
                                <tbody>
                                @forelse($pembelianTerakhir ?? [] as $pembelian)
                                    <tr>
                                        <td class="text-muted" style="width: 45%;">
                                            {{ optional($pembelian->tanggal_pembelian)->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                        </td>
                                        <td class="text-end">
                                            {{ number_format($pembelian->jumlah ?? 0, 2, ',', '.') }} {{ strtoupper($bahan->satuan ?? '') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-muted small">Belum ada data pembelian.</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>

                        <h6 class="mb-2">Pemakaian Terakhir</h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-borderless mb-0">
                                <tbody>
                                @forelse($pemakaianTerakhir ?? [] as $pemakaian)
                                    <tr>
                                        <td class="text-muted" style="width: 45%;">
                                            {{ optional($pemakaian->tanggal)->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                        </td>
                                        <td class="text-end">
                                            {{ number_format($pemakaian->jumlah_digunakan ?? 0, 2, ',', '.') }} {{ strtoupper($bahan->satuan ?? '') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-muted small">Belum ada data pemakaian.</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
