<?php

namespace App\Http\Controllers\Manajer\Menu;

use App\Http\Controllers\Controller;
use App\Models\TransaksiDetail;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MenuTerlarisIndexController extends Controller
{
    public function __invoke(Request $request): View
    {
        $search = $request->string('search')->toString();
        $period = $request->input('period', '7_days');
        $startDateInput = $request->input('start_date');
        $endDateInput = $request->input('end_date');

        $now = Carbon::now();
        $hasManualRange = !empty($startDateInput) || !empty($endDateInput);

        if ($hasManualRange) {
            $start = $startDateInput ? Carbon::parse($startDateInput)->startOfDay() : $now->copy()->subDays(30)->startOfDay();
            $end = $endDateInput ? Carbon::parse($endDateInput)->endOfDay() : $now->copy()->endOfDay();
        } else {
            switch ($period) {
                case 'today':
                    $start = $now->copy()->startOfDay();
                    $end = $now->copy()->endOfDay();
                    break;
                case 'this_month':
                    $start = $now->copy()->startOfMonth();
                    $end = $now->copy()->endOfMonth();
                    break;
                case 'this_year':
                    $start = $now->copy()->startOfYear();
                    $end = $now->copy()->endOfYear();
                    break;
                case '7_days':
                default:
                    $start = $now->copy()->subDays(6)->startOfDay();
                    $end = $now->copy()->endOfDay();
                    $period = '7_days';
                    break;
            }
        }

        if ($start->gt($end)) {
            [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
        }

        if ($hasManualRange) {
            $periodLabel = $start->toDateString() . ' s.d. ' . $end->toDateString();
        } else {
            switch ($period) {
                case 'today':
                    $periodLabel = 'Hari ini (' . $start->toDateString() . ')';
                    break;
                case 'this_month':
                    $periodLabel = 'Bulan ini';
                    break;
                case 'this_year':
                    $periodLabel = 'Tahun ini';
                    break;
                case '7_days':
                default:
                    $periodLabel = '7 hari terakhir';
                    break;
            }
        }

        $baseQuery = TransaksiDetail::query()
            ->whereHas('transaksi', static function ($query) use ($start, $end) {
                $query->whereBetween('tanggal', [$start, $end])
                    ->where('is_deleted', false);
            })
            ->whereHas('menu', static function ($query) {
                $query->where('is_deleted', false);
            });

        if ($search !== '') {
            $baseQuery->whereHas('menu', static function ($query) use ($search) {
                $query->where('nama_menu', 'like', "%{$search}%");
            });
        }

        $summary = (clone $baseQuery)
            ->selectRaw('COALESCE(SUM(jumlah), 0) as total_porsi, COALESCE(SUM(subtotal), 0) as total_penjualan')
            ->first();

        $topMenuQuery = (clone $baseQuery)
            ->select('id_menu', DB::raw('SUM(jumlah) as total_porsi'), DB::raw('SUM(subtotal) as total_penjualan'))
            ->with(['menu.kategori'])
            ->groupBy('id_menu')
            ->orderByDesc('total_porsi');

        /** @var LengthAwarePaginator $topMenus */
        $topMenus = $topMenuQuery->paginate(20)->withQueryString();

        return view('manajer.menu.terlaris', [
            'topMenus' => $topMenus,
            'summary' => $summary,
            'period' => $period,
            'periodLabel' => $periodLabel,
            'startDate' => $startDateInput,
            'endDate' => $endDateInput,
            'search' => $search,
        ]);
    }
}
