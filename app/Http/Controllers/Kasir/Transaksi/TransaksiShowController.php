<?php

namespace App\Http\Controllers\Kasir\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use Illuminate\View\View;

class TransaksiShowController extends Controller
{
    public function __invoke(Transaksi $transaksi): View
    {
        $transaksi->load(['kasir', 'pelanggan', 'details.menu']);

        return view('kasir.transaksi.show', [
            'transaksi' => $transaksi,
        ]);
    }
}
