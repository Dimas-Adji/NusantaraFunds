<?php

namespace App\Http\Controllers\Manajer\BahanBaku\PembelianBahan;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use App\Services\ModalService;
use Illuminate\View\View;

class PembelianBahanCreateController extends Controller
{
    public function __invoke(): View
    {
        $bahanList = BahanBaku::query()
            ->orderBy('nama_bahan')
            ->get(['id_bahan', 'nama_bahan', 'satuan']);

        $modalSaldo = ModalService::getSaldo();

        return view('manajer.pembelian-bahan.create', [
            'bahanList' => $bahanList,
            'modalSaldo' => $modalSaldo,
        ]);
    }
}
