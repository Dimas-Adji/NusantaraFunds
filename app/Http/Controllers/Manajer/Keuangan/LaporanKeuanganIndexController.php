<?php

namespace App\Http\Controllers\Manajer\Keuangan;

use App\Http\Controllers\Controller;
use App\Models\Pendapatan;
use App\Models\Pengeluaran;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanKeuanganIndexController extends Controller
{
    public function __invoke(Request $request): View
    {
        $searchQuery = $request->string('search')->toString();
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $today = Carbon::today();

        $statsPendapatan = Pendapatan::whereDate('tanggal_pendapatan', $today);
        $statsPengeluaran = Pengeluaran::whereDate('tanggal', $today);

        $statsHarian = [
            'total_pendapatan' => (float) (clone $statsPendapatan)->sum('jumlah_pendapatan'),
            'total_pengeluaran' => (float) (clone $statsPengeluaran)->sum('jumlah'),
            'jumlah_pendapatan' => (clone $statsPendapatan)->count(),
            'jumlah_pengeluaran' => (clone $statsPengeluaran)->count(),
        ];

        $labaRugiHarian = $statsHarian['total_pendapatan'] - $statsHarian['total_pengeluaran'];

        $pendapatanBase = Pendapatan::query();
        $pengeluaranBase = Pengeluaran::query();

        if ($searchQuery !== '') {
            $pendapatanBase->where(function ($q) use ($searchQuery) {
                $q->where('sumber_pendapatan', 'like', "%{$searchQuery}%")
                    ->orWhere('keterangan', 'like', "%{$searchQuery}%")
                    ->orWhereRaw('CAST(jumlah_pendapatan AS CHAR) LIKE ?', ["%{$searchQuery}%"]);
            });

            $pengeluaranBase->where(function ($q) use ($searchQuery) {
                $q->where('keterangan', 'like', "%{$searchQuery}%")
                    ->orWhereRaw('CAST(jumlah AS CHAR) LIKE ?', ["%{$searchQuery}%"]);
            });
        }

        if (!empty($startDate)) {
            $pendapatanBase->whereDate('tanggal_pendapatan', '>=', $startDate);
            $pengeluaranBase->whereDate('tanggal', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $pendapatanBase->whereDate('tanggal_pendapatan', '<=', $endDate);
            $pengeluaranBase->whereDate('tanggal', '<=', $endDate);
        }

        $totalPendapatan = (float) (clone $pendapatanBase)->sum('jumlah_pendapatan');
        $totalPengeluaran = (float) (clone $pengeluaranBase)->sum('jumlah');
        $labaRugi = $totalPendapatan - $totalPengeluaran;

        $pendapatanHarian = (clone $pendapatanBase)
            ->selectRaw('DATE(tanggal_pendapatan) as tanggal')
            ->selectRaw('COUNT(*) as jumlah')
            ->selectRaw('SUM(jumlah_pendapatan) as total')
            ->groupBy('tanggal')
            ->orderByDesc('tanggal')
            ->get()
            ->keyBy('tanggal');

        $pengeluaranHarian = (clone $pengeluaranBase)
            ->selectRaw('DATE(tanggal) as tanggal')
            ->selectRaw('COUNT(*) as jumlah')
            ->selectRaw('SUM(jumlah) as total')
            ->groupBy('tanggal')
            ->orderByDesc('tanggal')
            ->get()
            ->keyBy('tanggal');

        $allDates = $pendapatanHarian->keys()
            ->merge($pengeluaranHarian->keys())
            ->unique()
            ->sortDesc()
            ->values();

        $rows = $allDates->map(function ($tanggal) use ($pendapatanHarian, $pengeluaranHarian) {
            $p = $pendapatanHarian->get($tanggal);
            $g = $pengeluaranHarian->get($tanggal);

            $totalPendapatanHari = $p ? (float) $p->total : 0.0;
            $totalPengeluaranHari = $g ? (float) $g->total : 0.0;

            return [
                'tanggal' => $tanggal,
                'pendapatan' => [
                    'jumlah' => $p ? (int) $p->jumlah : 0,
                    'total' => $totalPendapatanHari,
                ],
                'pengeluaran' => [
                    'jumlah' => $g ? (int) $g->jumlah : 0,
                    'total' => $totalPengeluaranHari,
                ],
                'laba_rugi' => $totalPendapatanHari - $totalPengeluaranHari,
            ];
        });

        $currentDate = Carbon::now()->format('d M Y');

        return view('manajer.laporan-keuangan', [
            'statsHarian' => $statsHarian,
            'labaRugiHarian' => $labaRugiHarian,
            'rows' => $rows,
            'totalPendapatan' => $totalPendapatan,
            'totalPengeluaran' => $totalPengeluaran,
            'labaRugi' => $labaRugi,
            'searchQuery' => $searchQuery,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentDate' => $currentDate,
        ]);
    }
}
