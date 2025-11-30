<?php

namespace App\Http\Controllers\Manajer\Karyawan\GajiKaryawan;

use App\Http\Controllers\Controller;
use App\Models\GajiBulanan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GajiKaryawanIndexController extends Controller
{
    public function __invoke(Request $request): View
    {
        $search = $request->input('search');
        $period = $request->input('period');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $now = Carbon::now();

        $gajiListQuery = GajiBulanan::query()
            ->with(['karyawan.jabatan']);

        // Apply date filters
        $hasManualRange = !empty($startDate) || !empty($endDate);

        if (!$hasManualRange && is_string($period) && $period !== '') {
            if ($period === 'today') {
                $startFilter = $now->copy()->toDateString();
                $endFilter = $now->copy()->toDateString();
                $gajiListQuery->whereDate('bulan', $startFilter);
            } elseif ($period === 'this_month') {
                $startFilter = $now->copy()->startOfMonth()->toDateString();
                $endFilter = $now->copy()->endOfMonth()->toDateString();
                $gajiListQuery->whereDate('bulan', '>=', $startFilter)
                              ->whereDate('bulan', '<=', $endFilter);
            } elseif ($period === 'this_year') {
                $startFilter = $now->copy()->startOfYear()->toDateString();
                $endFilter = $now->copy()->endOfYear()->toDateString();
                $gajiListQuery->whereDate('bulan', '>=', $startFilter)
                              ->whereDate('bulan', '<=', $endFilter);
            }
        }

        if (!empty($startDate)) {
            $gajiListQuery->whereDate('bulan', '>=', $startDate);
        }

        if (!empty($endDate)) {
            $gajiListQuery->whereDate('bulan', '<=', $endDate);
        }

        // If no date filters applied, default to current month
        if (!$hasManualRange && empty($period)) {
            $gajiListQuery->whereYear('bulan', $now->year)
                          ->whereMonth('bulan', $now->month);
        }

        // Apply search filter
        if (!empty($search)) {
            $gajiListQuery->where(function ($query) use ($search) {
                $query->whereHas('karyawan', function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                      ->orWhere('id_karyawan', 'like', "%{$search}%");
                })->orWhereHas('karyawan.jabatan', function ($q) use ($search) {
                    $q->where('nama_jabatan', 'like', "%{$search}%");
                });
            });
        }

        $gajiList = $gajiListQuery->orderBy('bulan', 'desc')->orderBy('gaji_bersih', 'desc')->get();

        $totalGaji = $gajiList->sum('gaji_bersih');
        $totalKaryawan = $gajiList->count();
        $totalBonus = $gajiList->sum('total_bonus');

        return view('manajer.gaji-karyawan.index', [
            'gajiList' => $gajiList,
            'totalGaji' => $totalGaji,
            'totalKaryawan' => $totalKaryawan,
            'totalBonus' => $totalBonus,
            'search' => $search,
            'period' => $period,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]);
    }
}
