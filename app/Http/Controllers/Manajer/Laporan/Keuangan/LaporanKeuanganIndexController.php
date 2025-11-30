<?php

namespace App\Http\Controllers\Manajer\Laporan\Keuangan;

use App\Http\Controllers\Controller;
use App\Models\Pendapatan;
use App\Models\Pengeluaran;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanKeuanganIndexController extends Controller
{
    public function __invoke(Request $request): View|JsonResponse
    {
        $searchQuery = $request->string('search')->toString();
        $period = $request->input('period');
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

        $hasManualRange = !empty($startDate) || !empty($endDate);

        if (!$hasManualRange && is_string($period) && $period !== '') {
            $now = Carbon::now();

            if ($period === 'today') {
                $startDate = $today->copy()->toDateString();
                $endDate = $today->copy()->toDateString();
            } elseif ($period === 'this_month') {
                $startDate = $now->copy()->startOfMonth()->toDateString();
                $endDate = $now->copy()->endOfMonth()->toDateString();
            } elseif ($period === 'this_year') {
                $startDate = $now->copy()->startOfYear()->toDateString();
                $endDate = $now->copy()->endOfYear()->toDateString();
            }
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

        // Alternative approach: Create a unified query to ensure proper grouping
        $pendapatanQuery = (clone $pendapatanBase)
            ->selectRaw('DATE(tanggal_pendapatan) as tanggal, "pendapatan" as type, COUNT(*) as jumlah, SUM(jumlah_pendapatan) as total')
            ->groupBy('tanggal', 'type');

        $pengeluaranQuery = (clone $pengeluaranBase)
            ->selectRaw('DATE(tanggal) as tanggal, "pengeluaran" as type, COUNT(*) as jumlah, SUM(jumlah) as total')
            ->groupBy('tanggal', 'type');

        $combinedData = $pendapatanQuery->unionAll($pengeluaranQuery)->get();

        // Group by date and type
        $groupedData = [];
        foreach ($combinedData as $item) {
            $tanggal = $item->tanggal;
            if (!isset($groupedData[$tanggal])) {
                $groupedData[$tanggal] = [
                    'tanggal' => $tanggal,
                    'pendapatan' => ['jumlah' => 0, 'total' => 0],
                    'pengeluaran' => ['jumlah' => 0, 'total' => 0],
                ];
            }
            
            $groupedData[$tanggal][$item->type] = [
                'jumlah' => (int) $item->jumlah,
                'total' => (float) $item->total,
            ];
            
            // Calculate laba/rugi
            $groupedData[$tanggal]['laba_rugi'] = 
                $groupedData[$tanggal]['pendapatan']['total'] - 
                $groupedData[$tanggal]['pengeluaran']['total'];
        }

        // Convert to collection and sort by date descending
        $rows = collect(array_values($groupedData))->sortByDesc('tanggal')->values();

        // Debug: Log the data structure
        \Log::info('Financial Report Data:', [
            'total_dates' => $rows->count(),
            'sample_rows' => $rows->take(2)->toArray(),
        ]);

        // Create pagination
        $currentPage = $request->input('page', 1);
        $perPage = 50;
        $offset = ($currentPage - 1) * $perPage;
        
        $paginatedRows = new \Illuminate\Pagination\LengthAwarePaginator(
            $rows->slice($offset, $perPage),
            $rows->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'pageName' => 'page',
            ]
        );

        $currentDate = Carbon::now()->format('d M Y');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'table' => view('manajer.laporan-keuangan.partials.table', ['rows' => $paginatedRows])->render(),
                    'pagination' => $paginatedRows->links('pagination::custom')->toHtml(),
                    'chart' => view('manajer.laporan-keuangan.partials.chart', compact('rows'))->render(),
                    'rawRows' => $rows,
                ],
            ]);
        }

        return view('manajer.laporan-keuangan.index', [
            'statsHarian' => $statsHarian,
            'labaRugiHarian' => $labaRugiHarian,
            'rows' => $rows,
            'paginatedRows' => $paginatedRows,
            'totalPendapatan' => $totalPendapatan,
            'totalPengeluaran' => $totalPengeluaran,
            'labaRugi' => $labaRugi,
            'searchQuery' => $searchQuery,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'period' => $period,
            'currentDate' => $currentDate,
        ]);
    }
}
