@extends('layouts.dashboard')

@section('title', 'Detail Laporan Keuangan')

@php($activePage = 'Laporan Keuangan')

@section('content')
    <div class="container-fluid">
        <!-- Header Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1">
                            <i class="fas fa-file-invoice-dollar me-2"></i>Detail Transaksi
                        </h5>
                        <p class="text-muted mb-0">{{ $tanggal }}</p>
                    </div>
                    <a href="{{ route('manajer.laporan-keuangan.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card border-success">
                    <div class="card-body text-center py-3">
                        <div class="d-flex align-items-center justify-content-center mb-2">
                            <i class="fas fa-arrow-down text-success fa-2x me-3"></i>
                            <div class="text-start">
                                <small class="text-muted d-block">Total Pendapatan</small>
                                <strong class="text-success fs-4">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                        <small class="text-muted">{{ $jumlahPendapatan }} transaksi</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-danger">
                    <div class="card-body text-center py-3">
                        <div class="d-flex align-items-center justify-content-center mb-2">
                            <i class="fas fa-arrow-up text-danger fa-2x me-3"></i>
                            <div class="text-start">
                                <small class="text-muted d-block">Total Pengeluaran</small>
                                <strong class="text-danger fs-4">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                        <small class="text-muted">{{ $jumlahPengeluaran }} transaksi</small>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-{{ $labaRugi >= 0 ? 'success' : 'danger' }}">
                    <div class="card-body text-center py-3">
                        <div class="d-flex align-items-center justify-content-center mb-2">
                            <i class="fas fa-calculator {{ $labaRugi >= 0 ? 'text-success' : 'text-danger' }} fa-2x me-3"></i>
                            <div class="text-start">
                                <small class="text-muted d-block">Laba/Rugi</small>
                                <strong class="{{ $labaRugi >= 0 ? 'text-success' : 'text-danger' }} fs-4">
                                    Rp {{ number_format(abs($labaRugi), 0, ',', '.') }}
                                </strong>
                            </div>
                        </div>
                        <small class="text-muted">{{ $labaRugi >= 0 ? 'Laba' : 'Rugi' }}</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transaction Tables -->
        <div class="row">
            <!-- Pendapatan Table -->
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 text-success">
                            <i class="fas fa-arrow-down me-2"></i>
                            Pendapatan ({{ $pendapatan->count() }} transaksi)
                        </h6>
                    </div>
                    <div class="card-body">
                        @if($pendapatan->isEmpty())
                            <div class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted mb-0">Tidak ada data pendapatan pada tanggal ini</p>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-sm table-hover">
                                    <thead>
                                        <tr>
                                            <th>Sumber Pendapatan</th>
                                            <th class="text-end">Jumlah</th>
                                            <th class="text-center">Waktu</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($pendapatan as $item)
                                            <tr>
                                                <td>
                                                    <div>
                                                        <strong>{{ $item->sumber_pendapatan }}</strong>
                                                        @if($item->keterangan)
                                                            <br><small class="text-muted">{{ $item->keterangan }}</small>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td class="text-end">
                                                    <strong class="text-success">
                                                        Rp {{ number_format($item->jumlah_pendapatan, 0, ',', '.') }}
                                                    </strong>
                                                </td>
                                                <td class="text-center">
                                                    <small class="text-muted">
                                                        {{ \Carbon\Carbon::parse($item->created_at)->format('H:i') }}
                                                    </small>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr class="table-success">
                                            <th>Total</th>
                                            <th class="text-end">
                                                <strong class="text-success">
                                                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                                                </strong>
                                            </th>
                                            <th></th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Pengeluaran Table -->
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 text-danger">
                            <i class="fas fa-arrow-up me-2"></i>
                            Pengeluaran ({{ $pengeluaran->count() }} transaksi)
                        </h6>
                    </div>
                    <div class="card-body">
                        @if($pengeluaran->isEmpty())
                            <div class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted mb-0">Tidak ada data pengeluaran pada tanggal ini</p>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-sm table-hover">
                                    <thead>
                                        <tr>
                                            <th>Keterangan</th>
                                            <th class="text-end">Jumlah</th>
                                            <th class="text-center">Waktu</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($pengeluaran as $item)
                                            <tr>
                                                <td>
                                                    <strong>{{ $item->keterangan }}</strong>
                                                </td>
                                                <td class="text-end">
                                                    <strong class="text-danger">
                                                        Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                                                    </strong>
                                                </td>
                                                <td class="text-center">
                                                    <small class="text-muted">
                                                        {{ \Carbon\Carbon::parse($item->created_at)->format('H:i') }}
                                                    </small>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr class="table-danger">
                                            <th>Total</th>
                                            <th class="text-end">
                                                <strong class="text-danger">
                                                    Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                                                </strong>
                                            </th>
                                            <th></th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Export Options -->
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="mb-0">
                            <i class="fas fa-download me-2"></i>Export Data
                        </h6>
                        <small class="text-muted">Download data transaksi dalam berbagai format</small>
                    </div>
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-outline-success btn-sm" onclick="exportData('excel')">
                            <i class="fas fa-file-excel me-1"></i>Excel
                        </button>
                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="exportData('pdf')">
                            <i class="fas fa-file-pdf me-1"></i>PDF
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="exportData('print')">
                            <i class="fas fa-print me-1"></i>Print
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function exportData(format) {
            const date = '{{ $request->input('date') }}';
            let url = '';
            
            switch(format) {
                case 'excel':
                    url = '{{ route("manajer.laporan-keuangan.export") }}?format=excel&date=' + date;
                    break;
                case 'pdf':
                    url = '{{ route("manajer.laporan-keuangan.export") }}?format=pdf&date=' + date;
                    break;
                case 'print':
                    window.print();
                    return;
            }
            
            if (url) {
                window.open(url, '_blank');
            }
        }
    </script>
@endsection
