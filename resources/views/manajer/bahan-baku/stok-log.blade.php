@extends('layouts.dashboard')

@section('title', 'Log Perubahan Stok')

@php($activePage = 'Bahan Baku')

@section('header_icon', 'fas fa-history')
@section('header_title', 'Log Perubahan Stok')
@section('header_subtitle', 'Riwayat semua perubahan stok bahan baku.')

@section('content')
    <div class="container-fluid">
        <!-- Filter Card -->
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label for="search" class="form-label fw-semibold">Cari Bahan</label>
                        <input type="text" name="search" id="search" class="form-control" 
                               placeholder="Nama bahan..." value="{{ $search }}">
                    </div>
                    
                    <div class="col-md-2">
                        <label for="tipe_transaksi" class="form-label fw-semibold">Tipe Transaksi</label>
                        <select name="tipe_transaksi" id="tipe_transaksi" class="form-select">
                            <option value="">Semua</option>
                            @foreach($tipeOptions as $key => $label)
                                <option value="{{ $key }}" @selected($tipeTransaksi === $key)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <label for="bahan_id" class="form-label fw-semibold">Bahan Spesifik</label>
                        <select name="bahan_id" id="bahan_id" class="form-select">
                            <option value="">Pilih bahan...</option>
                            @foreach($bahanOptions as $id => $nama)
                                <option value="{{ $id }}" @selected($bahanId === $id)>
                                    {{ $nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <label for="start_date" class="form-label fw-semibold">Dari Tanggal</label>
                        <input type="date" name="start_date" id="start_date" class="form-control" 
                               value="{{ $startDate }}" max="{{ now()->toDateString() }}">
                    </div>
                    
                    <div class="col-md-2">
                        <label for="end_date" class="form-label fw-semibold">Sampai Tanggal</label>
                        <input type="date" name="end_date" id="end_date" class="form-control" 
                               value="{{ $endDate }}" max="{{ now()->toDateString() }}">
                    </div>
                    
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter me-1"></i> Filter
                        </button>
                    </div>
                    
                    @if(request()->hasAny(['search', 'tipe_transaksi', 'bahan_id', 'start_date', 'end_date']))
                        <div class="col-md-1 d-flex align-items-end">
                            <a href="{{ route('manajer.stok-log') }}" class="btn btn-outline-secondary w-100">
                                <i class="fas fa-times me-1"></i> Reset
                            </a>
                        </div>
                    @endif
                </form>
            </div>
        </div>

        <!-- Main Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-history me-2"></i>Riwayat Perubahan Stok
                    </h5>
                    <div class="text-muted">
                        Menampilkan {{ $stokLogs->count() }} dari {{ $stokLogs->total() }} data
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                @if($stokLogs->isEmpty())
                    <div class="text-center py-5">
                        <i class="fas fa-history fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada data log stok</h5>
                        <p class="text-muted">Belum ada perubahan stok yang tercatat dalam sistem.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Tanggal & Waktu</th>
                                    <th>Bahan</th>
                                    <th class="text-center">Tipe</th>
                                    <th class="text-end">Perubahan</th>
                                    <th class="text-end">Stok Sebelum</th>
                                    <th class="text-end">Stok Sesudah</th>
                                    <th>User</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($stokLogs as $index => $log)
                                    <tr>
                                        <td>{{ ($stokLogs->currentPage() - 1) * $stokLogs->perPage() + $index + 1 }}</td>
                                        <td>
                                            <small class="text-muted">{{ $log->tanggal_transaksi->format('d M Y') }}</small><br>
                                            <strong>{{ $log->tanggal_transaksi->format('H:i') }}</strong>
                                        </td>
                                        <td>
                                            @if($log->bahan)
                                                <strong>{{ $log->bahan->nama_bahan }}</strong>
                                                <br><small class="text-muted">{{ strtoupper($log->bahan->satuan) }}</small>
                                            @else
                                                <span class="text-muted">Bahan dihapus</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-{{ $log->tipe_transaksi === 'penggunaan' ? 'danger' : ($log->tipe_transaksi === 'penambahan' ? 'success' : 'warning') }}">
                                                <i class="{{ $log->transaksi_icon }} me-1"></i>{{ $log->transaksi_label }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <span class="{{ $log->perubahan_color }} fw-bold">
                                                {{ $log->formatted_jumlah_perubahan }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <span class="badge bg-secondary">{{ number_format($log->stok_sebelum, 2) }}</span>
                                        </td>
                                        <td class="text-end">
                                            <span class="badge bg-primary">{{ number_format($log->stok_sesudah, 2) }}</span>
                                        </td>
                                        <td>
                                            @if($log->id_user_input)
                                                User ID: {{ $log->id_user_input }}
                                            @else
                                                <span class="text-muted">System</span>
                                            @endif
                                        </td>
                                        <td class="small">
                                            {{ $log->keterangan ?: '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <div class="card-footer bg-white border-0 py-3">
                        {{ $stokLogs->links('pagination::custom') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
