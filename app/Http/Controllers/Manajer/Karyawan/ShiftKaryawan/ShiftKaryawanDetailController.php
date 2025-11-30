<?php

namespace App\Http\Controllers\Manajer\Karyawan\ShiftKaryawan;

use App\Http\Controllers\Controller;
use App\Models\ShiftKaryawan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShiftKaryawanDetailController extends Controller
{
    public function __invoke(Request $request, ShiftKaryawan $shift): View
    {
        // Get all shifts with the same name, time, and description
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

        // Get all assigned karyawan for this shift group
        $groupShiftIds = $groupShifts->pluck('id_shift')->all();
        $assignedKaryawan = [];
        
        if (!empty($groupShiftIds)) {
            $assignedKaryawan = \App\Models\Karyawan::whereHas('shifts', function ($query) use ($groupShiftIds) {
                $query->whereIn('shift_karyawan.id_shift', $groupShiftIds);
            })->with(['jabatan'])->get();
        }

        // Prepare data for view
        $shiftData = [
            'nama_shift' => $shift->nama_shift,
            'jam_masuk' => $jamMasuk,
            'jam_keluar' => $jamKeluar,
            'keterangan_shift' => $shift->keterangan_shift,
            'tanggal_terjadi' => $shift->tanggal_terjadi,
            'created_at' => $shift->created_at,
            'updated_at' => $shift->updated_at,
            'id_manajer_input' => $shift->id_manajer_input,
            'id_manajer_update' => $shift->id_manajer_update,
        ];

        $hariList = $groupShifts->pluck('hari')->unique()->sort()->values();
        $hariOptions = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'];
        $hariMapping = [
            'senin' => 'Senin',
            'selasa' => 'Selasa', 
            'rabu' => 'Rabu',
            'kamis' => 'Kamis',
            'jumat' => 'Jumat',
            'sabtu' => 'Sabtu',
            'minggu' => 'Minggu'
        ];

        return view('manajer.shift-karyawan.detail', compact(
            'shift',
            'shiftData',
            'groupShifts',
            'assignedKaryawan',
            'hariList',
            'hariOptions',
            'hariMapping'
        ));
    }
}
