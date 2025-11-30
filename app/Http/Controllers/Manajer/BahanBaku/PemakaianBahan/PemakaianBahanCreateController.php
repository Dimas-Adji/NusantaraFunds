<?php

namespace App\Http\Controllers\Manajer\BahanBaku\PemakaianBahan;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use Illuminate\View\View;

class PemakaianBahanCreateController extends Controller
{
    public function __invoke(): View
    {
        $bahanList = BahanBaku::query()
            ->orderBy('nama_bahan')
            ->get(['id_bahan', 'nama_bahan', 'satuan', 'stok']);

        return view('manajer.pemakaian-bahan.create', [
            'bahanList' => $bahanList,
        ]);
    }
}
