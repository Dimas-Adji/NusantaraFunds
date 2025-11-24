<?php

namespace App\Http\Controllers\Manajer\Pendapatan;

use App\Http\Controllers\Controller;
use App\Models\KategoriPendapatan;
use App\Models\Pendapatan;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PendapatanIndexController extends Controller
{
    public function __invoke(Request $request): View|JsonResponse
    {
        $searchQuery = $request->string('search')->toString();
        $period = $request->input('period');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $categoryFilter = $request->input('category');

        $today = Carbon::today();

        $statsHarian = Pendapatan::whereDate('tanggal_pendapatan', $today)
            ->selectRaw('COALESCE(SUM(jumlah_pendapatan), 0) as total_harian, COUNT(*) as total_transaksi, CASE WHEN COUNT(*) > 0 THEN COALESCE(SUM(jumlah_pendapatan), 0) / COUNT(*) ELSE 0 END as rata_transaksi')
            ->first();

        if (!$statsHarian) {
            $statsHarian = (object) [
                'total_harian' => 0,
                'total_transaksi' => 0,
                'rata_transaksi' => 0,
            ];
        }

        $incomeSourcesCount = Pendapatan::whereNotNull('sumber_pendapatan')
            ->distinct('sumber_pendapatan')
            ->count('sumber_pendapatan');

        $incomeCategories = KategoriPendapatan::orderBy('nama_kategori')->get();

        $pendapatanQuery = Pendapatan::query()
            ->with(['kategori', 'manajerInput'])
            ->orderByDesc('tanggal_pendapatan');

        if ($searchQuery !== '') {
            $pendapatanQuery->where(function ($query) use ($searchQuery) {
                $query
                    ->where('sumber_pendapatan', 'like', "%{$searchQuery}%")
                    ->orWhere('keterangan', 'like', "%{$searchQuery}%")
                    ->orWhereRaw('CAST(jumlah_pendapatan AS CHAR) LIKE ?', ["%{$searchQuery}%"])
                    ->orWhereHas('kategori', function ($q) use ($searchQuery) {
                        $q->where('nama_kategori', 'like', "%{$searchQuery}%");
                    });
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
            $pendapatanQuery->whereDate('tanggal_pendapatan', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $pendapatanQuery->whereDate('tanggal_pendapatan', '<=', $endDate);
        }

        if (!empty($categoryFilter)) {
            $pendapatanQuery->where('id_kategori', $categoryFilter);
        }

        $pendapatanList = $pendapatanQuery->paginate(30)->withQueryString();

        $currentDate = Carbon::now()->format('d M Y');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'rows' => view('manajer.pendapatan.partials.table-rows', compact('pendapatanList'))->render(),
                    'pagination' => (string) $pendapatanList->links(),
                ],
            ]);
        }

        return view('manajer.pendapatan.index', compact(
            'statsHarian',
            'pendapatanList',
            'searchQuery',
            'startDate',
            'endDate',
            'currentDate',
            'period',
            'incomeSourcesCount',
            'incomeCategories',
            'categoryFilter'
        ));
    }
}
