<?php

namespace App\Http\Controllers\Manajer\BahanBaku;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use Illuminate\View\View;

class BahanBakuShowController extends Controller
{
    public function __invoke(BahanBaku $bahan): View
    {
        $bahan->load(['manajerInput', 'manajerUpdate']);

        $pembelianTerakhir = $bahan->pembelianBahan()
            ->orderByDesc('tanggal_pembelian')
            ->limit(5)
            ->get();

        $pemakaianTerakhir = $bahan->penggunaanBahan()
            ->orderByDesc('tanggal')
            ->limit(5)
            ->get();

        $totalDibeli = (float) $bahan->pembelianBahan()->sum('jumlah');
        $totalDipakai = (float) $bahan->penggunaanBahan()->sum('jumlah_digunakan');

        $ringkasan = [
            'total_dibeli' => $totalDibeli,
            'total_dipakai' => $totalDipakai,
            'netto' => $totalDibeli - $totalDipakai,
            'total_transaksi_pembelian' => $bahan->pembelianBahan()->count(),
            'total_transaksi_pemakaian' => $bahan->penggunaanBahan()->count(),
        ];

        return view('manajer.bahan-baku.show', [
            'bahan' => $bahan,
            'pembelianTerakhir' => $pembelianTerakhir,
            'pemakaianTerakhir' => $pemakaianTerakhir,
            'ringkasan' => $ringkasan,
        ]);
    }
}
