@extends('layouts.dashboard')

@section('title', 'Dashboard Admin')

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

    .user-item {
        display: flex;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid rgba(148, 163, 184, 0.2);
    }

    .user-item:last-child {
        border-bottom: none;
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #ff6b35, #ff824f);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
    }

    .status-badge {
        display: inline-block;
        padding: 0.25em 0.4em;
        font-size: 75%;
        font-weight: 700;
        border-radius: 0.25rem;
    }

    .status-badge.pending { background-color: #f6c23e; color: #fff; }
    .status-badge.approved { background-color: #1cc88a; color: #fff; }
    .status-badge.rejected { background-color: #e74a3b; color: #fff; }
</style>
@endpush

@section('sidebar')
    <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fas fa-gauge"></i> Dashboard</a></li>
    <li><a href="{{ route('admin.user-verification.index') }}"><i class="fas fa-user-check"></i> Verifikasi User</a></li>
    <li><a href="#"><i class="fas fa-cogs"></i> Pengaturan</a></li>
    <li><a href="#"><i class="fas fa-chart-line"></i> Laporan</a></li>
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
                <small class="text-muted">Kelola sistem hanya dengan satu klik</small>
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
                        <h5 class="mb-0">User Menunggu Verifikasi</h5>
                        <a href="{{ route('admin.user-verification.index') }}" class="small">Lihat semua</a>
                    </div>
                    <div>
                        @foreach ($pendingUsers as $user)
                            <div class="user-item">
                                <div class="user-avatar">
                                    {{ substr($user['name'], 0, 1) }}
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ $user['name'] }}</h6>
                                    <small class="text-muted">{{ $user['email'] }}</small>
                                </div>
                                <div class="text-end">
                                    <span class="status-badge pending">{{ $user['role'] }}</span>
                                    <div><small class="text-muted">{{ $user['date'] }}</small></div>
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
                            <h5 class="mb-0">Grafik Pendaftaran User</h5>
                            <small class="text-muted">30 hari terakhir</small>
                        </div>
                    </div>
                    <div style="height: 260px;">
                        <canvas id="adminUserChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Aktivitas Sistem Terkini</h5>
                <button class="btn btn-sm btn-outline-secondary"><i class="fas fa-sync me-2"></i>Refresh</button>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Tipe</th>
                            <th>Admin</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($systemLogs as $log)
                            <tr>
                                <td class="fw-semibold">{{ $log['time'] }}</td>
                                <td><span class="badge text-bg-secondary">{{ strtoupper($log['type']) }}</span></td>
                                <td>{{ $log['actor'] }}</td>
                                <td>{{ $log['description'] }}</td>
                                <td><span class="status-badge {{ $log['status'] }}">{{ $log['status'] }}</span></td>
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
    const userData = @json($userRegistrationData);
    const ctx = document.getElementById('adminUserChart').getContext('2d');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: userData.labels,
            datasets: [{
                label: 'Pendaftaran User',
                data: userData.values,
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
                        stepSize: 1
                    }
                }
            }
        }
    });
</script>
@endpush
