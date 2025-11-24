<?php

namespace App\Http\Controllers\Manajer\Pengeluaran;

use App\Http\Controllers\Controller;
use App\Models\KategoriPengeluaran;
use App\Models\Pengeluaran;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;

class PengeluaranStatsController extends Controller
{
    public function __invoke(): JsonResponse
    {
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

        $categoryCount = KategoriPengeluaran::count();

        return response()->json([
            'success' => true,
            'data' => [
                'total_harian' => (float) $statsHarian->total_harian,
                'total_transaksi' => (int) $statsHarian->total_transaksi,
                'rata_transaksi' => (float) $statsHarian->rata_transaksi,
                'category_count' => (int) $categoryCount,
                'current_date' => Carbon::now()->format('d M Y'),
                'total_harian_display' => 'Rp ' . number_format($statsHarian->total_harian, 0, ',', '.'),
                'rata_transaksi_display' => 'Rp ' . number_format($statsHarian->rata_transaksi, 0, ',', '.'),
            ],
        ]);
    }
}
