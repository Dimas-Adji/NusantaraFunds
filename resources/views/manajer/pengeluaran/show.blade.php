@extends('layouts.dashboard')

@section('title', 'Detail Pengeluaran')

@php($activePage = 'Pengeluaran')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-file-invoice-dollar me-2"></i>Detail Pengeluaran
                </h4>
                <div class="d-flex gap-2">
                    <a href="{{ auth()->user()->role === 'owner' ? route('owner.pengeluaran') : route('manajer.pengeluaran') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
                    </a>
                    @if(auth()->user()->role !== 'owner')
                    <a href="{{ route('manajer.pengeluaran.edit', $pengeluaran) }}" class="btn btn-warning">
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
                            <div class="col-sm-4 text-muted">Tanggal</div>
                            <div class="col-sm-8">
                                {{ optional($pengeluaran->tanggal)->locale('id')->translatedFormat('l, d M Y H:i') ?? '-' }}
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Kategori</div>
                            <div class="col-sm-8">
                                <span class="badge bg-light text-dark">
                                    {{ optional($pengeluaran->kategori)->nama_kategori ?? '-' }}
                                </span>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Nama Pengeluaran</div>
                            <div class="col-sm-8">{{ $pengeluaran->nama_pengeluaran ?? '-' }}</div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Jumlah</div>
                            <div class="col-sm-8 fw-bold text-danger">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span>Rp</span>
                                    <span class="text-end">{{ number_format($pengeluaran->jumlah, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Keterangan</div>
                            <div class="col-sm-8">{{ $pengeluaran->keterangan ?? '-' }}</div>
                        </div>
                    </div>
                </div>

                @if(isset($pembelianItems) && $pembelianItems->isNotEmpty())
                    <div class="card border-0 shadow-sm mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="mb-0"><i class="fas fa-shopping-cart me-2"></i>Transaksi Pembelian Bahan Terkait</h5>
                                @php($firstPembelian = $pembelianItems->first())
                                <a href="{{ auth()->user()->role === 'owner' ? route('owner.pembelian-bahan.show', $firstPembelian) : route('manajer.pembelian-bahan.show', $firstPembelian) }}" class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-eye me-1"></i>Lihat Detail Pembelian
                                </a>
                            </div>
                            <div class="row mb-1">
                                <div class="col-sm-4 text-muted">Tanggal Pembelian</div>
                                <div class="col-sm-8">
                                    {{ optional($firstPembelian->tanggal_pembelian)->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                </div>
                            </div>
                            <div class="row mb-1">
                                <div class="col-sm-4 text-muted">Jumlah Item</div>
                                <div class="col-sm-8">{{ $pembelianItems->count() }} bahan</div>
                            </div>
                            <div class="row mb-0">
                                <div class="col-sm-4 text-muted">Total Pembelian</div>
                                <div class="col-sm-8 fw-bold text-danger">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span>Rp</span>
                                        <span class="text-end">{{ number_format($pembelianTotal ?? 0, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="mb-3">Informasi Sistem</h5>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Input Oleh</div>
                            <div class="col-sm-8">
                                {{ optional($pengeluaran->manajerInput)->full_name ?? '-' }}
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Tanggal Input</div>
                            <div class="col-sm-8">
                                {{ optional($pengeluaran->created_at)->locale('id')->translatedFormat('l, d M Y H:i') ?? '-' }}
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Terakhir Diupdate Oleh</div>
                            <div class="col-sm-8">
                                {{ optional($pengeluaran->manajerUpdate)->full_name ?? '-' }}
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Tanggal Update Terakhir</div>
                            <div class="col-sm-8">
                                {{ optional($pengeluaran->updated_at)->locale('id')->translatedFormat('l, d M Y H:i') ?? '-' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="mb-3">Foto Bukti</h5>
                        @if ($pengeluaran->foto_bukti_url)
                            <img src="{{ $pengeluaran->foto_bukti_url }}" alt="Foto Bukti" class="img-fluid rounded mb-2">
                            <p class="small text-muted mb-0">Foto bukti pengeluaran</p>
                        @else
                            <p class="text-muted mb-0">Tidak ada foto bukti yang diunggah.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
