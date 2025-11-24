<?php

namespace App\Http\Controllers\Manajer\BahanBaku;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class BahanBakuCreateController extends Controller
{
    public function __invoke(): View
    {
        return view('manajer.bahan-baku.create');
    }
}
