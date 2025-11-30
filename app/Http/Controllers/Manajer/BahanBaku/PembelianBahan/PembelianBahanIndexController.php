<?php

namespace App\Http\Controllers\Manajer\BahanBaku\PembelianBahan;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\PembelianBahan;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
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
            ->selectRaw('COALESCE(SUM(total_harga), 0) as total_harian, COUNT(*) as total_transaksi, CASE WHEN COUNT(*) > 0 THEN COALESCE(SUM(total_harga), 0) / COUNT(*) ELSE 0 END as rata_transaksi')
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
            ->selectRaw('
                id_transaksi_pembelian,
                tanggal_pembelian,
                MIN(keterangan) as keterangan,
                MIN(id_manajer_input) as id_manajer_input,
                COUNT(*) as item_count,
                SUM(total_harga) as total_harga_transaksi
            ')
            ->groupBy('id_transaksi_pembelian', 'tanggal_pembelian')
            ->orderByDesc('tanggal_pembelian')
            ->orderByDesc('id_transaksi_pembelian');

        if ($search !== '') {
            $pembelianQuery->where(function ($query) use ($search) {
                $query
                    ->whereExists(function($subQuery) use ($search) {
                        $subQuery->selectRaw(1)
                            ->from('pembelian_bahan as pb')
                            ->join('bahan_baku as bb', 'pb.id_bahan', '=', 'bb.id_bahan')
                            ->whereColumn('pb.id_transaksi_pembelian', 'pembelian_bahan.id_transaksi_pembelian')
                            ->where('bb.nama_bahan', 'like', "%{$search}%");
                    })
                    ->orWhere('keterangan', 'like', "%{$search}%")
                    ->orWhereRaw('CAST(SUM(total_harga) AS CHAR) LIKE ?', ["%{$search}%"]);
            });
        }

        if (!empty($bahanFilter)) {
            $pembelianQuery->whereExists(function($subQuery) use ($bahanFilter) {
                $subQuery->selectRaw(1)
                    ->from('pembelian_bahan as pb')
                    ->whereColumn('pb.id_transaksi_pembelian', 'pembelian_bahan.id_transaksi_pembelian')
                    ->where('pb.id_bahan', $bahanFilter);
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
            $pembelianQuery->whereDate('tanggal_pembelian', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $pembelianQuery->whereDate('tanggal_pembelian', '<=', $endDate);
        }

        $pembelianList = $pembelianQuery->paginate(20)->withQueryString();

        // Load manajerInput data untuk setiap transaksi
        $manajerIds = $pembelianList->pluck('id_manajer_input')->filter()->unique();
        $manajers = \App\Models\User::whereIn('id_user', $manajerIds)
            ->select('id_user', 'nama_depan', 'nama_belakang')
            ->get()
            ->keyBy('id_user');

        // Attach manajer data to each pembelian
        $pembelianList->getCollection()->transform(function ($pembelian) use ($manajers) {
            $manajer = $manajers->get($pembelian->id_manajer_input);
            if ($manajer) {
                $pembelian->setRelation('manajerInput', $manajer);
            }
            return $pembelian;
        });

        $currentDate = Carbon::now()->format('d M Y');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'rows' => view('manajer.pembelian-bahan.partials.table-rows', compact('pembelianList'))->render(),
                    'pagination' => $pembelianList->links('pagination::custom')->toHtml(),
                ],
            ]);
        }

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
