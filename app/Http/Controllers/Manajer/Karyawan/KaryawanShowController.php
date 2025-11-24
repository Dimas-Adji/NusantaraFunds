<?php

namespace App\Http\Controllers\Manajer\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use App\Models\ShiftKaryawan;
use Illuminate\View\View;

class KaryawanShowController extends Controller
{
    public function __invoke(Karyawan $karyawan): View
    {
        $karyawan->load(['jabatan', 'manajerInput', 'manajerUpdate', 'shifts']);

        $rawShifts = $karyawan->shifts()
            ->orderBy('nama_shift')
            ->orderBy('jam_masuk')
            ->orderBy('hari')
            ->get();

        $shiftGroups = $rawShifts
            ->groupBy(function (ShiftKaryawan $shift) {
                return implode('|', [
                    $shift->nama_shift,
                    $shift->jam_masuk instanceof \DateTimeInterface ? $shift->jam_masuk->format('H:i:s') : (string) $shift->jam_masuk,
                    $shift->jam_keluar instanceof \DateTimeInterface ? $shift->jam_keluar->format('H:i:s') : (string) $shift->jam_keluar,
                    (string) $shift->keterangan_shift,
                ]);
            })
            ->map(function ($items) {
                $first = $items->first();

                $hariDisplay = $items
                    ->pluck('hari')
                    ->unique()
                    ->map(function ($hari) {
                        return ucfirst($hari);
                    })
                    ->join(', ');

                $first->hari_display = $hariDisplay;

                return $first;
            })
            ->values();

        return view('manajer.karyawan.show', compact('karyawan', 'shiftGroups'));
    }
}
