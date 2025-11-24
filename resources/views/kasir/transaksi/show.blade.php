@extends('layouts.dashboard')

@section('title', 'Detail Transaksi Kasir')

@php($activePage = 'Transaksi')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-md-8 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-file-invoice me-2"></i>Detail Transaksi</h5>
                        <a href="{{ route('kasir.transaksi.index') }}" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="row mb-2">
                            <div class="col-sm-6">
                                <div class="mb-1 small text-muted">ID Transaksi</div>
                                <div class="fw-semibold">{{ $transaksi->id_transaksi }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-1 small text-muted">Tanggal</div>
                                <div class="fw-semibold">{{ optional($transaksi->tanggal)->format('d/m/Y H:i') }}</div>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-6">
                                <div class="mb-1 small text-muted">Pelanggan</div>
                                <div class="fw-semibold">{{ $transaksi->pelanggan->nama_pelanggan ?? '-' }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-1 small text-muted">No. HP</div>
                                <div class="fw-semibold">{{ $transaksi->pelanggan->no_hp ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-6">
                                <div class="mb-1 small text-muted">Kasir</div>
                                <div class="fw-semibold">{{ $transaksi->kasir->full_name ?? '-' }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div class="mb-1 small text-muted">Metode Pembayaran</div>
                                <div class="fw-semibold text-uppercase">{{ $transaksi->metode_pembayaran }}</div>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-sm-6">
                                <div class="mb-1 small text-muted">Status Pembayaran</div>
                                @php($status = $transaksi->status_pembayaran)
                                <span class="badge text-bg-{{ $status === 'lunas' ? 'success' : 'warning' }}">
                                    {{ ucfirst($status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white">
                        <h6 class="mb-0"><i class="fas fa-receipt me-2"></i>Ringkasan Pembayaran</h6>
                    </div>
                    <div class="card-body">
                        @php($totalDiskonMenu = $transaksi->details->sum('diskon_menu'))
                        <div class="d-flex justify-content-between mb-1">
                            <span>Total Harga</span>
                            <span>Rp {{ number_format($transaksi->total_sebelum_diskon, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Diskon Menu</span>
                            <span>-Rp {{ number_format($totalDiskonMenu, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Diskon Total</span>
                            <span>-Rp {{ number_format($transaksi->diskon_total, 0, ',', '.') }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold mb-3">
                            <span>Total Bayar</span>
                            <span>Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</span>
                        </div>
                        <a href="{{ route('kasir.transaksi.struk', $transaksi) }}" target="_blank" class="btn btn-primary w-100">
                            <i class="fas fa-print me-1"></i>Cetak Struk
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="fas fa-list-ul me-2"></i>Item Transaksi</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                        <tr>
                            <th>Menu</th>
                            <th>Harga Satuan</th>
                            <th>Qty</th>
                            <th>Diskon Menu</th>
                            <th>Subtotal</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($transaksi->details as $detail)
                            <tr>
                                <td>{{ $detail->menu->nama_menu ?? '-' }}</td>
                                <td>Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                <td>{{ $detail->jumlah }}</td>
                                <td>Rp {{ number_format($detail->diskon_menu, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">Tidak ada item transaksi.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
