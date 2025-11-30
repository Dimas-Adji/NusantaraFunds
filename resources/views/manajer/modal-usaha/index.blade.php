@extends('layouts.app')

@section('title', 'Modal Usaha')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Modal Usaha</h1>
    </div>

    <!-- Modal Statistics Cards -->
    <div class="row">
        <!-- Total Modal Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Modal</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp {{ number_format($modal->jumlah_modal, 2) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-wallet fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Terpakai Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Modal Terpakai</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp {{ number_format($modal->modal_terpakai, 2) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sisa Modal Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Sisa Modal</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp {{ number_format($modal->sisa_modal, 2) }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-piggy-bank fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Persentase Terpakai Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                % Terpakai</div>
                            <div class="row no-gutters align-items-center">
                                <div class="col-auto">
                                    <div class="h5 mb-0 mr-3 font-weight-bold text-gray-800">
                                        {{ number_format(($modal->modal_terpakai / $modal->jumlah_modal) * 100, 1) }}%
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="progress progress-sm mr-2">
                                        <div class="progress-bar bg-info" role="progressbar" 
                                             style="width: {{ ($modal->modal_terpakai / $modal->jumlah_modal) * 100 }}%"
                                             aria-valuenow="{{ ($modal->modal_terpakai / $modal->jumlah_modal) * 100 }}" 
                                             aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-pie fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 3 Months Limit Cards -->
    <div class="row">
        <!-- Pengeluaran 3 Bulan -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Limit Pengeluaran (3 Bulan)</h6>
                    <span class="text-xs">Batas: Rp 60.00</span>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Total Pengeluaran:</span>
                            <strong>Rp {{ number_format($stats['total_pengeluaran_3bulan'], 2) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Sisa Limit:</span>
                            <strong class="text-success">Rp {{ number_format($stats['sisa_limit_pengeluaran'], 2) }}</strong>
                        </div>
                    </div>
                    <div class="progress">
                        <div class="progress-bar {{ $stats['total_pengeluaran_3bulan'] >= 60 ? 'bg-danger' : ($stats['total_pengeluaran_3bulan'] >= 40 ? 'bg-warning' : 'bg-success') }}" 
                             role="progressbar" style="width: {{ min(($stats['total_pengeluaran_3bulan'] / 60) * 100, 100) }}%"
                             aria-valuenow="{{ $stats['total_pengeluaran_3bulan'] }}" aria-valuemin="0" aria-valuemax="60">
                            {{ number_format(($stats['total_pengeluaran_3bulan'] / 60) * 100, 1) }}%
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pembelian 3 Bulan -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Limit Pembelian Bahan (3 Bulan)</h6>
                    <span class="text-xs">Batas: Rp 60.00</span>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Total Pembelian:</span>
                            <strong>Rp {{ number_format($stats['total_pembelian_3bulan'], 2) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span>Sisa Limit:</span>
                            <strong class="text-success">Rp {{ number_format($stats['sisa_limit_pembelian'], 2) }}</strong>
                        </div>
                    </div>
                    <div class="progress">
                        <div class="progress-bar {{ $stats['total_pembelian_3bulan'] >= 60 ? 'bg-danger' : ($stats['total_pembelian_3bulan'] >= 40 ? 'bg-warning' : 'bg-success') }}" 
                             role="progressbar" style="width: {{ min(($stats['total_pembelian_3bulan'] / 60) * 100, 100) }}%"
                             aria-valuenow="{{ $stats['total_pembelian_3bulan'] }}" aria-valuemin="0" aria-valuemax="60">
                            {{ number_format(($stats['total_pembelian_3bulan'] / 60) * 100, 1) }}%
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Aksi Modal Usaha</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-2">
                            <button type="button" class="btn btn-primary btn-block" data-toggle="modal" data-target="#addPengeluaranModal">
                                <i class="fas fa-minus-circle"></i> Tambah Pengeluaran
                            </button>
                        </div>
                        <div class="col-md-3 mb-2">
                            <button type="button" class="btn btn-success btn-block" data-toggle="modal" data-target="#addPembelianModal">
                                <i class="fas fa-shopping-cart"></i> Beli Bahan Baku
                            </button>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('modal-usaha.pengeluaran-history') }}" class="btn btn-info btn-block">
                                <i class="fas fa-history"></i> Riwayat Pengeluaran
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('modal-usaha.pembelian-history') }}" class="btn btn-warning btn-block">
                                <i class="fas fa-receipt"></i> Riwayat Pembelian
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="row">
        <!-- Recent Pengeluaran -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Pengeluaran Terbaru</h6>
                </div>
                <div class="card-body">
                    @if($recentPengeluaran->count() > 0)
                        @foreach($recentPengeluaran as $pengeluaran)
                            <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                <div>
                                    <div class="font-weight-bold">{{ $pengeluaran->keterangan }}</div>
                                    <small class="text-muted">{{ $pengeluaran->tanggal_pengeluaran->format('d M Y') }} - {{ ucfirst($pengeluaran->tipe) }}</small>
                                </div>
                                <div class="text-danger font-weight-bold">
                                    -Rp {{ number_format($pengeluaran->jumlah, 2) }}
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted text-center">Belum ada pengeluaran</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Pembelian -->
        <div class="col-xl-6 col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Pembelian Bahan Terbaru</h6>
                </div>
                <div class="card-body">
                    @if($recentPembelian->count() > 0)
                        @foreach($recentPembelian as $pembelian)
                            <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                <div>
                                    <div class="font-weight-bold">{{ $pembelian->bahanBaku->nama_bahan ?? 'Bahan tidak dikenal' }}</div>
                                    <small class="text-muted">{{ $pembelian->tanggal_pembelian->format('d M Y') }} - {{ $pembelian->jumlah }} {{ $pembelian->bahanBaku->satuan ?? 'unit' }}</small>
                                </div>
                                <div class="text-danger font-weight-bold">
                                    -Rp {{ number_format($pembelian->total_harga, 2) }}
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p class="text-muted text-center">Belum ada pembelian bahan</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Pengeluaran Modal -->
<div class="modal fade" id="addPengeluaranModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Pengeluaran</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('modal-usaha.add-pengeluaran') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="jumlah">Jumlah Pengeluaran</label>
                        <input type="number" step="0.01" class="form-control" id="jumlah" name="jumlah" required>
                        <small class="form-text text-muted">Sisa modal: Rp {{ number_format($modal->sisa_modal, 2) }}</small>
                    </div>
                    <div class="form-group">
                        <label for="keterangan">Keterangan</label>
                        <textarea class="form-control" id="keterangan" name="keterangan" rows="3" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="tipe">Tipe Pengeluaran</label>
                        <select class="form-control" id="tipe" name="tipe" required>
                            <option value="operasional">Operasional</option>
                            <option value="darurat">Darurat</option>
                            <option value="investasi">Investasi</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="tanggal_pengeluaran">Tanggal</label>
                        <input type="date" class="form-control" id="tanggal_pengeluaran" name="tanggal_pengeluaran" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Pembelian Modal -->
<div class="modal fade" id="addPembelianModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Beli Bahan Baku</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('modal-usaha.add-pembelian') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="id_bahan">Bahan Baku</label>
                        <select class="form-control" id="id_bahan" name="id_bahan" required>
                            <option value="">Pilih Bahan</option>
                            @foreach(App\Models\BahanBaku::all() as $bahan)
                                <option value="{{ $bahan->id_bahan }}">{{ $bahan->nama_bahan }} ({{ $bahan->satuan }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="jumlah">Jumlah</label>
                        <input type="number" step="0.01" class="form-control" id="jumlah" name="jumlah" required>
                    </div>
                    <div class="form-group">
                        <label for="harga_satuan">Harga Satuan</label>
                        <input type="number" step="0.01" class="form-control" id="harga_satuan" name="harga_satuan" required>
                    </div>
                    <div class="form-group">
                        <label for="supplier">Supplier (Opsional)</label>
                        <input type="text" class="form-control" id="supplier" name="supplier">
                    </div>
                    <div class="form-group">
                        <label for="keterangan_pembelian">Keterangan (Opsional)</label>
                        <textarea class="form-control" id="keterangan_pembelian" name="keterangan" rows="2"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="tanggal_pembelian">Tanggal</label>
                        <input type="date" class="form-control" id="tanggal_pembelian" name="tanggal_pembelian" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
