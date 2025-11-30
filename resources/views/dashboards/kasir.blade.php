@extends('layouts.dashboard')

@section('title', 'Dashboard Kasir')

@push('styles')
<style>
    .metrics-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 18px;
    }

    .metric-card {
        border-radius: 18px;
        border: 1px solid rgba(15, 23, 42, 0.08);
        background: #fff;
        box-shadow: 0 10px 18px rgba(15, 23, 42, 0.04);
    }

    .metric-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(255, 107, 53, 0.12);
        color: #ff6b35;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .metric-card .card-body {
        padding: 12px 14px;
    }

    .metric-card .card-body h3 {
        font-size: 1.2rem;
        font-weight: bold;
    }

    .quick-actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 16px;
    }

    .quick-card {
        border-radius: 16px;
        border: 1px dashed rgba(15, 23, 42, 0.15);
        padding: 12px;
        text-align: center;
        background: #fff;
    }

    .transaction-item {
        display: flex;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid rgba(148, 163, 184, 0.2);
    }

    .transaction-item:last-child {
        border-bottom: none;
    }

    .status-badge {
        display: inline-block;
        padding: 0.25em 0.4em;
        font-size: 75%;
        font-weight: 700;
        border-radius: 0.25rem;
    }

    .status-badge.success { background-color: #1cc88a; color: #fff; }
    .status-badge.pending { background-color: #f6c23e; color: #fff; }
</style>
@endpush

@section('sidebar')
    <li><a href="{{ route('kasir.dashboard') }}" class="{{ request()->routeIs('kasir.dashboard') ? 'active' : '' }}"><i class="fas fa-gauge"></i> Dashboard</a></li>
    <li><a href="{{ route('kasir.transaksi.create') }}"><i class="fas fa-plus"></i> Transaksi Baru</a></li>
    <li><a href="{{ route('kasir.pelanggan.index') }}"><i class="fas fa-users"></i> Pelanggan</a></li>
@endsection

@section('content')
    <div class="metrics-grid mb-4">
        @foreach ($metrics as $metric)
            <div class="card metric-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="card-title mb-0">{{ $metric['label'] }}</h6>
                        <div class="metric-icon">
                            <i class="fas {{ $metric['icon'] }}"></i>
                        </div>
                    </div>
                    <h3 class="fw-bold mb-0">{{ $metric['value'] }}</h3>
                    <small class="text-muted">{{ $metric['trend'] }}</small>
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
                    @php($url = isset($action['route']) ? route($action['route']) : '#')
                    <a href="{{ $url }}" class="quick-card d-block text-decoration-none text-reset">
                        <i class="fas {{ $action['icon'] }} fa-lg mb-1 text-secondary"></i>
                        <h6 class="mb-0">{{ $action['label'] }}</h6>
                        <small class="text-muted">{{ $action['desc'] ?? '' }}</small>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="mb-0">Transaksi Terbaru</h5>
                        <a href="{{ route('kasir.transaksi.index') }}" class="small">Lihat semua</a>
                    </div>
                    <div>
                        @foreach ($transactions as $trx)
                            <div class="transaction-item">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ $trx['id'] }}</h6>
                                    <small class="text-muted">{{ $trx['time'] }} • {{ $trx['method'] }}</small>
                                </div>
                                <div class="text-end">
                                    <h6 class="mb-0">{{ $trx['total'] }}</h6>
                                    <span class="status-badge {{ $trx['status'] }}">{{ ucfirst($trx['status']) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="mb-0">Grafik Penjualan Hari Ini</h5>
                            <small class="text-muted">Transaksi per jam</small>
                        </div>
                    </div>
                    <div style="height: 260px;">
                        <canvas id="kasirSalesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Metode Pembayaran</h5>
                <button class="btn btn-sm btn-outline-secondary"><i class="fas fa-sync me-2"></i>Refresh</button>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Metode</th>
                            <th>Jumlah Transaksi</th>
                            <th>Total</th>
                            <th>Persentase</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><i class="fas fa-qrcode me-2"></i>QRIS</td>
                            <td>15</td>
                            <td>Rp 1.250.000</td>
                            <td>60%</td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-money-bill-wave me-2"></i>Tunai</td>
                            <td>8</td>
                            <td>Rp 520.000</td>
                            <td>25%</td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-credit-card me-2"></i>Debit/Kredit</td>
                            <td>6</td>
                            <td>Rp 380.000</td>
                            <td>15%</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const salesData = @json($salesData ?? ['labels' => [], 'values' => []]);
    const ctx = document.getElementById('kasirSalesChart').getContext('2d');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: salesData.labels.length ? salesData.labels : ['09:00', '10:00', '11:00', '12:00', '13:00', '14:00'],
            datasets: [{
                label: 'Penjualan',
                data: salesData.values.length ? salesData.values : [250000, 450000, 380000, 520000, 680000, 420000],
                backgroundColor: 'rgba(255, 107, 53, 0.1)',
                borderColor: '#ff6b35',
                borderWidth: 2,
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: { 
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
</script>
@endpush
