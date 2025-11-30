@extends('layouts.dashboard')

@section('title', 'Detail Pendapatan')

@php($activePage = 'Pendapatan')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-file-invoice-dollar me-2"></i>Detail Pendapatan
                </h4>
                <div class="d-flex gap-2">
                    <a href="{{ auth()->user()->role === 'owner' ? route('owner.pendapatan') : route('manajer.pendapatan') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Daftar
                    </a>
                    @if(auth()->user()->role !== 'owner')
                    <a href="{{ route('manajer.pendapatan.edit', $pendapatan) }}" class="btn btn-warning">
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
                                {{ $pendapatan->tanggal_pendapatan ? \Carbon\Carbon::parse($pendapatan->tanggal_pendapatan)->locale('id')->translatedFormat('l, d M Y H:i') : '-' }}
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Sumber Pendapatan</div>
                            <div class="col-sm-8">
                                <span class="badge bg-light text-dark">
                                    {{ $pendapatan->sumber_pendapatan ?? '-' }}
                                </span>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Jumlah</div>
                            <div class="col-sm-8 fw-bold text-success">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span>Rp</span>
                                    <span class="text-end">{{ number_format($pendapatan->jumlah_pendapatan, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Keterangan</div>
                            <div class="col-sm-8">{{ $pendapatan->keterangan ?? '-' }}</div>
                        </div>
                    </div>
                </div>

                @php($isKasirPendapatan = $pendapatan->id_manajer_input === null && $pendapatan->keterangan === 'Pendapatan otomatis dari tutup kasir.')
                @if($isKasirPendapatan && isset($transaksiList) && $transaksiList->isNotEmpty())
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h5 class="mb-3">
                                <i class="fas fa-cash-register me-2"></i>Rincian Transaksi Kasir
                            </h5>
                            <p class="text-muted small mb-3">
                                Daftar transaksi yang membentuk pendapatan ini, lengkap dengan kasir, pelanggan, dan total bayar.
                            </p>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead>
                                    <tr>
                                        <th>ID Transaksi</th>
                                        <th>Tanggal</th>
                                        <th>Pelanggan</th>
                                        <th>Kasir</th>
                                        <th>Total Bayar</th>
                                        <th>Metode</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($transaksiList as $trx)
                                        <tr>
                                            <td class="fw-semibold">{{ $trx->id_transaksi }}</td>
                                            <td>{{ optional($trx->tanggal)->format('d/m/Y H:i') }}</td>
                                            <td>{{ optional($trx->pelanggan)->nama_pelanggan ?? '-' }}</td>
                                            <td>{{ optional($trx->kasir)->full_name ?? '-' }}</td>
                                            <td>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span>Rp</span>
                                                    <span class="text-end">{{ number_format($trx->total_bayar, 0, ',', '.') }}</span>
                                                </div>
                                            </td>
                                            <td class="text-uppercase">{{ $trx->metode_pembayaran }}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="card border-0 shadow-sm mb-3">
                    <div class="card-body">
                        <h5 class="mb-3">Informasi Sistem</h5>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Input Oleh</div>
                            <div class="col-sm-8">
                                {{ optional($pendapatan->manajerInput)->full_name ?? '-' }}
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Tanggal Input</div>
                            <div class="col-sm-8">
                                {{ optional($pendapatan->created_at)->locale('id')->translatedFormat('l, d M Y H:i') ?? '-' }}
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Terakhir Diupdate Oleh</div>
                            <div class="col-sm-8">
                                {{ optional($pendapatan->manajerUpdate)->full_name ?? '-' }}
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-4 text-muted">Tanggal Update Terakhir</div>
                            <div class="col-sm-8">
                                {{ optional($pendapatan->updated_at)->locale('id')->translatedFormat('l, d M Y H:i') ?? '-' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="mb-3">Foto Bukti</h5>
                        @if ($pendapatan->foto_bukti_url)
                            <img src="{{ $pendapatan->foto_bukti_url }}" alt="Foto Bukti" class="img-fluid rounded mb-2">
                            <p class="small text-muted mb-0">Foto bukti pendapatan</p>
                        @else
                            <p class="text-muted mb-0">Tidak ada foto bukti yang diunggah.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
