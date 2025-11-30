<?php

namespace App\Http\Controllers\Manajer\BahanBaku\PembelianBahan;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Models\PembelianBahan;
use Illuminate\View\View;

class PembelianBahanEditController extends Controller
{
    public function __invoke(PembelianBahan $pembelian): View
    {
        $pembelian->load(['bahan', 'manajerInput']);

        $bahanList = BahanBaku::query()
            ->orderBy('nama_bahan')
            ->get(['id_bahan', 'nama_bahan', 'satuan']);

        return view('manajer.pembelian-bahan.edit', [
            'pembelian' => $pembelian,
            'bahanList' => $bahanList,
        ]);
    }
}
