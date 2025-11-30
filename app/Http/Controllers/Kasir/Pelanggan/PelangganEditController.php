<?php

namespace App\Http\Controllers\Kasir\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Pelanggan;
use Illuminate\View\View;

class PelangganEditController extends Controller
{
    public function __invoke(Pelanggan $pelanggan): View
    {
        return view('kasir.pelanggan.edit', [
            'pelanggan' => $pelanggan,
        ]);
    }
}
