<?php

namespace App\Http\Controllers\Manajer\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use App\Models\ShiftKaryawan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class KaryawanUpdateShiftsController extends Controller
{
    public function __invoke(Request $request, Karyawan $karyawan): RedirectResponse
    {
        $data = $request->validate([
            'shift_ids' => ['nullable', 'array'],
            'shift_ids.*' => ['string', 'exists:shift_karyawan,id_shift'],
        ]);

        $selectedShiftIds = $data['shift_ids'] ?? [];

        $allSelectedShiftIds = [];

        foreach (array_unique($selectedShiftIds) as $id) {
            $shift = ShiftKaryawan::find($id);
            if (!$shift) {
                continue;
            }

            $jamMasuk = $shift->jam_masuk instanceof \DateTimeInterface
                ? $shift->jam_masuk->format('H:i:s')
                : (string) $shift->jam_masuk;

            $jamKeluar = $shift->jam_keluar instanceof \DateTimeInterface
                ? $shift->jam_keluar->format('H:i:s')
                : (string) $shift->jam_keluar;

            $groupIds = ShiftKaryawan::query()
                ->where('nama_shift', $shift->nama_shift)
                ->whereTime('jam_masuk', $jamMasuk)
                ->whereTime('jam_keluar', $jamKeluar)
                ->when($shift->keterangan_shift === null,
                    function ($q) {
                        return $q->whereNull('keterangan_shift');
                    },
                    function ($q) use ($shift) {
                        return $q->where('keterangan_shift', $shift->keterangan_shift);
                    }
                )
                ->pluck('id_shift')
                ->all();

            $allSelectedShiftIds = array_merge($allSelectedShiftIds, $groupIds);
        }

        $allSelectedShiftIds = array_values(array_unique($allSelectedShiftIds));

        // Prepare pivot data with required tanggal and manager info
        $pivotData = [];
        $user = $request->user();
        $today = Carbon::now()->toDateString();
        
        foreach ($allSelectedShiftIds as $shiftId) {
            $pivotData[$shiftId] = [
                'tanggal' => $today,
                'id_manajer_input' => $user?->id_user,
                'id_manajer_update' => null,
            ];
        }

        $karyawan->shifts()->sync($pivotData);

        return redirect()
            ->route('manajer.karyawan.show', $karyawan)
            ->with('success', 'Shift karyawan berhasil diperbarui.');
    }
}
