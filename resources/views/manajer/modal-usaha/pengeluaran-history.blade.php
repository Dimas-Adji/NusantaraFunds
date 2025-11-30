@extends('layouts.app')

@section('title', 'Riwayat Pengeluaran Modal')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Riwayat Pengeluaran Modal</h1>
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
            <form method="GET" action="{{ route('modal-usaha.pengeluaran-history') }}">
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
                        <label for="tipe">Tipe Pengeluaran</label>
                        <select class="form-control" id="tipe" name="tipe">
                            <option value="">Semua</option>
                            <option value="operasional" {{ request('tipe') == 'operasional' ? 'selected' : '' }}>Operasional</option>
                            <option value="darurat" {{ request('tipe') == 'darurat' ? 'selected' : '' }}>Darurat</option>
                            <option value="investasi" {{ request('tipe') == 'investasi' ? 'selected' : '' }}>Investasi</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        <a href="{{ route('modal-usaha.pengeluaran-history') }}" class="btn btn-secondary ml-2">
                            <i class="fas fa-redo"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Pengeluaran Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Pengeluaran</h6>
        </div>
        <div class="card-body">
            @if($pengeluaran->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Keterangan</th>
                                <th>Tipe</th>
                                <th>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pengeluaran as $item)
                                <tr>
                                    <td>{{ $item->tanggal_pengeluaran->format('d M Y') }}</td>
                                    <td>{{ $item->keterangan }}</td>
                                    <td>
                                        <span class="badge badge-{{ $item->tipe == 'darurat' ? 'danger' : ($item->tipe == 'investasi' ? 'info' : 'primary') }}">
                                            {{ ucfirst($item->tipe) }}
                                        </span>
                                    </td>
                                    <td class="text-danger font-weight-bold">
                                        -Rp {{ number_format($item->jumlah, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="font-weight-bold">
                                <td colspan="3">Total:</td>
                                <td class="text-danger">
                                    -Rp {{ number_format($pengeluaran->sum('jumlah'), 2) }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $pengeluaran->links() }}
                </div>
            @else
                <div class="text-center py-4">
                    <i class="fas fa-receipt fa-3x text-gray-300 mb-3"></i>
                    <p class="text-muted">Belum ada data pengeluaran</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
