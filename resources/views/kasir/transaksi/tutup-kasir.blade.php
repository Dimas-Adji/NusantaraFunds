@extends('layouts.dashboard')

@section('title', 'Tutup Kasir')

@php($activePage = 'Transaksi')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">
                                <i class="fas fa-door-closed me-2"></i>Tutup Kasir
                            </h5>
                            <p class="mb-0 text-muted small">
                                Ringkasan transaksi kasir untuk tanggal {{ $tanggalLabel ?? '-' }}.
                            </p>
                        </div>
                        <a href="{{ route('kasir.transaksi.create') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i>Kembali ke Transaksi
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-4 mb-2">
                                <div class="border rounded p-3 h-100 bg-light">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="text-muted small">Jumlah Transaksi</span>
                                        <i class="fas fa-receipt text-primary"></i>
                                    </div>
                                    <h4 class="mb-0 fw-bold">{{ $jumlahTransaksi ?? 0 }}</h4>
                                </div>
                            </div>
                            <div class="col-md-4 mb-2">
                                <div class="border rounded p-3 h-100 bg-light">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="text-muted small">Total Pendapatan</span>
                                        <i class="fas fa-money-bill-wave text-success"></i>
                                    </div>
                                    <h4 class="mb-0 fw-bold">Rp {{ number_format($totalBayar ?? 0, 0, ',', '.') }}</h4>
                                </div>
                            </div>
                            <div class="col-md-4 mb-2 d-flex align-items-stretch">
                                <div class="border rounded p-3 h-100 bg-light w-100 d-flex flex-column justify-content-between">
                                    <div>
                                        <p class="text-muted small mb-2">Setelah menekan tombol "Tutup Kasir" di bawah, semua transaksi lunas pada tanggal ini akan dijumlahkan dan dicatat sebagai satu data pendapatan.</p>
                                    </div>
                                    <form method="POST" action="{{ route('kasir.transaksi.tutup-kasir') }}" class="mt-1">
                                        @csrf
                                        <button type="submit" class="btn btn-danger w-100">
                                            <i class="fas fa-door-closed me-1"></i>Tutup Kasir & Simpan ke Pendapatan
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                <tr>
                                    <th>ID Transaksi</th>
                                    <th>Waktu</th>
                                    <th>Pelanggan</th>
                                    <th>Total Bayar</th>
                                    <th>Metode</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($transaksiList as $trx)
                                    <tr>
                                        <td>{{ $trx->id_transaksi }}</td>
                                        <td>{{ $trx->tanggal?->format('d/m/Y H:i') ?? '-' }}</td>
                                        <td>{{ optional($trx->pelanggan)->nama_pelanggan ?? '-' }}</td>
                                        <td>Rp {{ number_format($trx->total_bayar ?? 0, 0, ',', '.') }}</td>
                                        <td class="text-uppercase">{{ $trx->metode_pembayaran }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">
                                            <i class="fas fa-info-circle me-2"></i>Tidak ada transaksi lunas yang ditemukan untuk tanggal ini.
                                        </td>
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
