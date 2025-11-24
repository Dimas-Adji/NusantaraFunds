<?php

namespace App\Http\Controllers\Manajer\BahanBaku;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class PemakaianBahanIndexController extends Controller
{
    public function __invoke(): View
    {
        return view('manajer.bahan-baku.pemakaian');
    }
}
