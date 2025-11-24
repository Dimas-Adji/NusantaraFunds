<?php

namespace App\Http\Controllers\Manajer\Pengeluaran;

use App\Http\Controllers\Controller;
use App\Models\PembelianBahan;
use App\Models\Pengeluaran;
use Illuminate\View\View;

class PengeluaranShowController extends Controller
{
    public function __invoke(Pengeluaran $pengeluaran): View
    {
        $pengeluaran->load(['kategori', 'manajerInput', 'manajerUpdate']);

        $pembelianItems = collect();
        $pembelianTotal = null;

        if (!empty($pengeluaran->id_transaksi_pembelian)) {
            $pembelianItems = PembelianBahan::query()
                ->with(['bahan', 'manajerInput'])
                ->where('id_transaksi_pembelian', $pengeluaran->id_transaksi_pembelian)
                ->orderBy('tanggal_pembelian')
                ->get();

            if ($pembelianItems->isNotEmpty()) {
                $pembelianTotal = $pembelianItems->sum('total_harga');
            }
        }

        return view('manajer.pengeluaran.show', [
            'pengeluaran' => $pengeluaran,
            'pembelianItems' => $pembelianItems,
            'pembelianTotal' => $pembelianTotal,
        ]);
    }
}
