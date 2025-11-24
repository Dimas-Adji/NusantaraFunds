@extends('layouts.dashboard')

@section('title', 'Daftar Hutang Pelanggan')

@section('header_title', 'Daftar Hutang Pelanggan')
@section('header_subtitle', 'Daftar transaksi pelanggan yang masih berstatus pending (belum lunas).')

@php($activePage = 'Transaksi')

@section('content')
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-md-4 col-sm-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Total Hutang</h6>
                            <i class="fas fa-wallet text-danger"></i>
                        </div>
                        <h3 class="fw-bold mb-0">Rp {{ number_format($totalHutang ?? 0, 0, ',', '.') }}</h3>
                        <small class="text-muted">Akumulasi semua transaksi pending</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Jumlah Hutang</h6>
                            <i class="fas fa-list text-warning"></i>
                        </div>
                        <h3 class="fw-bold mb-0">{{ $jumlahHutang ?? 0 }}</h3>
                        <small class="text-muted">Transaksi pending</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <div class="row g-2 align-items-center mb-2">
                    <div class="col-12 d-flex align-items-center">
                        <h5 class="mb-3"><i class="fas fa-user-clock me-2"></i>Daftar Hutang Pelanggan</h5>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 col-lg-5 col-xl-4 col-12">
                        <form method="GET" action="{{ route('kasir.hutang.index') }}" class="input-group position-relative">
                            <input type="text" name="search" class="form-control border-primary rounded-pill"
                                   style="padding: 10px;"
                                   placeholder="Cari nama pelanggan / no. HP / ID transaksi..."
                                   value="{{ $search }}">
                            <button class="btn btn-primary rounded-circle position-absolute end-0 top-50 translate-middle-y"
                                    style="margin-right: 5px; width: 35px; height: 35px; z-index: 10; padding: 2px;"
                                    type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>ID Transaksi</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>No. HP</th>
                                <th>Total Bayar</th>
                                <th>Metode</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($hutangList as $transaksi)
                                <tr>
                                    <td>{{ $transaksi->id_transaksi }}</td>
                                    <td>{{ optional($transaksi->tanggal)->locale('id')->translatedFormat('d M Y H:i') ?? '-' }}</td>
                                    <td>{{ optional($transaksi->pelanggan)->nama_pelanggan ?? '-' }}</td>
                                    <td>{{ optional($transaksi->pelanggan)->no_hp ?: '-' }}</td>
                                    <td>Rp {{ number_format($transaksi->total_bayar ?? 0, 0, ',', '.') }}</td>
                                    <td class="text-uppercase">{{ $transaksi->metode_pembayaran }}</td>
                                    <td>
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('kasir.transaksi.show', $transaksi) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                                        <p class="text-muted mb-0">Tidak ada hutang pelanggan. Semua transaksi sudah lunas.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white border-0">
                <div class="d-flex justify-content-end">
                    {{ $hutangList->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
