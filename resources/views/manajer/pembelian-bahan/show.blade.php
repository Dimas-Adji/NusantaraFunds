@extends('layouts.dashboard')

@section('title', 'Detail Pembelian Bahan')

@php($activePage = 'Pembelian Bahan')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>Detail Pembelian Bahan Baku
                </h4>
                <a href="{{ auth()->user()->role === 'owner' ? route('owner.pembelian-bahan') : route('manajer.pembelian-bahan') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Riwayat Pembelian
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

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-3">Tanggal Pembelian</dt>
                    <dd class="col-sm-9">{{ optional($items->first()->tanggal_pembelian ?? $pembelian->tanggal_pembelian)->locale('id')->translatedFormat('d M Y') ?? '-' }}</dd>

                    <dt class="col-sm-3">Jumlah Item</dt>
                    <dd class="col-sm-9">{{ $items->count() }} bahan</dd>

                    <dt class="col-sm-3">Total Transaksi</dt>
                    <dd class="col-sm-9 fw-semibold">Rp {{ number_format($totalTransaksi ?? 0, 2, ',', '.') }}</dd>

                    <dt class="col-sm-3">Keterangan Umum</dt>
                    <dd class="col-sm-9">{{ $pembelian->keterangan ?? '-' }}</dd>

                    <dt class="col-sm-3">Input Oleh</dt>
                    <dd class="col-sm-9">
                        @if($pembelian->manajerInput)
                            <span class="badge bg-light text-dark">{{ $pembelian->manajerInput->full_name }}</span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </dd>
                </dl>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0"><i class="fas fa-list-ul me-2"></i>Daftar Bahan dalam Transaksi Ini</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                        <tr>
                            <th>No</th>
                            <th>Bahan</th>
                            <th class="text-end">Jumlah</th>
                            <th class="text-end">Harga / Satuan</th>
                            <th class="text-end">Total</th>
                            <th>Keterangan</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($items as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->bahan->nama_bahan ?? '-' }} ({{ strtoupper($item->bahan->satuan ?? '') }})</td>
                                <td class="text-end">{{ number_format($item->jumlah, 2, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($item->harga_satuan, 2, ',', '.') }}</td>
                                <td class="text-end fw-semibold">Rp {{ number_format($item->total_harga, 2, ',', '.') }}</td>
                                <td>{{ $item->keterangan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Tidak ada data bahan dalam transaksi ini.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
