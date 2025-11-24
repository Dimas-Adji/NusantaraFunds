<?php

namespace App\Http\Controllers\Manajer\Keuangan;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class UserProfitShareIndexController extends Controller
{
    public function __invoke(): View
    {
        return view('manajer.user-profit-share');
    }
}
