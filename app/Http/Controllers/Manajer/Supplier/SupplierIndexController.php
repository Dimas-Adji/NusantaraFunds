<?php

namespace App\Http\Controllers\Manajer\Supplier;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class SupplierIndexController extends Controller
{
    public function __invoke(): View
    {
        return view('manajer.supplier');
    }
}
