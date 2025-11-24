@extends('layouts.dashboard')

@section('title', 'Data Pelanggan Kasir')

@php($activePage = 'Pelanggan')

@section('content')
    <div class="container-fluid">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row mb-3">
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Total Pelanggan</h6>
                            <i class="fas fa-users text-primary"></i>
                        </div>
                        <h3 class="fw-bold mb-0">{{ $totalPelanggan ?? 0 }}</h3>
                        <small class="text-muted">Terdaftar</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Pelanggan Aktif</h6>
                            <i class="fas fa-receipt text-success"></i>
                        </div>
                        <h3 class="fw-bold mb-0">{{ $totalPelangganWithTransaksi ?? 0 }}</h3>
                        <small class="text-muted">Pernah bertransaksi</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <div class="row g-2 align-items-center">
                    <div class="col-md-9 d-flex align-items-center mb-2 mb-md-0">
                        <h5 class="mb-0"><i class="fas fa-users me-2"></i>Daftar Pelanggan</h5>
                    </div>
                    <div class="col-md-3 col-12 mb-2 mb-md-0">
                        <a href="{{ route('kasir.pelanggan.create') }}" class="btn btn-success w-100">
                            <i class="fas fa-user-plus me-2"></i>Tambah Pelanggan
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-5 col-lg-4">
                        <form method="GET" action="{{ route('kasir.pelanggan.index') }}" class="input-group position-relative">
                            <input type="text" name="search" id="pelangganSearchInput"
                                   class="form-control border-primary rounded-pill"
                                   style="padding: 10px;"
                                   placeholder="Cari nama / no. HP..."
                                   value="{{ $search }}">
                            <button class="btn btn-primary rounded-circle position-absolute end-0 top-50 translate-middle-y"
                                    style="margin-right: 5px; width: 35px; height: 35px; z-index: 10; padding: 2px;"
                                    type="submit">
                                <i class="fas fa-search"></i>
                            </button>
                        </form>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Pelanggan</th>
                                <th>No. HP</th>
                                <th>Jumlah Transaksi</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pelangganList as $index => $pelanggan)
                                <tr>
                                    <td>{{ $pelangganList->firstItem() + $index }}</td>
                                    <td>{{ $pelanggan->nama_pelanggan }}</td>
                                    <td>{{ $pelanggan->no_hp ?: '-' }}</td>
                                    <td>{{ $pelanggan->transaksi_count ?? 0 }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('kasir.pelanggan.edit', $pelanggan) }}" class="btn btn-sm btn-outline-primary me-1">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('kasir.pelanggan.destroy', $pelanggan) }}" class="d-inline"
                                              onsubmit="return confirm('Hapus pelanggan ini? Data transaksi tetap tersimpan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <i class="fas fa-users fa-3x text-muted mb-3"></i>
                                        <p class="text-muted mb-0">Belum ada data pelanggan.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white border-0">
                <div class="d-flex justify-content-end">
                    {{ $pelangganList->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
