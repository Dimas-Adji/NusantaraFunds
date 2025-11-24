<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\Menu;
use App\Models\Pendapatan;
use App\Models\Pengeluaran;
use App\Models\TransaksiDetail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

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
                'trend_type' => 'positive',
                'icon' => 'fa-users',
                'subtext' => 'Semua user aktif',
                'progress' => $totalUsers > 0
                    ? round(($approvedUsers / max(1, $totalUsers)) * 100) . '%'
                    : '0%',
            ],
            [
                'label' => 'Verifikasi Tertunda',
                'value' => (string) $pendingVerification,
                'trend' => $pendingVerification > 0 ? 'Perlu tindakan' : 'Tidak ada pending',
                'trend_type' => $pendingVerification > 0 ? 'negative' : 'positive',
                'icon' => 'fa-user-clock',
            ],
            [
                'label' => 'Pengguna Baru Hari Ini',
                'value' => (string) $newUsersToday,
                'trend' => 'Registrasi hari ini',
                'trend_type' => 'positive',
                'icon' => 'fa-user-plus',
            ],
            [
                'label' => 'Aktivitas Admin 7 Hari',
                'value' => (string) $logsLast7Days,
                'trend' => 'Log admin 7 hari terakhir',
                'trend_type' => 'positive',
                'icon' => 'fa-bolt',
            ],
        ];

        $quickActions = [
            [
                'label' => 'Verifikasi User',
                'desc' => $pendingVerification . ' menunggu',
                'icon' => 'fa-user-check',
                'variant' => 'verify',
            ],
            [
                'label' => 'Backup Sistem',
                'desc' => 'Pastikan backup rutin',
                'icon' => 'fa-database',
                'variant' => 'backup',
            ],
            [
                'label' => 'Log Aktivitas',
                'desc' => $logsToday . ' hari ini',
                'icon' => 'fa-clipboard-list',
                'variant' => 'logs',
            ],
            [
                'label' => 'Kelola Role',
                'desc' => $activeRoles . ' role aktif',
                'icon' => 'fa-user-tag',
                'variant' => 'roles',
            ],
            [
                'label' => 'Laporan Keuangan',
                'desc' => 'Lihat ringkasan',
                'icon' => 'fa-file-invoice-dollar',
                'variant' => 'reports',
            ],
            [
                'label' => 'Audit Sistem',
                'desc' => 'Pantau keamanan',
                'icon' => 'fa-shield-halved',
                'variant' => 'audit',
            ],
        ];

        $pendingUsers = User::where('is_deleted', false)
            ->where('status_verifikasi', User::STATUS_PENDING)
            ->orderBy('tanggal_daftar', 'desc')
            ->limit(10)
            ->get()
            ->map(function (User $user) {
                return [
                    'name' => $user->full_name,
                    'username' => $user->username,
                    'email' => $user->email,
                    'phone' => $user->no_hp,
                    'role' => $user->role,
                    'date' => $user->tanggal_daftar?->format('Y-m-d H:i'),
                ];
            })
            ->toArray();

        $systemLogs = DB::table('log_admin_aktivitas as l')
            ->join('user as u', 'l.id_admin', '=', 'u.id_user')
            ->orderByDesc('l.tanggal_aktivitas')
            ->limit(20)
            ->get()
            ->map(function ($item) {
                return [
                    'time' => $item->tanggal_aktivitas,
                    'type' => $item->tipe_aktivitas,
                    'actor' => trim($item->nama_depan . ' ' . $item->nama_belakang),
                    'description' => $item->deskripsi,
                    'reference' => $item->id_referensi,
                ];
            })
            ->toArray();

        return view('dashboards.admin', compact('metrics', 'quickActions', 'pendingUsers', 'systemLogs'));
    }

    public function owner(): View
    {
        $metrics = [
            ['label' => 'Total Omzet', 'value' => 'Rp 845.300.000', 'sub' => '30 Hari Terakhir'],
            ['label' => 'Profit Bersih', 'value' => 'Rp 215.400.000', 'sub' => 'Margin 25,5%'],
            ['label' => 'Cabang Aktif', 'value' => '12', 'sub' => '2 cabang baru'],
            ['label' => 'Karyawan', 'value' => '86', 'sub' => '7 onboarding'],
        ];

        $revenueSeries = [65, 72, 80, 78, 92, 96, 101];
        $expenseSeries = [40, 43, 46, 44, 50, 54, 56];

        $topBranches = [
            ['name' => 'Nusantara Bistro - Jakarta', 'revenue' => 'Rp 215.000.000', 'growth' => '+8%'],
            ['name' => 'Nusantara Bistro - Surabaya', 'revenue' => 'Rp 180.000.000', 'growth' => '+5%'],
            ['name' => 'Nusantara Bistro - Bandung', 'revenue' => 'Rp 132.000.000', 'growth' => '+11%'],
        ];

        $alerts = [
            ['type' => 'warning', 'title' => 'Biaya operasional meningkat 6%', 'desc' => 'Review ulang pos pengeluaran non-produktif'],
            ['type' => 'success', 'title' => 'ROI campaign digital 4,2x', 'desc' => 'Pertahankan budget promosi Q1'],
        ];

        return view('dashboards.owner', compact('metrics', 'revenueSeries', 'expenseSeries', 'topBranches', 'alerts'));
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
                'route' => 'manajer.laporan-keuangan',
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
                'route' => 'manajer.modal.create',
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
        $metrics = [
            ['label' => 'Pendapatan Hari Ini', 'value' => 'Rp 3.250.000', 'icon' => 'fa-money-bill-wave', 'trend' => '+12,5% vs kemarin'],
            ['label' => 'Transaksi', 'value' => '42', 'icon' => 'fa-receipt', 'trend' => '+8% vs kemarin'],
            ['label' => 'Pelanggan Baru', 'value' => '5', 'icon' => 'fa-user-plus', 'trend' => '+2 pelanggan'],
            ['label' => 'Pembayaran Non-Tunai', 'value' => '60%', 'icon' => 'fa-credit-card', 'trend' => 'Tren penggunaan DANA/QRIS'],
        ];

        $quickActions = [
            ['label' => 'Transaksi Baru', 'desc' => 'Mulai penjualan', 'icon' => 'fa-plus', 'variant' => 'add'],
            ['label' => 'Tambah Pelanggan', 'desc' => 'Data member', 'icon' => 'fa-user-plus', 'variant' => 'customer'],
            ['label' => 'Data Pelanggan', 'desc' => 'Kelola data pelanggan', 'icon' => 'fa-users', 'variant' => 'customers'],
            ['label' => 'Riwayat Transaksi', 'desc' => 'Lihat semua', 'icon' => 'fa-clock-rotate-left', 'variant' => 'history'],
        ];

        $transactions = [
            ['id' => 'INV-20250107-001', 'time' => '10:25', 'total' => 'Rp 185.000', 'method' => 'QRIS', 'status' => 'success'],
            ['id' => 'INV-20250107-002', 'time' => '10:07', 'total' => 'Rp 86.000', 'method' => 'Cash', 'status' => 'success'],
            ['id' => 'INV-20250107-003', 'time' => '09:51', 'total' => 'Rp 132.000', 'method' => 'Debit', 'status' => 'success'],
            ['id' => 'INV-20250107-004', 'time' => '09:40', 'total' => 'Rp 76.000', 'method' => 'Cash', 'status' => 'pending'],
            ['id' => 'INV-20250107-005', 'time' => '09:15', 'total' => 'Rp 210.000', 'method' => 'QRIS', 'status' => 'success'],
        ];

        return view('dashboards.kasir', compact('metrics', 'quickActions', 'transactions'));
    }
}
