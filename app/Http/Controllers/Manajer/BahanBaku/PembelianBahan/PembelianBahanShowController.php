<?php

namespace App\Http\Controllers\Manajer\BahanBaku\PembelianBahan;

use App\Http\Controllers\Controller;
use App\Models\PembelianBahan;
use Illuminate\View\View;

class PembelianBahanShowController extends Controller
{
    public function __invoke(PembelianBahan $pembelian): View
    {
        $pembelian->load(['manajerInput']);

        $items = PembelianBahan::query()
            ->with('bahan')
            ->where('id_transaksi_pembelian', $pembelian->id_transaksi_pembelian)
            ->orderBy('tanggal_pembelian')
            ->get();

        $totalTransaksi = $items->sum('total_harga');

        return view('manajer.pembelian-bahan.show', [
            'pembelian' => $pembelian,
            'items' => $items,
            'totalTransaksi' => $totalTransaksi,
        ]);
    }
}
