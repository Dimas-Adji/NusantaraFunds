<?php

namespace App\Http\Controllers\Manajer\BahanBaku\StokHarian;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StokHarianTestController extends Controller
{
    public function __invoke(Request $request): View
    {
        // Simple test
        $bahanList = BahanBaku::orderBy('nama_bahan')->get();
        
        return view('manajer.stok-harian.test', [
            'bahanList' => $bahanList,
            'totalBahan' => $bahanList->count(),
            'tanggal' => now()->toDateString(),
        ]);
    }
}
