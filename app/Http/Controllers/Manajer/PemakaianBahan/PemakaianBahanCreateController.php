<?php

namespace App\Http\Controllers\Manajer\PemakaianBahan;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use Illuminate\View\View;

class PemakaianBahanCreateController extends Controller
{
    public function __invoke(): View
    {
        $bahanList = BahanBaku::query()
            ->orderBy('nama_bahan')
            ->get(['id_bahan', 'nama_bahan', 'satuan']);

        return view('manajer.pemakaian-bahan.create', [
            'bahanList' => $bahanList,
        ]);
    }
}
