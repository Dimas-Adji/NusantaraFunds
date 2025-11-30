<?php

namespace App\Http\Controllers\Manajer\Karyawan\Absensi;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Carbon\Carbon;
use Illuminate\View\View;

class AbsensiShowController extends Controller
{
    public function __invoke(string $tanggal): View
    {
        try {
            $parsedDate = Carbon::parse($tanggal)->toDateString();
        } catch (\Throwable $e) {
            $parsedDate = Carbon::today()->toDateString();
        }

        $absensiList = Absensi::with('karyawan')
            ->whereDate('tanggal', $parsedDate)
            ->get()
            ->sortBy(function (Absensi $item) {
                $statusOrder = $item->status_hadir === 'hadir' ? 0 : 1;
                $nama = $item->karyawan?->nama ?? '';

                return $statusOrder . ' ' . $nama;
            })
            ->values();

        $total = Absensi::whereDate('tanggal', $parsedDate)
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN status_hadir = 'hadir' THEN 1 ELSE 0 END) as hadir")
            ->selectRaw("SUM(CASE WHEN status_hadir = 'tidak hadir' THEN 1 ELSE 0 END) as tidak_hadir")
            ->first();

        return view('manajer.absensi.show', [
            'tanggal' => $parsedDate,
            'absensiList' => $absensiList,
            'total' => $total,
        ]);
    }
}
