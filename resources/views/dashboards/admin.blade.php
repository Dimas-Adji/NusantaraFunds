@php($activePage = 'dashboard')
@php($bodyClass = 'admin-dashboard')
@extends('layouts.dashboard')

@section('title', 'Dashboard Admin')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.1/css/jquery.dataTables.min.css">
<style>
    .admin-dashboard {
        background-color: #f8f9fc;
    }

    .stat-card {
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        height: 100%;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
    }

    .stat-label {
        font-size: 0.85rem;
        color: #6c757d;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }

    .stat-value {
        font-size: 1.75rem;
        font-weight: 700;
        margin-bottom: 0.75rem;
    }

    .stat-change {
        font-size: 0.75rem;
        font-weight: 600;
    }

    .stat-change.positive { color: #28a745; }
    .stat-change.negative { color: #dc3545; }

    .stat-icon {
        font-size: 1.5rem;
        opacity: 0.2;
    }

    .quick-actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
        gap: 1rem;
        padding: 1rem;
    }

    .quick-action-card {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 1.5rem 1rem;
        border-radius: 8px;
        text-align: center;
        color: #fff;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .quick-action-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .quick-action-card.verify { background: linear-gradient(135deg, #4e73df 0%, #224abe 100%); }
    .quick-action-card.backup { background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%); }
    .quick-action-card.logs { background: linear-gradient(135deg, #36b9cc 0%, #258391 100%); }
    .quick-action-card.roles { background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%); }
    .quick-action-card.reports { background: linear-gradient(135deg, #e74a3b 0%, #be2617 100%); }
    .quick-action-card.audit { background: linear-gradient(135deg, #858796 0%, #60616f 100%); }

    .quick-action-icon {
        font-size: 2rem;
        margin-bottom: 0.75rem;
        opacity: 0.8;
    }

    .quick-action-title {
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .quick-action-desc {
        font-size: 0.75rem;
        opacity: 0.8;
        margin-bottom: 0;
    }

    .chart-container {
        position: relative;
        height: 300px;
        width: 100%;
    }

    .activity-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .activity-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #e3e6f0;
    }

    .activity-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .activity-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .status-badge {
        display: inline-block;
        padding: 0.25em 0.4em;
        font-size: 75%;
        font-weight: 700;
        border-radius: 0.25rem;
    }

    .status-badge.available { background-color: #1cc88a; color: #fff; }
    .status-badge.low { background-color: #f6c23e; color: #fff; }
    .status-badge.out { background-color: #e74a3b; color: #fff; }

    @media (max-width: 768px) {
        .quick-actions-grid { grid-template-columns: repeat(2, 1fr); }
        .stat-value { font-size: 1.5rem; }
    }

    @media (max-width: 576px) {
        .quick-actions-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
    <div class="container-fluid">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Dashboard Admin</h1>
            <div class="d-flex">
                <button class="btn btn-sm btn-outline-secondary me-2">
                    <i class="fas fa-download fa-sm"></i> Generate Report
                </button>
                <button class="btn btn-sm btn-primary">
                    <i class="fas fa-cog fa-sm"></i> Pengaturan Sistem
                </button>
            </div>
        </div>

        <div class="row g-3 mb-4">
            @foreach ($metrics as $metric)
                <div class="col-6 col-md-6 col-lg-3">
                    <div class="card stat-card">
                        <div class="card-body">
                            <p class="stat-label">{{ $metric['label'] }}</p>
                            <h3 class="stat-value">{{ $metric['value'] }}</h3>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="stat-change {{ $metric['trend_type'] ?? 'positive' }}">
                                    {!! $metric['trend'] !!}
                                </span>
                                <i class="fas {{ $metric['icon'] }} stat-icon"></i>
                            </div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $metric['progress'] ?? '65%' }}" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <small class="text-muted">{{ $metric['subtext'] ?? 'Performa terbaru' }}</small>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="card mb-4">
            <div class="card-header quick-actions-header">
                <h5 class="card-title mb-0">Aksi Cepat</h5>
            </div>
            <div class="card-body p-0">
                <div class="quick-actions-grid">
                    @foreach ($quickActions as $action)
                        <a href="#" class="quick-action-card {{ $action['variant'] }}">
                            <div class="quick-action-icon">
                                <i class="w {{ $action['icon'] }}"></i>
                            </div>
                            <h6 class="quick-action-title">{{ $action['label'] }}</h6>
                            <p class="quick-action-desc">{{ $action['desc'] }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-lg-8">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Pendaftaran Pengguna</h5>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                30 Hari Terakhir
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item active" href="#">30 Hari Terakhir</a></li>
                                <li><a class="dropdown-item" href="#">Bulan Ini</a></li>
                                <li><a class="dropdown-item" href="#">Bulan Lalu</a></li>
                                <li><a class="dropdown-item" href="#">Tahun Ini</a></li>
                                <li><a class="dropdown-item" href="#">Kustom</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="chart-container">
                            <canvas id="userRegistrationChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Aktivitas Terkini</h5>
                        <button class="btn btn-sm btn-outline-secondary">Lihat Semua</button>
                    </div>
                    <div class="card-body pt-0">
                        <div class="activity-list">
                            <div class="activity-item">
                                <div class="activity-icon bg-primary"><i class="fas fa-user-plus"></i></div>
                                <div class="activity-content">
                                    <h6>Pengguna Baru</h6>
                                    <p>John Doe mendaftar sebagai manajer</p>
                                    <small class="text-muted">5 menit lalu</small>
                                </div>
                            </div>
                            <div class="activity-item">
                                <div class="activity-icon bg-success"><i class="fas fa-check-circle"></i></div>
                                <div class="activity-content">
                                    <h6>Verifikasi Selesai</h6>
                                    <p>Jane Smith disetujui sebagai kasir</p>
                                    <small class="text-muted">1 jam lalu</small>
                                </div>
                            </div>
                            <div class="activity-item">
                                <div class="activity-icon bg-warning"><i class="fas fa-exclamation-triangle"></i></div>
                                <div class="activity-content">
                                    <h6>Percobaan Login</h6>
                                    <p>5 percobaan login gagal ke akun admin</p>
                                    <small class="text-muted">3 jam lalu</small>
                                </div>
                            </div>
                            <div class="activity-item">
                                <div class="activity-icon bg-info"><i class="fas fa-cog"></i></div>
                                <div class="activity-content">
                                    <h6>Perubahan Sistem</h6>
                                    <p>Pengaturan keamanan diperbarui</p>
                                    <small class="text-muted">5 jam lalu</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Verifikasi Pengguna Tertunda</h5>
                <div>
                    <button class="btn btn-sm btn-outline-secondary me-2" data-bs-toggle="tooltip" title="Export Data">
                        <i class="fas fa-download"></i>
                    </button>
                    <button class="btn btn-sm btn-primary">
                        <i class="fas fa-sync-alt me-1"></i> Refresh
                    </button>
                </div>
            </div>
            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table table-hover" id="pendingUsersTable">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Email</th>
                                <th>No. HP</th>
                                <th>Role Diminta</th>
                                <th>Tanggal Daftar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pendingUsers as $pending)
                                <tr>
                                    <td>{{ $pending['name'] }}</td>
                                    <td>{{ $pending['username'] }}</td>
                                    <td>{{ $pending['email'] }}</td>
                                    <td>{{ $pending['phone'] ?? '—' }}</td>
                                    <td><span class="badge bg-info">{{ $pending['role'] }}</span></td>
                                    <td>{{ $pending['date'] }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-success me-1" data-bs-toggle="tooltip" title="Setujui">
                                            <i class="fas fa-check"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" data-bs-toggle="tooltip" title="Tolak">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Log Sistem</h5>
                <div class="input-group input-group-sm" style="width: 200px;">
                    <input type="text" class="form-control" placeholder="Cari log...">
                    <button class="btn btn-outline-secondary" type="button">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover" id="systemLogsTable">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Tipe</th>
                                <th>Admin</th>
                                <th>Deskripsi</th>
                                <th>Referensi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($systemLogs as $log)
                                <tr>
                                    <td>{{ $log['time'] }}</td>
                                    <td><span class="badge bg-secondary">{{ strtoupper($log['type']) }}</span></td>
                                    <td>{{ $log['actor'] }}</td>
                                    <td>{{ $log['description'] }}</td>
                                    <td>{{ $log['reference'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('userRegistrationChart').getContext('2d');
        const userChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['1 Okt', '5 Okt', '10 Okt', '15 Okt', '20 Okt', '25 Okt', '30 Okt'],
                datasets: [{
                    label: 'Pendaftaran Pengguna',
                    data: [5, 8, 12, 6, 15, 10, 7],
                    backgroundColor: 'rgba(78, 115, 223, 0.05)',
                    borderColor: 'rgba(78, 115, 223, 1)',
                    pointBackgroundColor: 'rgba(78, 115, 223, 1)',
                    pointBorderColor: '#fff',
                    pointHoverBackgroundColor: '#fff',
                    pointHoverBorderColor: 'rgba(78, 115, 223, 1)',
                    borderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    tension: 0.3,
                    fill: true
                }]
            },
            options: {
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        callbacks: {
                            label: (context) => `${context.parsed.y} pengguna baru`
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { drawBorder: false, color: 'rgba(0, 0, 0, 0.05)' }
                    },
                    x: { grid: { display: false, drawBorder: false } }
                }
            }
        });

        $('#pendingUsersTable').DataTable({
            responsive: true,
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.1/i18n/id.json'
            }
        });

        $('#systemLogsTable').DataTable({
            responsive: true,
            order: [[0, 'desc']],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.1/i18n/id.json'
            }
        });
    });
</script>
@endpush
