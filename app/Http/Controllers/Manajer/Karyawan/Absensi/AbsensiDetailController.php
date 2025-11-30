<?php

namespace App\Http\Controllers\Manajer\Karyawan\Absensi;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AbsensiDetailController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        $tanggal = $request->input('tanggal');

        if (empty($tanggal)) {
            $tanggal = Carbon::today()->toDateString();
        }

        $exists = Absensi::whereDate('tanggal', $tanggal)->exists();

        if ($exists) {
            return redirect()->route('manajer.absensi.show', ['tanggal' => $tanggal]);
        }

        return redirect()->route('manajer.absensi.create', ['tanggal' => $tanggal]);
    }
}
