@extends('layouts.app')

@section('title', 'Riwayat Pembelian Bahan')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Riwayat Pembelian Bahan</h1>
        <a href="{{ route('modal-usaha.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <!-- Filters -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('modal-usaha.pembelian-history') }}">
                <div class="row">
                    <div class="col-md-3">
                        <label for="start_date">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" value="{{ request('start_date') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="end_date">Tanggal Selesai</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" value="{{ request('end_date') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="supplier">Supplier</label>
                        <input type="text" class="form-control" id="supplier" name="supplier" value="{{ request('supplier') }}" placeholder="Cari supplier...">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        <a href="{{ route('modal-usaha.pembelian-history') }}" class="btn btn-secondary ml-2">
                            <i class="fas fa-redo"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Pembelian Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Pembelian Bahan</h6>
        </div>
        <div class="card-body">
            @if($pembelian->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Bahan Baku</th>
                                <th>Jumlah</th>
                                <th>Harga Satuan</th>
                                <th>Total Harga</th>
                                <th>Supplier</th>
                                <th>Dibuat Oleh</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pembelian as $item)
                                <tr>
                                    <td>{{ $item->tanggal_pembelian->format('d M Y') }}</td>
                                    <td>
                                        <strong>{{ $item->bahanBaku->nama_bahan ?? 'Tidak Diketahui' }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $item->keterangan }}</small>
                                    </td>
                                    <td>{{ $item->jumlah }} {{ $item->bahanBaku->satuan ?? 'unit' }}</td>
                                    <td>Rp {{ number_format($item->harga_satuan, 2) }}</td>
                                    <td class="text-danger font-weight-bold">
                                        -Rp {{ number_format($item->total_harga, 2) }}
                                    </td>
                                    <td>{{ $item->supplier ?? '-' }}</td>
                                    <td>{{ $item->manajerInput->nama_depan ?? 'System' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="font-weight-bold">
                                <td colspan="4">Total:</td>
                                <td class="text-danger">
                                    -Rp {{ number_format($pembelian->sum('total_harga'), 2) }}
                                </td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $pembelian->links() }}
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-shopping-cart fa-3x text-gray-300 mb-3"></i>
                    <p class="text-muted">Belum ada data pembelian bahan</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
