<?php

namespace App\Http\Controllers\Manajer\Karyawan\Absensi;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Karyawan;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AbsensiIndexController extends Controller
{
    public function __invoke(Request $request): View|JsonResponse
    {
        $searchQuery = $request->string('search')->toString();
        $period = $request->input('period');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $today = Carbon::today();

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

        $statsQuery = Absensi::query();

        if (!empty($startDate)) {
            $statsQuery->whereDate('tanggal', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $statsQuery->whereDate('tanggal', '<=', $endDate);
        }

        $stats = $statsQuery
            ->selectRaw('COUNT(DISTINCT tanggal) as total_hari')
            ->selectRaw("SUM(CASE WHEN status_hadir = 'hadir' THEN 1 ELSE 0 END) as total_hadir")
            ->selectRaw("SUM(CASE WHEN status_hadir = 'tidak hadir' THEN 1 ELSE 0 END) as total_tidak_hadir")
            ->first();

        $totalKaryawanAktif = Karyawan::where('status_aktif', 1)->count();

        $absensiQuery = Absensi::query();

        if ($searchQuery !== '') {
            $absensiQuery->where(function ($query) use ($searchQuery) {
                $query
                    ->where('tanggal', 'like', "%{$searchQuery}%")
                    ->orWhere('keterangan_absen', 'like', "%{$searchQuery}%");
            });
        }

        if (!empty($startDate)) {
            $absensiQuery->whereDate('tanggal', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $absensiQuery->whereDate('tanggal', '<=', $endDate);
        }

        $absensiList = $absensiQuery
            ->selectRaw('tanggal')
            ->selectRaw("SUM(CASE WHEN status_hadir = 'hadir' THEN 1 ELSE 0 END) as jumlah_hadir")
            ->selectRaw("SUM(CASE WHEN status_hadir = 'tidak hadir' THEN 1 ELSE 0 END) as jumlah_tidak_hadir")
            ->groupBy('tanggal')
            ->orderByDesc('tanggal')
            ->limit(30)
            ->get();

        $currentDate = Carbon::now()->format('d M Y');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'rows' => view('manajer.absensi.partials.table-rows', [
                        'absensiList' => $absensiList,
                        'totalKaryawanAktif' => $totalKaryawanAktif,
                    ])->render(),
                    'stats' => [
                        'total_hari' => (int) ($stats->total_hari ?? 0),
                        'total_hadir' => (int) ($stats->total_hadir ?? 0),
                        'total_tidak_hadir' => (int) ($stats->total_tidak_hadir ?? 0),
                        'total_karyawan_aktif' => (int) $totalKaryawanAktif,
                    ],
                ],
            ]);
        }

        return view('manajer.absensi.index', [
            'stats' => $stats,
            'absensiList' => $absensiList,
            'searchQuery' => $searchQuery,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'currentDate' => $currentDate,
            'totalKaryawanAktif' => $totalKaryawanAktif,
            'period' => $period,
        ]);
    }
}
