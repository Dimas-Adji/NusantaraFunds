<?php

namespace App\Http\Controllers\Manajer\PemakaianBahan;

use App\Http\Controllers\Controller;
use App\Models\PenggunaanBahan;
use Illuminate\View\View;

class PemakaianBahanShowController extends Controller
{
    public function __invoke(PenggunaanBahan $pemakaian): View
    {
        $pemakaian->load(['manajerInput']);

        $items = PenggunaanBahan::query()
            ->with('bahan')
            ->where('id_transaksi_pemakaian', $pemakaian->id_transaksi_pemakaian)
            ->orderBy('tanggal')
            ->get();

        $totalPemakaian = $items->sum('jumlah_digunakan');

        return view('manajer.pemakaian-bahan.show', [
            'pemakaian' => $pemakaian,
            'items' => $items,
            'totalPemakaian' => $totalPemakaian,
        ]);
    }
}
