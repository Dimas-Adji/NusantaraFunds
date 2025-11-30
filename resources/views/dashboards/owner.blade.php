@extends('layouts.dashboard')

@section('title', 'Dashboard Owner')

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

    .inventory-table td,
    .inventory-table th {
        vertical-align: middle;
    }

    .menu-item {
        display: flex;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid rgba(148, 163, 184, 0.2);
    }

    .menu-item:last-child {
        border-bottom: none;
    }

    .menu-item img {
        width: 70px;
        height: 70px;
        border-radius: 12px;
        object-fit: cover;
    }
</style>
@endpush

@section('sidebar')
    <li><a href="{{ route('owner.dashboard') }}" class="{{ request()->routeIs('owner.dashboard') ? 'active' : '' }}"><i class="fas fa-gauge"></i> Dashboard</a></li>
    <li><a href="{{ route('owner.laporan-keuangan.index') }}"><i class="fas fa-chart-line"></i> Laporan Keuangan</a></li>
    <li><a href="{{ route('owner.rekap-laba-rugi') }}"><i class="fas fa-scale-balanced"></i> Rekap Laba Rugi</a></li>
    <li><a href="{{ route('owner.modal') }}"><i class="fas fa-wallet"></i> Modal & Investasi</a></li>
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
                <h5 class="mb-0">Aksi Cepat Owner</h5>
                <small class="text-muted">Akses cepat ke modul strategis</small>
            </div>
            <div class="quick-actions-grid">
                @foreach ($quickActions as $action)
                    @php($url = isset($action['route']) ? route($action['route']) : '#')
                    <a href="{{ $url }}" class="quick-card d-block text-decoration-none text-reset">
                        <i class="fas {{ $action['icon'] }} fa-lg mb-1 text-secondary"></i>
                        <h6 class="mb-0">{{ $action['label'] }}</h6>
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
                        <h5 class="mb-0">Menu terlaris</h5>
                        <span class="small text-muted">7 hari terakhir</span>
                    </div>
                    <div>
                        @foreach ($topMenus as $menu)
                            <div class="menu-item">
                                <img src="{{ $menu['image'] }}" alt="Menu">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ $menu['name'] }}</h6>
                                    <small class="text-muted">{{ $menu['price'] }}</small>
                                </div>
                                <span class="text-muted small">{{ $menu['sales'] }}</span>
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
                            <h5 class="mb-0">Grafik Pendapatan</h5>
                            <small class="text-muted">7 hari terakhir</small>
                        </div>
                    </div>
                    <div style="height: 260px;">
                        <canvas id="ownerRevenueChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Stok kritis</h5>
                <button class="btn btn-sm btn-outline-secondary" type="button"><i class="fas fa-cart-plus me-2"></i>Order</button>
            </div>
            <div class="table-responsive">
                <table class="table inventory-table">
                    <thead>
                        <tr>
                            <th>Nama Bahan</th>
                            <th>Satuan</th>
                            <th>Stok</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($inventory as $item)
                            <tr>
                                <td class="fw-semibold">{{ $item['name'] }}</td>
                                <td>{{ $item['unit'] }}</td>
                                <td>
                                    <div class="progress" role="progressbar" aria-valuenow="{{ ($item['stock'] / $item['capacity']) * 100 }}" aria-valuemin="0" aria-valuemax="100" style="height: 6px;">
                                        <div class="progress-bar bg-{{ $item['status'] === 'Habis' ? 'danger' : ($item['status'] === 'Menipis' ? 'warning' : 'success') }}" style="width: {{ ($item['stock'] / $item['capacity']) * 100 }}%"></div>
                                    </div>
                                    <small class="text-muted">{{ $item['stock'] }} / {{ $item['capacity'] }} {{ $item['unit'] }}</small>
                                </td>
                                <td><span class="badge text-bg-{{ $item['status'] === 'Habis' ? 'danger' : ($item['status'] === 'Menipis' ? 'warning' : 'success') }}">{{ $item['status'] }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const revenueDataOwner = @json($revenueSeries);
    const ctxOwner = document.getElementById('ownerRevenueChart').getContext('2d');

    new Chart(ctxOwner, {
        type: 'bar',
        data: {
            labels: revenueDataOwner.labels,
            datasets: [{
                label: 'Pendapatan',
                data: revenueDataOwner.values,
                backgroundColor: '#ff6b35',
                borderRadius: 12,
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: value => 'Rp ' + Number(value).toLocaleString('id-ID')
                    }
                }
            }
        }
    });
</script>
@endpush
