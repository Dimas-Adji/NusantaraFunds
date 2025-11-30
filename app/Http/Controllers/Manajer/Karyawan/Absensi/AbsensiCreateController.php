<?php

namespace App\Http\Controllers\Manajer\Karyawan\Absensi;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AbsensiCreateController extends Controller
{
    public function __invoke(Request $request): View
    {
        $tanggal = $request->input('tanggal');

        if (empty($tanggal)) {
            $tanggal = Carbon::today()->toDateString();
        }

        $absensiList = collect();
        $total = null;

        return view('manajer.absensi.create', [
            'tanggal' => $tanggal,
            'absensiList' => $absensiList,
            'total' => $total,
        ]);
    }
}
