@extends('layouts.dashboard')

@section('title', 'Dashboard Owner')

@push('styles')
<style>
    .metrics-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
    }

    .metric-tile {
        border-radius: 18px;
        padding: 24px;
        background: white;
        border: 1px solid rgba(15, 23, 42, 0.08);
        box-shadow: 0 15px 25px rgba(15, 23, 42, 0.05);
    }

    .branch-card {
        border-radius: 16px;
        padding: 18px;
        border: 1px solid rgba(15, 23, 42, 0.08);
        background: white;
    }

    .alert-tile {
        border-radius: 16px;
        padding: 18px;
        color: white;
    }

    .alert-tile.warning { background: linear-gradient(135deg, #f97316, #ea580c); }
    .alert-tile.success { background: linear-gradient(135deg, #22c55e, #16a34a); }
</style>
@endpush

@section('sidebar')
    <li><a href="{{ route('owner.dashboard') }}" class="{{ request()->routeIs('owner.dashboard') ? 'active' : '' }}"><i class="fas fa-gauge"></i> Dashboard</a></li>
    <li><a href="#"><i class="fas fa-chart-line"></i> Laporan</a></li>
    <li><a href="#"><i class="fas fa-store"></i> Cabang</a></li>
    <li><a href="#"><i class="fas fa-wallet"></i> Finansial</a></li>
@endsection

@section('content')
    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3 mb-4">
        <div>
            <p class="text-muted mb-1">Kinerja portofolio</p>
            <h2 class="fw-semibold mb-0">Gambaran bisnis NusantaraFunds</h2>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary"><i class="fas fa-calendar me-2"></i>Periode</button>
            <button class="btn btn-dark"><i class="fas fa-share me-2"></i>Bagikan</button>
        </div>
    </div>

    <div class="metrics-grid mb-4">
        @foreach ($metrics as $metric)
            <div class="metric-tile">
                <p class="text-muted text-uppercase small mb-1">{{ $metric['label'] }}</p>
                <h3 class="fw-semibold">{{ $metric['value'] }}</h3>
                <span class="text-muted">{{ $metric['sub'] }}</span>
            </div>
        @endforeach
    </div>

    <div class="row g-4 mb-4">
        <div class="col-xl-7">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h5 class="mb-0">Laba rugi 6 minggu</h5>
                            <small class="text-muted">Pendapatan vs pengeluaran</small>
                        </div>
                        <div class="btn-group">
                            <button class="btn btn-sm btn-outline-secondary">Mingguan</button>
                            <button class="btn btn-sm btn-outline-secondary">Bulanan</button>
                        </div>
                    </div>
                    <canvas id="ownerRevenueChart" height="140"></canvas>
                </div>
            </div>
        </div>
        <div class="col-xl-5">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="mb-0">Cabang terbaik</h5>
                        <a href="#" class="small">Lihat semua</a>
                    </div>
                    <div class="d-flex flex-column gap-3">
                        @foreach ($topBranches as $branch)
                            <div class="branch-card">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="mb-1">{{ $branch['name'] }}</h6>
                                        <small class="text-muted">Revenue</small>
                                    </div>
                                    <div class="text-end">
                                        <h6 class="fw-semibold mb-0">{{ $branch['revenue'] }}</h6>
                                        <span class="small text-success">{{ $branch['growth'] }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        @foreach ($alerts as $alert)
            <div class="col-lg-6">
                <div class="alert-tile {{ $alert['type'] }}">
                    <h6 class="mb-2">{{ $alert['title'] }}</h6>
                    <p class="mb-0">{{ $alert['desc'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
@endsection

@push('scripts')
<script>
    const revenueSeries = @json($revenueSeries);
    const expenseSeries = @json($expenseSeries);

    const ctxOwner = document.getElementById('ownerRevenueChart').getContext('2d');

    new Chart(ctxOwner, {
        type: 'line',
        data: {
            labels: ['M-6', 'M-5', 'M-4', 'M-3', 'M-2', 'M-1', 'Sekarang'],
            datasets: [
                {
                    label: 'Pendapatan (Rp Juta)',
                    data: revenueSeries,
                    borderColor: '#ff6b35',
                    backgroundColor: 'rgba(255,107,53,0.12)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.35,
                },
                {
                    label: 'Pengeluaran (Rp Juta)',
                    data: expenseSeries,
                    borderColor: '#0ea5e9',
                    backgroundColor: 'rgba(14,165,233,0.12)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.35,
                }
            ]
        },
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom' } },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: (value) => `Rp ${value} jt`
                    }
                },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@endpush
