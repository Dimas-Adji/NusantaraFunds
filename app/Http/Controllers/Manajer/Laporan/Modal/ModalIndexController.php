<?php

namespace App\Http\Controllers\Manajer\Laporan\Modal;

use App\Http\Controllers\Controller;
use App\Models\ModalTransaksi;
use App\Services\ModalService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ModalIndexController extends Controller
{
    public function __invoke(Request $request): View|JsonResponse
    {
        $saldo = ModalService::getSaldo();

        $today = Carbon::today();

        $statsHarian = ModalTransaksi::whereDate('tanggal', $today)
            ->selectRaw("COALESCE(SUM(CASE WHEN arah = 'masuk' THEN jumlah ELSE 0 END), 0) as total_masuk")
            ->selectRaw("COALESCE(SUM(CASE WHEN arah = 'keluar' THEN jumlah ELSE 0 END), 0) as total_keluar")
            ->selectRaw('COUNT(*) as total_transaksi')
            ->first();

        if (!$statsHarian) {
            $statsHarian = (object) [
                'total_masuk' => 0,
                'total_keluar' => 0,
                'total_transaksi' => 0,
            ];
        }

        $search = $request->string('search')->toString();
        $tipe = $request->input('tipe');
        $arah = $request->input('arah');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $period = $request->input('period');

        $riwayatQuery = ModalTransaksi::query();

        if ($search !== '') {
            $riwayatQuery->where(function ($q) use ($search) {
                $q->where('keterangan', 'like', "%{$search}%")
                    ->orWhereRaw('CAST(jumlah AS CHAR) LIKE ?', ["%{$search}%"]);
            });
        }

        if (!empty($tipe)) {
            $riwayatQuery->where('tipe', $tipe);
        }

        if (!empty($arah)) {
            $riwayatQuery->where('arah', $arah);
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
            $riwayatQuery->whereDate('tanggal', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $riwayatQuery->whereDate('tanggal', '<=', $endDate);
        }

        $riwayat = $riwayatQuery
            ->orderByDesc('tanggal')
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $availableTypes = ModalTransaksi::query()
            ->select('tipe')
            ->distinct()
            ->orderBy('tipe')
            ->pluck('tipe');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'rows' => view('manajer.modal.partials.table-rows', compact('riwayat'))->render(),
                    'pagination' => (string) $riwayat->links(),
                ],
            ]);
        }

        return view('manajer.modal.index', [
            'saldo' => $saldo,
            'statsHarian' => $statsHarian,
            'riwayat' => $riwayat,
            'search' => $search,
            'tipe' => $tipe,
            'arah' => $arah,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'availableTypes' => $availableTypes,
            'period' => $period,
        ]);
    }
}
