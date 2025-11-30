<?php

namespace App\Http\Controllers\Manajer\BahanBaku\PemakaianBahan;

use App\Http\Controllers\Controller;
use App\Models\PenggunaanBahan;
use Illuminate\View\View;

class PemakaianBahanShowController extends Controller
{
    public function __invoke(PenggunaanBahan $pemakaian): View
    {
        $pemakaian->load(['manajerInput']);

        // Since we removed grouping, just show the single record
        $items = collect([$pemakaian]);

        $totalPemakaian = $pemakaian->jumlah;

        return view('manajer.pemakaian-bahan.show', [
            'pemakaian' => $pemakaian,
            'items' => $items,
            'totalPemakaian' => $totalPemakaian,
        ]);
    }
}
