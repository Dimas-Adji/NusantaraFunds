@extends('layouts.dashboard')

@section('title', 'Laporan Keuangan Manajer')

@php($activePage = 'Laporan Keuangan')
@php($userRole = auth()->user()?->role)
@php($isOwner = $userRole === \App\Models\User::ROLE_OWNER)

@section('content')
    <div class="container-fluid">
        <div class="row mb-2 summary-cards">
            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Pendapatan Hari Ini</h6>
                            <i class="fas fa-money-bill-wave text-success"></i>
                        </div>
                        <h3 class="fw-bold mb-0">
                            Rp {{ number_format($statsHarian['total_pendapatan'], 0, ',', '.') }}
                        </h3>
                        <small class="text-muted">{{ $currentDate }}</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Pengeluaran Hari Ini</h6>
                            <i class="fas fa-receipt text-danger"></i>
                        </div>
                        <h3 class="fw-bold mb-0">
                            Rp {{ number_format($statsHarian['total_pengeluaran'], 0, ',', '.') }}
                        </h3>
                        <small class="text-muted">Hari ini</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        @php($isPositiveDaily = $labaRugiHarian >= 0)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Laba/Rugi Hari Ini</h6>
                            <i class="fas fa-calculator {{ $isPositiveDaily ? 'text-success' : 'text-danger' }}"></i>
                        </div>
                        <h3 class="fw-bold mb-0 {{ $isPositiveDaily ? 'text-success' : 'text-danger' }}">
                            Rp {{ number_format(abs($labaRugiHarian), 0, ',', '.') }}
                        </h3>
                        <small class="text-muted">{{ $isPositiveDaily ? 'Laba' : 'Rugi' }}</small>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-lg-4 col-md-6 col-6 mb-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="card-title mb-0">Total Transaksi</h6>
                            <i class="fas fa-exchange-alt text-primary"></i>
                        </div>
                        <h3 class="fw-bold mb-0">
                            {{ $statsHarian['jumlah_pendapatan'] + $statsHarian['jumlah_pengeluaran'] }}
                        </h3>
                        <small class="text-muted">Hari ini</small>
                    </div>
                </div>
            </div>

        </div>

        <div class="row g-3">
            <div class="col-12" id="laporanTableSection">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <div class="row align-items-center g-3">
                            <div class="col-12 d-flex justify-content-between align-items-center mb-2 mb-md-0">
                                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Ringkasan Pendapatan &amp; Pengeluaran Per Hari</h5>
                                @unless($isOwner)
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#rekapLabaRugiModal">
                                        <i class="fas fa-balance-scale me-1"></i> Rekap Laba Rugi
                                    </button>
                                @endunless
                            </div>

                            <div class="col-12">
                                <form method="GET" action="{{ route('manajer.laporan-keuangan') }}" class="row g-2">
                                    <div class="col-md-5 col-lg-5">
                                        <div class="input-group position-relative">
                                            <input type="text" name="search" id="search" class="form-control border-primary rounded-pill"
                                                   style="padding: 10px;"
                                                   placeholder="Cari laporan keuangan..."
                                                   value="{{ $searchQuery }}">
                                            <button class="btn btn-primary rounded-circle position-absolute end-0 top-50 translate-middle-y"
                                                    style="margin-right: 5px; width: 35px; height: 35px; z-index: 10; padding: 2px;"
                                                    type="submit">
                                                <i class="fas fa-search"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="col-md-7 col-lg-7 d-flex justify-content-end align-items-stretch gap-2">
                                        <div class="dropdown">
                                            <button class="btn btn-outline-primary rounded-pill dropdown-toggle px-4"
                                                    type="button" id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="fas fa-calendar-alt me-2"></i> Filter Tanggal
                                            </button>
                                            <div class="dropdown-menu p-3 shadow border-0 rounded-3" style="width: 320px; z-index: 1000;">
                                                <h6 class="dropdown-header text-center pb-2 border-bottom">Rentang Tanggal</h6>
                                                <div class="mt-3 mb-2">
                                                    <label for="filterStartDate" class="form-label text-muted small">Dari Tanggal:</label>
                                                    <input type="date" name="start_date" class="form-control form-control-sm border-primary"
                                                           id="filterStartDate" value="{{ $startDate }}">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="filterEndDate" class="form-label text-muted small">Sampai Tanggal:</label>
                                                    <input type="date" name="end_date" class="form-control form-control-sm border-primary"
                                                           id="filterEndDate" value="{{ $endDate }}">
                                                </div>
                                                <div class="d-flex justify-content-between pt-2 border-top">
                                                    <a href="{{ route('manajer.laporan-keuangan') }}" class="btn btn-sm btn-outline-secondary">
                                                        <i class="fas fa-redo-alt me-1"></i> Reset
                                                    </a>
                                                    <button type="submit" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-filter me-1"></i> Terapkan
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="btn-group btn-group-sm" role="group" aria-label="Tampilan laporan keuangan">
                                            <button type="button" class="btn btn-outline-secondary laporan-view-toggle" data-view="chart">
                                                <i class="fas fa-chart-bar me-1"></i>Grafik
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary laporan-view-toggle" data-view="table">
                                                <i class="fas fa-table me-1"></i>Tabel
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        @if ($rows->isEmpty())
                            <div class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted mb-0">Tidak ada data untuk filter yang dipilih.</p>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead>
                                    <tr>
                                        <th style="width: 60px;">No</th>
                                        <th>Tanggal</th>
                                        <th>Keuangan</th>
                                        <th class="text-end">Jumlah</th>
                                        <th class="text-end">Total</th>
                                        <th class="text-end">Laba / Rugi</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($rows as $index => $row)
                                        @php($isPositiveRow = $row['laba_rugi'] >= 0)
                                        <tr>
                                            <td rowspan="2" class="align-middle text-center">{{ $index + 1 }}</td>
                                            <td rowspan="2" class="align-middle">{{ \Carbon\Carbon::parse($row['tanggal'])->toDateString() }}</td>
                                            <td class="text-success fw-semibold">Pendapatan</td>
                                            <td class="text-end">{{ $row['pendapatan']['jumlah'] }}</td>
                                            <td class="text-end text-success">Rp {{ number_format($row['pendapatan']['total'], 0, ',', '.') }}</td>
                                            <td rowspan="2" class="align-middle text-end fw-bold {{ $isPositiveRow ? 'text-success' : 'text-danger' }}">
                                                Rp {{ number_format($row['laba_rugi'], 0, ',', '.') }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-danger fw-semibold">Pengeluaran</td>
                                            <td class="text-end">{{ $row['pengeluaran']['jumlah'] }}</td>
                                            <td class="text-end text-danger">Rp {{ number_format($row['pengeluaran']['total'], 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            @if ($rows->isNotEmpty())
                <div class="col-12" id="laporanChartSection">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Grafik Pendapatan &amp; Pengeluaran</h5>
                            <div class="btn-group btn-group-sm" role="group" aria-label="Periode grafik laporan keuangan">
                                <button type="button" class="btn btn-outline-primary laporan-chart-period-btn" data-period="daily">Harian</button>
                                <button type="button" class="btn btn-outline-primary laporan-chart-period-btn" data-period="monthly">Bulanan</button>
                                <button type="button" class="btn btn-outline-primary laporan-chart-period-btn" data-period="yearly">Tahunan</button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div style="height: 280px;">
                                <canvas id="laporanKeuanganChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <div class="modal fade" id="rekapLabaRugiModal" tabindex="-1" aria-labelledby="rekapLabaRugiModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="GET" action="{{ route('manajer.rekap-laba-rugi.manual') }}">
                    <div class="modal-header">
                        <h5 class="modal-title" id="rekapLabaRugiModalLabel"><i class="fas fa-balance-scale me-2"></i>Rekap Laba Rugi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="modal_tanggal_awal" class="form-label small fw-semibold">Tanggal Awal</label>
                            <input type="date" name="tanggal_awal" id="modal_tanggal_awal" class="form-control form-control-sm" value="{{ $startDate }}">
                        </div>
                        <div class="mb-3">
                            <label for="modal_tanggal_akhir" class="form-label small fw-semibold">Tanggal Akhir</label>
                            <input type="date" name="tanggal_akhir" id="modal_tanggal_akhir" class="form-control form-control-sm" value="{{ $endDate }}">
                        </div>
                        <small class="text-muted">Rekap laba rugi akan menampilkan semua pendapatan, pengeluaran, dan gaji karyawan pada rentang tanggal yang dipilih.</small>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="fas fa-filter me-1"></i> Rekap
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const canvas = document.getElementById('laporanKeuanganChart');
            const periodButtons = document.querySelectorAll('.laporan-chart-period-btn');
            const viewButtons = document.querySelectorAll('.laporan-view-toggle');
            const chartSection = document.getElementById('laporanChartSection');
            const tableSection = document.getElementById('laporanTableSection');
            const tableBody = tableSection ? tableSection.querySelector('.card-body') : null;
            const rawRows = @json($rows->values());

            function setActiveView(view) {
                if (chartSection) {
                    chartSection.style.display = view === 'chart' ? '' : 'none';
                }
                if (tableBody) {
                    tableBody.style.display = view === 'table' ? '' : 'none';
                }

                viewButtons.forEach(function (btn) {
                    const v = btn.dataset.view;
                    const isActive = v === view;
                    btn.classList.toggle('btn-secondary', isActive);
                    btn.classList.toggle('btn-outline-secondary', !isActive);
                });
            }

            // Default: tampilkan Tabel
            setActiveView('table');

            viewButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const v = this.dataset.view || 'table';
                    setActiveView(v);
                });
            });

            if (!canvas || !rawRows.length || typeof Chart === 'undefined') {
                return;
            }

            function aggregateData(period) {
                const groups = new Map();

                rawRows.forEach(function (row) {
                    const date = new Date(row.tanggal);
                    if (isNaN(date)) {
                        return;
                    }

                    let key;
                    if (period === 'yearly') {
                        key = String(date.getFullYear());
                    } else if (period === 'monthly') {
                        const year = date.getFullYear();
                        const month = String(date.getMonth() + 1).padStart(2, '0');
                        key = year + '-' + month;
                    } else {
                        key = date.toISOString().slice(0, 10);
                    }

                    if (!groups.has(key)) {
                        groups.set(key, {
                            pendapatan: 0,
                            pengeluaran: 0,
                            labaRugi: 0,
                        });
                    }

                    const g = groups.get(key);
                    g.pendapatan += Number(row.pendapatan.total ?? 0);
                    g.pengeluaran += Number(row.pengeluaran.total ?? 0);
                    g.labaRugi += Number(row.laba_rugi ?? 0);
                });

                const sortedKeys = Array.from(groups.keys()).sort(function (a, b) {
                    return a.localeCompare(b);
                });

                const labels = sortedKeys.map(function (key) {
                    if (period === 'yearly') {
                        return key;
                    }

                    if (period === 'monthly') {
                        const parts = key.split('-');
                        const year = Number(parts[0]);
                        const month = Number(parts[1]) - 1;
                        const d = new Date(year, month, 1);
                        return d.toLocaleDateString('id-ID', { month: 'short', year: 'numeric' });
                    }

                    const d = new Date(key);
                    return d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
                });

                const pendapatanData = sortedKeys.map(function (key) {
                    return groups.get(key).pendapatan;
                });
                const pengeluaranData = sortedKeys.map(function (key) {
                    return groups.get(key).pengeluaran;
                });
                const labaRugiData = sortedKeys.map(function (key) {
                    return groups.get(key).labaRugi;
                });

                return {
                    labels: labels,
                    pendapatanData: pendapatanData,
                    pengeluaranData: pengeluaranData,
                    labaRugiData: labaRugiData,
                };
            }

            const ctx = canvas.getContext('2d');
            let currentPeriod = 'daily';
            let aggregated = aggregateData(currentPeriod);

            const laporanChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: aggregated.labels,
                    datasets: [
                        {
                            label: 'Pendapatan',
                            data: aggregated.pendapatanData,
                            backgroundColor: '#27ae60',
                            borderRadius: 6,
                        },
                        {
                            label: 'Pengeluaran',
                            data: aggregated.pengeluaranData,
                            backgroundColor: '#e74c3c',
                            borderRadius: 6,
                        },
                        {
                            label: 'Laba / Rugi',
                            data: aggregated.labaRugiData,
                            backgroundColor: '#3498db',
                            borderRadius: 6,
                        },
                    ],
                },
                options: {
                    maintainAspectRatio: false,
                    responsive: true,
                    plugins: {
                        legend: {
                            display: true,
                        },
                        tooltip: {
                            callbacks: {
                                label: function (context) {
                                    const value = context.parsed.y || 0;
                                    return context.dataset.label + ': Rp ' + value.toLocaleString('id-ID');
                                },
                            },
                        },
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function (value) {
                                    return 'Rp ' + value.toLocaleString('id-ID');
                                },
                            },
                        },
                    },
                },
            });

            function setActivePeriodButton(period) {
                periodButtons.forEach(function (btn) {
                    const btnPeriod = btn.dataset.period;
                    const isActive = btnPeriod === period;
                    btn.classList.toggle('btn-primary', isActive);
                    btn.classList.toggle('btn-outline-primary', !isActive);
                });
            }

            function updateChart(period) {
                currentPeriod = period;
                aggregated = aggregateData(period);

                laporanChart.data.labels = aggregated.labels;
                laporanChart.data.datasets[0].data = aggregated.pendapatanData;
                laporanChart.data.datasets[1].data = aggregated.pengeluaranData;
                laporanChart.data.datasets[2].data = aggregated.labaRugiData;
                laporanChart.update();

                setActivePeriodButton(period);
            }

            periodButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const period = this.dataset.period || 'daily';
                    if (period === currentPeriod) {
                        return;
                    }

                    updateChart(period);
                });
            });

            setActivePeriodButton(currentPeriod);
        });
    </script>
@endpush
