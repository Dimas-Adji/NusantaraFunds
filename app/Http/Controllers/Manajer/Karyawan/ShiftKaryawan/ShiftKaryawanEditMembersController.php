<?php

namespace App\Http\Controllers\Manajer\Karyawan\ShiftKaryawan;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use App\Models\ShiftKaryawan;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ShiftKaryawanEditMembersController extends Controller
{
    public function __invoke(ShiftKaryawan $shift): View
    {
        $shift->loadCount('karyawans');
        $karyawanList = Karyawan::where('status_aktif', true)
            ->orderBy('nama')
            ->get();

        $jamMasuk = $shift->jam_masuk instanceof \DateTimeInterface
            ? $shift->jam_masuk->format('H:i:s')
            : (string) $shift->jam_masuk;

        $jamKeluar = $shift->jam_keluar instanceof \DateTimeInterface
            ? $shift->jam_keluar->format('H:i:s')
            : (string) $shift->jam_keluar;

        $groupQuery = ShiftKaryawan::query()
            ->where('nama_shift', $shift->nama_shift)
            ->whereTime('jam_masuk', $jamMasuk)
            ->whereTime('jam_keluar', $jamKeluar);

        if ($shift->keterangan_shift === null) {
            $groupQuery->whereNull('keterangan_shift');
        } else {
            $groupQuery->where('keterangan_shift', $shift->keterangan_shift);
        }

        $groupShifts = $groupQuery->get();
        $groupShiftIds = $groupShifts->pluck('id_shift')->all();

        $selectedKaryawanIds = [];

        if (!empty($groupShiftIds)) {
            $selectedKaryawanIds = DB::table('karyawan_shift')
                ->whereIn('id_shift', $groupShiftIds)
                ->distinct()
                ->pluck('id_karyawan')
                ->all();
        }

        $karyawanShiftList = isset($karyawanList) ? $karyawanList->filter(function ($k) use ($selectedKaryawanIds) {
            return in_array($k->id_karyawan, $selectedKaryawanIds ?? []);
        }) : collect([]);

        return view('manajer.shift-karyawan.karyawan', compact(
            'shift',
            'karyawanList',
            'selectedKaryawanIds',
            'karyawanShiftList'
        ));
    }
}
