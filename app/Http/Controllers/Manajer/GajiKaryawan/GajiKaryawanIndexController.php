<?php

namespace App\Http\Controllers\Manajer\GajiKaryawan;

use App\Http\Controllers\Controller;
use App\Models\GajiBulanan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GajiKaryawanIndexController extends Controller
{
    public function __invoke(Request $request): View
    {
        $bulanInput = $request->input('bulan');
        $now = Carbon::now();

        if (!is_string($bulanInput) || $bulanInput === '') {
            $bulanInput = $now->format('Y-m');
        }

        try {
            $bulanCarbon = Carbon::createFromFormat('Y-m', $bulanInput)->startOfMonth();
        } catch (\Throwable $e) {
            $bulanCarbon = $now->copy()->startOfMonth();
            $bulanInput = $bulanCarbon->format('Y-m');
        }

        $gajiList = GajiBulanan::query()
            ->with(['karyawan.jabatan'])
            ->whereYear('bulan', $bulanCarbon->year)
            ->whereMonth('bulan', $bulanCarbon->month)
            ->orderBy('gaji_bersih', 'desc')
            ->get();

        $totalGaji = $gajiList->sum('gaji_bersih');
        $totalKaryawan = $gajiList->count();

        return view('manajer.gaji-karyawan.index', [
            'bulanInput' => $bulanInput,
            'gajiList' => $gajiList,
            'totalGaji' => $totalGaji,
            'totalKaryawan' => $totalKaryawan,
        ]);
    }
}
