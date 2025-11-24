<?php

namespace App\Http\Controllers\Manajer\Pendapatan;

use App\Http\Controllers\Controller;
use App\Models\Pendapatan;
use App\Models\Transaksi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\View\View;

class PendapatanShowController extends Controller
{
    public function __invoke(Pendapatan $pendapatan): View
    {
        $pendapatan->load(['manajerInput', 'manajerUpdate']);

        $transaksiList = collect();
        $isKasirPendapatan = $pendapatan->id_manajer_input === null && $pendapatan->keterangan === 'Pendapatan otomatis dari tutup kasir.';

        if ($isKasirPendapatan && $pendapatan->sumber_pendapatan) {
            $source = $pendapatan->sumber_pendapatan;

            $prefix = 'Penjualan menu kasir ';
            $needle = ' tanggal ';

            $kasirUsername = null;
            $sessionDate = null;

            if (str_starts_with($source, $prefix)) {
                $withoutPrefix = substr($source, strlen($prefix));
                $pos = strrpos($withoutPrefix, $needle);

                if ($pos !== false) {
                    $kasirUsername = substr($withoutPrefix, 0, $pos);
                    $sessionDate = substr($withoutPrefix, $pos + strlen($needle));
                }
            }

            if ($kasirUsername && $sessionDate) {
                $kasir = User::where('username', $kasirUsername)->first();

                if ($kasir) {
                    $startOfDay = Carbon::parse($sessionDate)->startOfDay();
                    $endOfDay = Carbon::parse($sessionDate)->endOfDay();

                    $transaksiList = Transaksi::query()
                        ->with(['pelanggan', 'kasir'])
                        ->where('id_kasir', $kasir->id_user)
                        ->whereBetween('tanggal', [$startOfDay, $endOfDay])
                        ->where('status_pembayaran', 'lunas')
                        ->where('is_deleted', false)
                        ->orderBy('tanggal')
                        ->get();
                }
            }
        }

        return view('manajer.pendapatan.show', [
            'pendapatan' => $pendapatan,
            'transaksiList' => $transaksiList,
        ]);
    }
}
