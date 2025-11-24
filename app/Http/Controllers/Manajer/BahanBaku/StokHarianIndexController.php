<?php

namespace App\Http\Controllers\Manajer\BahanBaku;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\StokHarian;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StokHarianIndexController extends Controller
{
    public function __invoke(Request $request): View
    {
        $tanggal = $request->input('tanggal');

        if (empty($tanggal)) {
            $tanggal = Carbon::today()->toDateString();
        }

        $bahanList = BahanBaku::query()
            ->orderBy('nama_bahan')
            ->get();

        $stokHarian = StokHarian::with('details')
            ->whereDate('tanggal', $tanggal)
            ->first();

        $detailMap = [];

        if ($stokHarian) {
            foreach ($stokHarian->details as $detail) {
                $detailMap[$detail->id_bahan] = $detail;
            }
        }

        return view('manajer.bahan-baku.stok-harian', [
            'tanggal' => $tanggal,
            'bahanList' => $bahanList,
            'stokHarian' => $stokHarian,
            'detailMap' => $detailMap,
        ]);
    }
}
