<?php

namespace App\Http\Controllers\Manajer\BahanBaku;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use Illuminate\View\View;

class BahanBakuEditController extends Controller
{
    public function __invoke(BahanBaku $bahan): View
    {
        return view('manajer.bahan-baku.edit', compact('bahan'));
    }
}
