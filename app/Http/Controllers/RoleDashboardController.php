<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\Menu;
use App\Models\Pendapatan;
use App\Models\Pengeluaran;
use App\Models\User;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use App\Models\Pelanggan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class RoleDashboardController extends Controller
{
    public function admin(): View
    {
        $totalUsers = User::where('is_deleted', false)->count();
        $pendingVerification = User::where('is_deleted', false)
            ->where('status_verifikasi', User::STATUS_PENDING)
            ->count();
        $approvedUsers = User::where('is_deleted', false)
            ->where('status_verifikasi', User::STATUS_APPROVED)
            ->count();
        $newUsersToday = User::where('is_deleted', false)
            ->whereDate('tanggal_daftar', now()->toDateString())
            ->count();

        $logsLast7Days = DB::table('log_admin_aktivitas')
            ->where('tanggal_aktivitas', '>=', now()->subDays(7))
            ->count();

        $logsToday = DB::table('log_admin_aktivitas')
            ->whereDate('tanggal_aktivitas', now()->toDateString())
            ->count();

        $activeRoles = User::where('is_deleted', false)
            ->distinct('role')
            ->count('role');

        $metrics = [
            [
                'label' => 'Total Pengguna',
                'value' => (string) $totalUsers,
                'trend' => 'Approved: ' . $approvedUsers,
                'icon' => 'fa-users',
            ],
            [
                'label' => 'Verifikasi Tertunda',
                'value' => (string) $pendingVerification,
                'trend' => $pendingVerification > 0 ? 'Perlu tindakan' : 'Tidak ada pending',
                'icon' => 'fa-user-clock',
            ],
            [
                'label' => 'Pengguna Baru Hari Ini',
                'value' => (string) $newUsersToday,
                'trend' => 'Registrasi hari ini',
                'icon' => 'fa-user-plus',
            ],
            [
                'label' => 'Aktivitas Admin 7 Hari',
                'value' => (string) $logsLast7Days,
                'trend' => 'Log admin 7 hari terakhir',
                'icon' => 'fa-bolt',
            ],
        ];

        $quickActions = [
            [
                'label' => 'Verifikasi User',
                'icon' => 'fa-user-check',
                'route' => 'admin.user-verification.index',
            ],
            [
                'label' => 'Backup Sistem',
                'icon' => 'fa-database',
            ],
            [
                'label' => 'Laporan Keuangan',
                'icon' => 'fa-file-invoice-dollar',
                'route' => 'owner.laporan-keuangan.index',
            ],
            [
                'label' => 'Audit Sistem',
                'icon' => 'fa-shield-halved',
            ],
            [
                'label' => 'Kelola Role',
                'icon' => 'fa-user-tag',
            ],
        ];

        $pendingUsers = User::where('is_deleted', false)
            ->where('status_verifikasi', User::STATUS_PENDING)
            ->orderBy('tanggal_daftar', 'desc')
            ->limit(5)
            ->get()
            ->map(function (User $user) {
                return [
                    'name' => $user->full_name,
                    'email' => $user->email,
                    'role' => ucfirst($user->role),
                    'date' => $user->tanggal_daftar?->format('d M Y'),
                ];
            })
            ->toArray();

        // Data untuk grafik pendaftaran user 30 hari terakhir
        $thirtyDaysAgo = now()->subDays(29)->startOfDay();
        $registrationData = User::where('is_deleted', false)
            ->where('tanggal_daftar', '>=', $thirtyDaysAgo)
            ->selectRaw('DATE(tanggal_daftar) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');

        $labels = [];
        $values = [];
        
        for ($date = $thirtyDaysAgo->copy(); $date <= now(); $date->addDay()) {
            $dateKey = $date->toDateString();
            $labels[] = $date->format('d M');
            $values[] = $registrationData[$dateKey]->count ?? 0;
        }

        $userRegistrationData = [
            'labels' => $labels,
            'values' => $values,
        ];

        $systemLogs = DB::table('log_admin_aktivitas as l')
            ->join('user as u', 'l.id_admin', '=', 'u.id_user')
            ->orderByDesc('l.tanggal_aktivitas')
            ->limit(10)
            ->get()
            ->map(function ($item) {
                return [
                    'time' => \Carbon\Carbon::parse($item->tanggal_aktivitas)->format('d M H:i'),
                    'type' => $item->tipe_aktivitas,
                    'actor' => trim($item->nama_depan . ' ' . $item->nama_belakang),
                    'description' => $item->deskripsi,
                    'status' => 'success',
                ];
            })
            ->toArray();

        return view('dashboards.admin', compact('metrics', 'quickActions', 'pendingUsers', 'userRegistrationData', 'systemLogs'));
    }

    public function owner(): View
    {
        $metrics = [
            ['label' => 'Total Omzet', 'value' => 'Rp 845.300.000', 'trend' => '30 Hari Terakhir', 'icon' => 'fa-chart-line'],
            ['label' => 'Profit Bersih', 'value' => 'Rp 215.400.000', 'trend' => 'Margin 25,5%', 'icon' => 'fa-coins'],
            ['label' => 'Cabang Aktif', 'value' => '12', 'trend' => '2 cabang baru', 'icon' => 'fa-store'],
            ['label' => 'Karyawan', 'value' => '86', 'trend' => '7 onboarding', 'icon' => 'fa-users'],
        ];

        $revenueSeries = [
            'labels' => ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
            'values' => [65, 72, 80, 78, 92, 96, 101],
        ];
        $expenseSeries = [40, 43, 46, 44, 50, 54, 56];

        $topBranches = [
            ['name' => 'Nusantara Bistro - Jakarta', 'revenue' => 'Rp 215.000.000', 'growth' => '+8%'],
            ['name' => 'Nusantara Bistro - Surabaya', 'revenue' => 'Rp 180.000.000', 'growth' => '+5%'],
            ['name' => 'Nusantara Bistro - Bandung', 'revenue' => 'Rp 132.000.000', 'growth' => '+11%'],
        ];

        $quickActions = [
            [
                'label' => 'Modal Usaha',
                'icon' => 'fa-wallet',
                'route' => 'owner.modal-usaha.index',
            ],
            [
                'label' => 'Laporan Keuangan',
                'icon' => 'fa-file-invoice-dollar',
                'route' => 'owner.laporan-keuangan.index',
            ],
            [
                'label' => 'Rekap Laba Rugi',
                'icon' => 'fa-chart-line',
                'route' => 'owner.rekap-laba-rugi',
            ],
        ];

        $alerts = [
            ['type' => 'warning', 'title' => 'Biaya operasional meningkat 6%', 'desc' => 'Review ulang pos pengeluaran non-produktif'],
            ['type' => 'success', 'title' => 'ROI campaign digital 4,2x', 'desc' => 'Pertahankan budget promosi Q1'],
        ];

        // Sample data for top menus (should be replaced with actual data from database)
        $topMenus = [
            ['name' => 'Nasi Goreng Spesial', 'price' => 'Rp 35.000', 'sales' => '245 porsi', 'image' => asset('php/assets/img/pp.png')],
            ['name' => 'Ayam Bakar Madura', 'price' => 'Rp 42.000', 'sales' => '198 porsi', 'image' => asset('php/assets/img/pp.png')],
            ['name' => 'Sate Lontong', 'price' => 'Rp 38.000', 'sales' => '167 porsi', 'image' => asset('php/assets/img/pp.png')],
        ];

        // Sample data for inventory (should be replaced with actual data from database)
        $inventory = [
            ['name' => 'Tepung Terigu', 'unit' => 'kg', 'stock' => 2, 'capacity' => 50, 'status' => 'Menipis'],
            ['name' => 'Minyak Goreng', 'unit' => 'L', 'stock' => 0, 'capacity' => 20, 'status' => 'Habis'],
            ['name' => 'Gula Pasir', 'unit' => 'kg', 'stock' => 15, 'capacity' => 50, 'status' => 'Menipis'],
            ['name' => 'Bawang Merah', 'unit' => 'kg', 'stock' => 8, 'capacity' => 25, 'status' => 'Tersedia'],
        ];

        return view('dashboards.owner', compact('metrics', 'revenueSeries', 'expenseSeries', 'topBranches', 'alerts', 'quickActions', 'topMenus', 'inventory'));
    }

    public function manajer(): View
    {
        $now = Carbon::now();
        $todayStart = $now->copy()->startOfDay();
        $todayEnd = $now->copy()->endOfDay();
        $yesterdayStart = $todayStart->copy()->subDay();
        $yesterdayEnd = $todayEnd->copy()->subDay();

        $pendapatanHariIni = (float) Pendapatan::whereBetween('tanggal_pendapatan', [$todayStart, $todayEnd])
            ->sum('jumlah_pendapatan');
        $pendapatanKemarin = (float) Pendapatan::whereBetween('tanggal_pendapatan', [$yesterdayStart, $yesterdayEnd])
            ->sum('jumlah_pendapatan');
        $transaksiPendapatanHariIni = Pendapatan::whereBetween('tanggal_pendapatan', [$todayStart, $todayEnd])->count();

        $startOfWeek = $now->copy()->startOfWeek();
        $endOfWeek = $now->copy()->endOfWeek();

        $pengeluaranMingguIniQuery = Pengeluaran::whereBetween('tanggal', [$startOfWeek, $endOfWeek]);
        $pengeluaranMingguIni = (float) $pengeluaranMingguIniQuery->sum('jumlah');
        $transaksiPengeluaranMingguIni = (int) $pengeluaranMingguIniQuery->count();

        $prevStartOfWeek = $startOfWeek->copy()->subWeek();
        $prevEndOfWeek = $endOfWeek->copy()->subWeek();
        $pengeluaranMingguLalu = (float) Pengeluaran::whereBetween('tanggal', [$prevStartOfWeek, $prevEndOfWeek])
            ->sum('jumlah');

        $menuAktif = Menu::where('is_deleted', false)->count();
        $menuBaru30Hari = Menu::where('is_deleted', false)
            ->where('created_at', '>=', $now->copy()->subDays(30))
            ->count();

        $stokMenipisThreshold = 5;
        $stokHabis = BahanBaku::where('stok', '<=', 0)->count();
        $stokMenipis = BahanBaku::where('stok', '>', 0)
            ->where('stok', '<=', $stokMenipisThreshold)
            ->count();
        $totalStokKritis = $stokHabis + $stokMenipis;

        $formatRupiah = static function (float $value): string {
            return 'Rp ' . number_format($value, 0, ',', '.');
        };

        $metrics = [
            [
                'label' => 'Pendapatan',
                'value' => $formatRupiah($pendapatanHariIni),
                'trend' => 'Total pendapatan hari ini (' . $transaksiPendapatanHariIni . ' transaksi)',
                'icon' => 'fa-cash-register',
            ],
            [
                'label' => 'Pengeluaran',
                'value' => $formatRupiah($pengeluaranMingguIni),
                'trend' => 'Total pengeluaran minggu ini (' . $transaksiPengeluaranMingguIni . ' transaksi)',
                'icon' => 'fa-wallet',
            ],
            [
                'label' => 'Menu',
                'value' => $menuAktif . ' Item',
                'trend' => 'Menu aktif, ' . $menuBaru30Hari . ' dibuat 30 hari terakhir',
                'icon' => 'fa-bowl-food',
            ],
            [
                'label' => 'Stok',
                'value' => $totalStokKritis . ' Bahan',
                'trend' => $stokHabis . ' bahan habis, ' . $stokMenipis . ' menipis',
                'icon' => 'fa-triangle-exclamation',
            ],
        ];

        $quickActions = [
            // Ikon & route diselaraskan dengan modul yang ada di sidebar
            [
                'label' => 'Tambah Menu',
                'icon' => 'fa-utensils',
                'route' => 'manajer.menu.create',
            ],
            [
                'label' => 'Restok Bahan',
                'icon' => 'fa-boxes',
                'route' => 'manajer.pembelian-bahan.create',
            ],
            [
                'label' => 'Laporan Keuangan',
                'icon' => 'fa-chart-bar',
                'route' => 'manajer.laporan-keuangan.index',
            ],
            [
                'label' => 'Kelola Staf',
                'icon' => 'fa-users',
                'route' => 'manajer.karyawan',
            ],
            [
                'label' => 'Rekap Laba Rugi',
                'icon' => 'fa-money-bill-wave',
                'route' => 'manajer.rekap-laba-rugi',
            ],
            [
                'label' => 'Modal Usaha',
                'icon' => 'fa-wallet',
                'route' => 'manajer.modal-usaha.index',
            ],
        ];

        $inventoryModels = BahanBaku::where('stok', '<=', $stokMenipisThreshold)
            ->orderBy('stok')
            ->limit(10)
            ->get();

        $maxStock = max(1.0, (float) ($inventoryModels->max('stok') ?? 0));

        $inventory = $inventoryModels->map(static function (BahanBaku $bahan) use ($stokMenipisThreshold, $maxStock) {
            $stok = (float) $bahan->stok;

            if ($stok <= 0) {
                $status = 'Habis';
            } elseif ($stok <= $stokMenipisThreshold) {
                $status = 'Menipis';
            } else {
                $status = 'Tersedia';
            }

            return [
                'name' => $bahan->nama_bahan,
                'unit' => $bahan->satuan,
                'stock' => $stok,
                'capacity' => $maxStock,
                'status' => $status,
            ];
        })->toArray();

        $sevenDaysAgo = $now->copy()->subDays(6)->startOfDay();

        $topMenuStats = TransaksiDetail::query()
            ->select('id_menu', DB::raw('SUM(jumlah) as total_porsi'), DB::raw('SUM(subtotal) as total_penjualan'))
            ->whereHas('transaksi', static function ($query) use ($sevenDaysAgo, $now) {
                $query->whereBetween('tanggal', [$sevenDaysAgo, $now]);
            })
            ->groupBy('id_menu')
            ->orderByDesc('total_porsi')
            ->limit(3)
            ->get();

        $menuMap = Menu::whereIn('id_menu', $topMenuStats->pluck('id_menu'))
            ->get()
            ->keyBy('id_menu');

        $topMenus = $topMenuStats->map(static function ($row) use ($menuMap, $formatRupiah) {
            $menu = $menuMap->get($row->id_menu);
            $harga = $menu ? (float) $menu->harga : 0.0;

            return [
                'name' => $menu?->nama_menu ?? 'Menu tidak ditemukan',
                'price' => $harga > 0 ? $formatRupiah($harga) : '-',
                'sales' => (int) $row->total_porsi . ' porsi',
                'image' => $menu?->foto_menu_url ?? asset('php/assets/img/pp.png'),
            ];
        })->toArray();

        $startRange = $sevenDaysAgo;
        $endRange = $now->copy()->endOfDay();

        $revenueRows = Pendapatan::query()
            ->whereBetween('tanggal_pendapatan', [$startRange, $endRange])
            ->selectRaw('DATE(tanggal_pendapatan) as tanggal, SUM(jumlah_pendapatan) as total')
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->get();

        $totalsByDate = $revenueRows->keyBy('tanggal');

        $labels = [];
        $values = [];

        $cursor = $startRange->copy();
        while ($cursor->lte($endRange)) {
            $dateKey = $cursor->toDateString();
            $labels[] = $cursor->translatedFormat('D');

            $totalForDay = isset($totalsByDate[$dateKey])
                ? (float) $totalsByDate[$dateKey]->total
                : 0.0;

            // gunakan nominal penuh (Rupiah)
            $values[] = $totalForDay;
            $cursor->addDay();
        }

        $revenueSeries = [
            'labels' => $labels,
            'values' => $values,
        ];

        return view('dashboards.manajer', compact('metrics', 'quickActions', 'inventory', 'topMenus', 'revenueSeries'));
    }

    public function kasir(): View
    {
        $now = Carbon::now();
        $todayStart = $now->copy()->startOfDay();
        $todayEnd = $now->copy()->endOfDay();
        $kasirId = auth()->user()->id_user;

        // Query real data dari database
        $transaksiHariIni = Transaksi::where('id_kasir', $kasirId)
            ->where('tanggal', '>=', $todayStart)
            ->where('tanggal', '<=', $todayEnd)
            ->where('is_deleted', false)
            ->get();

        $pendapatanHariIni = $transaksiHariIni->sum('total_bayar');
        $jumlahTransaksi = $transaksiHariIni->count();

        // Hitung pelanggan baru hari ini (berdasarkan transaksi pertama mereka)
        $pelangganBaruHariIni = Transaksi::whereDate('tanggal', $now->toDateString())
            ->where('is_deleted', false)
            ->whereNotNull('id_pelanggan')
            ->distinct('id_pelanggan')
            ->count('id_pelanggan');

        // Hitung pembayaran non-tunai
        $transaksiNonTunai = $transaksiHariIni->whereIn('metode_pembayaran', ['QRIS', 'DANA', 'OVO', 'Debit', 'Kredit']);
        $persentaseNonTunai = $jumlahTransaksi > 0 ? round(($transaksiNonTunai->count() / $jumlahTransaksi) * 100, 0) : 0;

        // Hitung kemarin untuk perbandingan
        $kemarinStart = $now->copy()->subDay()->startOfDay();
        $kemarinEnd = $now->copy()->subDay()->endOfDay();
        
        $transaksiKemarin = Transaksi::where('id_kasir', $kasirId)
            ->where('tanggal', '>=', $kemarinStart)
            ->where('tanggal', '<=', $kemarinEnd)
            ->where('is_deleted', false)
            ->get();

        $pendapatanKemarin = $transaksiKemarin->sum('total_bayar');
        $transaksiKemarinCount = $transaksiKemarin->count();

        // Hitung persentase perubahan
        $pendapatanTrend = $pendapatanKemarin > 0 
            ? '+'.round((($pendapatanHariIni - $pendapatanKemarin) / $pendapatanKemarin) * 100, 1).'% vs kemarin'
            : '0% vs kemarin';
        
        $transaksiTrend = $transaksiKemarinCount > 0 
            ? '+'.round((($jumlahTransaksi - $transaksiKemarinCount) / $transaksiKemarinCount) * 100, 0).'% vs kemarin'
            : '0% vs kemarin';

        $metrics = [
            [
                'label' => 'Pendapatan Hari Ini',
                'value' => 'Rp ' . number_format($pendapatanHariIni, 0, ',', '.'),
                'trend' => $pendapatanTrend,
                'icon' => 'fa-money-bill-wave',
            ],
            [
                'label' => 'Transaksi',
                'value' => (string) $jumlahTransaksi,
                'trend' => $transaksiTrend,
                'icon' => 'fa-receipt',
            ],
            [
                'label' => 'Pelanggan Baru',
                'value' => (string) $pelangganBaruHariIni,
                'trend' => '+'.($pelangganBaruHariIni > 0 ? $pelangganBaruHariIni : 0).' pelanggan',
                'icon' => 'fa-user-plus',
            ],
            [
                'label' => 'Pembayaran Non-Tunai',
                'value' => (string) $persentaseNonTunai . '%',
                'trend' => 'Tren penggunaan DANA/QRIS',
                'icon' => 'fa-credit-card',
            ],
        ];

        $quickActions = [
            [
                'label' => 'Transaksi Baru',
                'icon' => 'fa-plus',
                'route' => 'kasir.transaksi.create',
            ],
            [
                'label' => 'Tambah Pelanggan',
                'icon' => 'fa-user-plus',
                'route' => 'kasir.pelanggan.create',
            ],
            [
                'label' => 'Data Pelanggan',
                'icon' => 'fa-users',
                'route' => 'kasir.pelanggan.index',
            ],
            [
                'label' => 'Riwayat Transaksi',
                'icon' => 'fa-clock-rotate-left',
                'route' => 'kasir.transaksi.index',
            ],
        ];

        // Ambil 5 transaksi terbaru
        $recentTransactions = Transaksi::where('id_kasir', $kasirId)
            ->where('is_deleted', false)
            ->orderBy('tanggal', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($trx) {
                return [
                    'id' => $trx->id_transaksi,
                    'time' => $trx->tanggal->format('H:i'),
                    'total' => 'Rp ' . number_format($trx->total_bayar, 0, ',', '.'),
                    'method' => $trx->metode_pembayaran,
                    'status' => strtolower($trx->status_pembayaran),
                ];
            });

        // Data untuk grafik penjualan per jam
        $hourlySales = Transaksi::where('id_kasir', $kasirId)
            ->where('tanggal', '>=', $todayStart)
            ->where('tanggal', '<=', $todayEnd)
            ->where('is_deleted', false)
            ->selectRaw('HOUR(tanggal) as hour, SUM(total_bayar) as total')
            ->groupBy('hour')
            ->orderBy('hour')
            ->get()
            ->keyBy('hour');

        // Generate labels dan values untuk jam 09:00 - 14:00
        $labels = [];
        $values = [];
        for ($hour = 9; $hour <= 14; $hour++) {
            $labels[] = sprintf('%02d:00', $hour);
            $values[] = $hourlySales->get($hour)?->total ?? 0;
        }

        $salesData = [
            'labels' => $labels,
            'values' => $values,
        ];

        return view('dashboards.kasir', [
            'metrics' => $metrics,
            'quickActions' => $quickActions,
            'transactions' => $recentTransactions,
            'salesData' => $salesData,
        ]);
    }
}
