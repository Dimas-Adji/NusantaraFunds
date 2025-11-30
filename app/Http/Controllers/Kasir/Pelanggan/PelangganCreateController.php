<?php

namespace App\Http\Controllers\Kasir\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class PelangganCreateController extends Controller
{
    public function __invoke(): View
    {
        return view('kasir.pelanggan.create');
    }
}
