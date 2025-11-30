<?php

namespace App\Http\Controllers\Kasir\Transaksi;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TransaksiOpenKasirController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $today = Carbon::today()->toDateString();

        $sessionIsOpen = (bool) $request->session()->get('kasir_is_open', false);
        $sessionDate = $request->session()->get('kasir_open_date');

        if ($sessionIsOpen && $sessionDate === $today) {
            return redirect()
                ->back()
                ->with('success', 'Kasir untuk hari ini sudah dibuka.');
        }

        $request->session()->put('kasir_is_open', true);
        $request->session()->put('kasir_open_date', $today);

        return redirect()
            ->back()
            ->with('success', 'Kasir berhasil dibuka untuk hari ini.');
    }
}
