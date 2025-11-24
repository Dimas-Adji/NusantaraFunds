<?php

namespace App\Http\Controllers\Manajer\ShiftKaryawan;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ShiftKaryawanCreateController extends Controller
{
    public function __invoke(): View
    {
        return view('manajer.shift-karyawan.create');
    }
}
