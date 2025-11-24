<?php

namespace App\Http\Controllers\Manajer\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use App\Models\ShiftKaryawan;
use Illuminate\View\View;

class KaryawanEditShiftsController extends Controller
{
    public function __invoke(Karyawan $karyawan): View
    {
        $karyawan->load('shifts');

        $rawShiftList = ShiftKaryawan::orderBy('nama_shift')
            ->orderBy('jam_masuk')
            ->orderBy('hari')
            ->get();

        $assignedShiftIds = $karyawan->shifts()
            ->pluck('shift_karyawan.id_shift')
            ->all();

        $shiftGroups = $rawShiftList
            ->groupBy(function (ShiftKaryawan $shift) {
                return implode('|', [
                    $shift->nama_shift,
                    $shift->jam_masuk instanceof \DateTimeInterface ? $shift->jam_masuk->format('H:i:s') : (string) $shift->jam_masuk,
                    $shift->jam_keluar instanceof \DateTimeInterface ? $shift->jam_keluar->format('H:i:s') : (string) $shift->jam_keluar,
                    (string) $shift->keterangan_shift,
                ]);
            })
            ->map(function ($items) use ($assignedShiftIds) {
                $first = $items->first();

                $hariDisplay = $items
                    ->pluck('hari')
                    ->unique()
                    ->map(function ($hari) {
                        return ucfirst($hari);
                    })
                    ->join(', ');

                $ids = $items->pluck('id_shift')->all();

                $first->hari_display = $hariDisplay;
                $first->group_shift_ids = $ids;
                $first->is_selected = count(array_intersect($ids, $assignedShiftIds)) > 0;

                return $first;
            })
            ->values();

        return view('manajer.karyawan.shifts', compact('karyawan', 'shiftGroups'));
    }
}
