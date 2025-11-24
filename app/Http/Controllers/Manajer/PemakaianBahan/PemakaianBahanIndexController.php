<?php

namespace App\Http\Controllers\Manajer\PemakaianBahan;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\PenggunaanBahan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PemakaianBahanIndexController extends Controller
{
    public function __invoke(Request $request): View
    {
        $bahanList = BahanBaku::query()
            ->orderBy('nama_bahan')
            ->get(['id_bahan', 'nama_bahan', 'satuan']);

        $today = Carbon::today();

        $statsHarian = PenggunaanBahan::whereDate('tanggal', $today)
            ->selectRaw('COALESCE(SUM(jumlah_digunakan), 0) as total_jumlah, COUNT(DISTINCT id_transaksi_pemakaian) as total_transaksi, CASE WHEN COUNT(DISTINCT id_transaksi_pemakaian) > 0 THEN COALESCE(SUM(jumlah_digunakan), 0) / COUNT(DISTINCT id_transaksi_pemakaian) ELSE 0 END as rata_jumlah')
            ->first();

        if (!$statsHarian) {
            $statsHarian = (object) [
                'total_jumlah' => 0,
                'total_transaksi' => 0,
                'rata_jumlah' => 0,
            ];
        }

        $bahanUsedCount = PenggunaanBahan::whereDate('tanggal', $today)
            ->distinct('id_bahan')
            ->count('id_bahan');

        $search = $request->string('search')->toString();
        $period = $request->input('period');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $bahanFilter = $request->input('bahan_filter');

        $pemakaianQuery = PenggunaanBahan::query()
            ->with(['manajerInput'])
            ->orderByDesc('tanggal');

        if ($search !== '') {
            $pemakaianQuery->where(function ($query) use ($search) {
                $query
                    ->whereHas('bahan', function ($q) use ($search) {
                        $q->where('nama_bahan', 'like', "%{$search}%");
                    })
                    ->orWhere('keterangan', 'like', "%{$search}%")
                    ->orWhereRaw('CAST(jumlah_digunakan AS CHAR) LIKE ?', ["%{$search}%"]);
            });
        }

        if (!empty($bahanFilter)) {
            $pemakaianQuery->where('id_bahan', $bahanFilter);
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
            $pemakaianQuery->whereDate('tanggal', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $pemakaianQuery->whereDate('tanggal', '<=', $endDate);
        }

        $pemakaianQuery->selectRaw('
                id_transaksi_pemakaian,
                MIN(id_penggunaan) as id_penggunaan,
                MIN(tanggal) as tanggal,
                SUM(jumlah_digunakan) as total_jumlah_transaksi,
                COUNT(*) as item_count,
                MIN(keterangan) as keterangan,
                MIN(id_manajer_input) as id_manajer_input
            ')
            ->groupBy('id_transaksi_pemakaian')
            ->orderByDesc('tanggal');

        $pemakaianList = $pemakaianQuery->paginate(20)->withQueryString();

        $currentDate = Carbon::now()->format('d M Y');

        return view('manajer.pemakaian-bahan.index', [
            'bahanList' => $bahanList,
            'pemakaianList' => $pemakaianList,
            'search' => $search,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'bahanFilter' => $bahanFilter,
            'statsHarian' => $statsHarian,
            'currentDate' => $currentDate,
            'bahanUsedCount' => $bahanUsedCount,
            'period' => $period,
        ]);
    }
}
