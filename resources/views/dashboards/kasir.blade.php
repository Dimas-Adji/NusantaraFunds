@extends('layouts.dashboard')

@section('title', 'Dashboard Kasir')

@push('styles')
<style>
    .metrics-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 18px;
    }

    .metric-card {
        border-radius: 16px;
        border: 1px solid rgba(15, 23, 42, 0.08);
        background: #fff;
        box-shadow: 0 10px 20px rgba(15, 23, 42, 0.06);
    }

    .metric-icon {
        width: 44px;
        height: 44px;
        border-radius: 14px;
        background: rgba(255, 107, 53, 0.15);
        color: #ff6b35;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .quick-actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
    }

    .quick-card {
        border-radius: 16px;
        padding: 18px;
        border: 1px solid rgba(15, 23, 42, 0.08);
        background: #fff;
    }

    .status-badge {
        border-radius: 999px;
        padding: 4px 12px;
    }
</style>
@endpush

@section('sidebar')
    <li><a href="{{ route('kasir.dashboard') }}" class="{{ request()->routeIs('kasir.dashboard') ? 'active' : '' }}"><i class="fas fa-gauge"></i> Dashboard</a></li>
    <li><a href="#"><i class="fas fa-plus"></i> Transaksi Baru</a></li>
    <li><a href="#"><i class="fas fa-users"></i> Pelanggan</a></li>
@endsection

@section('content')
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3 mb-4">
        <div>
            <p class="text-muted mb-1">Ringkasan kasir</p>
            <h2 class="fw-semibold mb-0">Aktivitas transaksi hari ini</h2>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary"><i class="fas fa-filter me-2"></i>Filter</button>
            <button class="btn btn-dark"><i class="fas fa-plus me-2"></i>Transaksi</button>
        </div>
    </div>

    <div class="metrics-grid mb-4">
        @foreach ($metrics as $metric)
            <div class="card metric-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <p class="text-uppercase small text-muted mb-1">{{ $metric['label'] }}</p>
                            <h3 class="fw-semibold mb-0">{{ $metric['value'] }}</h3>
                            <small class="text-muted">{{ $metric['trend'] }}</small>
                        </div>
                        <div class="metric-icon">
                            <i class="fas {{ $metric['icon'] }}"></i>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Aksi Cepat</h5>
                <small class="text-muted">Selesaikan tugas rutin lebih cepat</small>
            </div>
            <div class="quick-actions-grid">
                @foreach ($quickActions as $action)
                    <div class="quick-card">
                        <i class="fas {{ $action['icon'] }} fa-lg text-secondary mb-2"></i>
                        <h6 class="mb-1">{{ $action['label'] }}</h6>
                        <small class="text-muted">{{ $action['desc'] }}</small>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Transaksi terbaru</h5>
                <button class="btn btn-sm btn-outline-secondary"><i class="fas fa-download me-2"></i>Ekspor</button>
            </div>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>ID Transaksi</th>
                            <th>Waktu</th>
                            <th>Total</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transactions as $trx)
                            <tr>
                                <td class="fw-semibold">{{ $trx['id'] }}</td>
                                <td>{{ $trx['time'] }}</td>
                                <td>{{ $trx['total'] }}</td>
                                <td>{{ $trx['method'] }}</td>
                                <td>
                                    <span class="status-badge badge text-bg-{{ $trx['status'] === 'success' ? 'success' : 'warning' }}">
                                        {{ ucfirst($trx['status']) }}
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-secondary"><i class="fas fa-eye"></i></button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
