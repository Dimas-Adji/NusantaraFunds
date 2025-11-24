<?php

namespace App\Http\Controllers\Manajer\PembelianBahan;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\PembelianBahan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PembelianBahanIndexController extends Controller
{
    public function __invoke(Request $request): View
    {
        $bahanList = BahanBaku::query()
            ->orderBy('nama_bahan')
            ->get(['id_bahan', 'nama_bahan', 'satuan']);

        $today = Carbon::today();

        $statsHarian = PembelianBahan::whereDate('tanggal_pembelian', $today)
            ->selectRaw('COALESCE(SUM(total_harga), 0) as total_harian, COUNT(DISTINCT id_transaksi_pembelian) as total_transaksi, CASE WHEN COUNT(DISTINCT id_transaksi_pembelian) > 0 THEN COALESCE(SUM(total_harga), 0) / COUNT(DISTINCT id_transaksi_pembelian) ELSE 0 END as rata_transaksi')
            ->first();

        if (!$statsHarian) {
            $statsHarian = (object) [
                'total_harian' => 0,
                'total_transaksi' => 0,
                'rata_transaksi' => 0,
            ];
        }

        $search = $request->string('search')->toString();
        $period = $request->input('period');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $bahanFilter = $request->input('bahan_filter');

        $pembelianQuery = PembelianBahan::query()
            ->with(['manajerInput'])
            ->orderByDesc('tanggal_pembelian');

        if ($search !== '') {
            $pembelianQuery->where(function ($query) use ($search) {
                $query
                    ->whereHas('bahan', function ($q) use ($search) {
                        $q->where('nama_bahan', 'like', "%{$search}%");
                    })
                    ->orWhere('keterangan', 'like', "%{$search}%")
                    ->orWhereRaw('CAST(jumlah AS CHAR) LIKE ?', ["%{$search}%"])
                    ->orWhereRaw('CAST(total_harga AS CHAR) LIKE ?', ["%{$search}%"]);
            });
        }

        if (!empty($bahanFilter)) {
            $pembelianQuery->where('id_bahan', $bahanFilter);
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
            $pembelianQuery->whereDate('tanggal_pembelian', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $pembelianQuery->whereDate('tanggal_pembelian', '<=', $endDate);
        }

        $pembelianQuery->selectRaw('
                id_transaksi_pembelian,
                MIN(id_pembelian) as id_pembelian,
                MIN(tanggal_pembelian) as tanggal_pembelian,
                SUM(total_harga) as total_harga_transaksi,
                COUNT(*) as item_count,
                MIN(keterangan) as keterangan,
                MIN(id_manajer_input) as id_manajer_input
            ')
            ->groupBy('id_transaksi_pembelian')
            ->orderByDesc('tanggal_pembelian');

        $pembelianList = $pembelianQuery->paginate(20)->withQueryString();

        $currentDate = Carbon::now()->format('d M Y');

        return view('manajer.pembelian-bahan.index', [
            'bahanList' => $bahanList,
            'pembelianList' => $pembelianList,
            'search' => $search,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'bahanFilter' => $bahanFilter,
            'statsHarian' => $statsHarian,
            'currentDate' => $currentDate,
            'bahanCount' => $bahanList->count(),
            'period' => $period,
        ]);
    }
}
