<?php

namespace App\Http\Controllers\Manajer\Pengeluaran;

use App\Http\Controllers\Controller;
use App\Models\KategoriPengeluaran;
use App\Models\Pengeluaran;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengeluaranIndexController extends Controller
{
    public function __invoke(Request $request): View|JsonResponse
    {
        $searchQuery = $request->string('search')->toString();
        $period = $request->input('period');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $categoryFilter = $request->input('category');

        $today = Carbon::today();

        $statsHarian = Pengeluaran::whereDate('tanggal', $today)
            ->selectRaw('COALESCE(SUM(jumlah), 0) as total_harian, COUNT(*) as total_transaksi, CASE WHEN COUNT(*) > 0 THEN COALESCE(SUM(jumlah), 0) / COUNT(*) ELSE 0 END as rata_transaksi')
            ->first();

        if (!$statsHarian) {
            $statsHarian = (object) [
                'total_harian' => 0,
                'total_transaksi' => 0,
                'rata_transaksi' => 0,
            ];
        }

        $expenseCategories = KategoriPengeluaran::orderBy('nama_kategori')->get();

        $pengeluaranQuery = Pengeluaran::query()
            ->with(['kategori', 'manajerInput'])
            ->orderByDesc('tanggal');

        if ($searchQuery !== '') {
            $pengeluaranQuery->where(function ($query) use ($searchQuery) {
                $query
                    ->whereHas('kategori', function ($q) use ($searchQuery) {
                        $q->where('nama_kategori', 'like', "%{$searchQuery}%");
                    })
                    ->orWhere('nama_pengeluaran', 'like', "%{$searchQuery}%")
                    ->orWhere('keterangan', 'like', "%{$searchQuery}%")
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
            $pengeluaranQuery->whereDate('tanggal', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $pengeluaranQuery->whereDate('tanggal', '<=', $endDate);
        }

        if (!empty($categoryFilter)) {
            $pengeluaranQuery->where('id_kategori', $categoryFilter);
        }

        $pengeluaranList = $pengeluaranQuery->paginate(30);

        $currentDate = Carbon::now()->format('d M Y');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'rows' => view('manajer.pengeluaran.partials.table-rows', compact('pengeluaranList'))->render(),
                    'pagination' => $pengeluaranList->links('pagination::custom')->toHtml(),
                ],
            ]);
        }

        return view('manajer.pengeluaran.index', compact(
            'statsHarian',
            'expenseCategories',
            'pengeluaranList',
            'searchQuery',
            'startDate',
            'endDate',
            'categoryFilter',
            'currentDate',
            'period'
        ));
    }
}
