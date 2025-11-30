<?php

namespace App\Http\Controllers\Kasir\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransaksiIndexController extends Controller
{
    public function __invoke(Request $request): View|JsonResponse
    {
        $search = $request->string('search')->toString();
        $period = $request->input('period');
        $startDateInput = $request->input('start_date');
        $endDateInput = $request->input('end_date');

        $today = Carbon::today();

        $sessionIsOpen = (bool) $request->session()->get('kasir_is_open', false);
        $sessionDate = $request->session()->get('kasir_open_date');
        $todayDate = $today->toDateString();

        if ($sessionIsOpen && $sessionDate !== $todayDate) {
            $sessionIsOpen = false;
            $request->session()->forget(['kasir_is_open', 'kasir_open_date']);
            $sessionDate = null;
        }

        $kasirIsOpen = $sessionIsOpen;
        $kasirOpenDate = $sessionDate;
        $kasirOpenDateLabel = $sessionDate ? Carbon::parse($sessionDate)->format('d M Y') : null;

        $statsHarian = Transaksi::whereDate('tanggal', $today)
            ->where('status_pembayaran', 'lunas')
            ->selectRaw('COALESCE(SUM(total_bayar), 0) as total_harian, COUNT(*) as total_transaksi, CASE WHEN COUNT(*) > 0 THEN COALESCE(SUM(total_bayar), 0) / COUNT(*) ELSE 0 END as rata_transaksi')
            ->first();

        if (! $statsHarian) {
            $statsHarian = (object) [
                'total_harian' => 0,
                'total_transaksi' => 0,
                'rata_transaksi' => 0,
            ];
        }

        $pendingCountToday = Transaksi::whereDate('tanggal', $today)
            ->where('status_pembayaran', 'pending')
            ->count();

        $startDate = $startDateInput;
        $endDate = $endDateInput;

        if ($period === 'today') {
            $startDate = $today->toDateString();
            $endDate = $today->toDateString();
        } elseif ($period === 'this_month') {
            $startDate = $today->copy()->startOfMonth()->toDateString();
            $endDate = $today->copy()->endOfMonth()->toDateString();
        } elseif ($period === 'this_year') {
            $startDate = $today->copy()->startOfYear()->toDateString();
            $endDate = $today->copy()->endOfYear()->toDateString();
        }

        $query = Transaksi::query()
            ->with(['kasir', 'pelanggan'])
            ->orderByDesc('tanggal');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('id_transaksi', 'like', "%{$search}%")
                    ->orWhereHas('pelanggan', function ($qp) use ($search) {
                        $qp->where('nama_pelanggan', 'like', "%{$search}%");
                    })
                    ->orWhereHas('kasir', function ($qk) use ($search) {
                        $qk->where('nama_depan', 'like', "%{$search}%")
                            ->orWhere('nama_belakang', 'like', "%{$search}%");
                    })
                    ->orWhereRaw('CAST(total_bayar AS CHAR) LIKE ?', ["%{$search}%"]);
            });
        }

        if (! empty($startDate)) {
            $query->whereDate('tanggal', '>=', $startDate);
        }

        if (! empty($endDate)) {
            $query->whereDate('tanggal', '<=', $endDate);
        }

        $transaksiList = $query->paginate(30)->withQueryString();

        $currentDate = Carbon::now()->format('d M Y');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'rows' => view('kasir.transaksi.partials.table-rows', [
                        'transaksiList' => $transaksiList,
                    ])->render(),
                    'pagination' => $transaksiList->links('pagination::custom')->toHtml(),
                ],
            ]);
        }

        return view('kasir.transaksi.index', [
            'statsHarian' => $statsHarian,
            'pendingCountToday' => $pendingCountToday,
            'transaksiList' => $transaksiList,
            'search' => $search,
            'period' => $period,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentDate' => $currentDate,
            'kasirIsOpen' => $kasirIsOpen,
            'kasirOpenDate' => $kasirOpenDate,
            'kasirOpenDateLabel' => $kasirOpenDateLabel,
        ]);
    }
}

