<?php

namespace App\Http\Controllers\Manajer\Karyawan\ShiftKaryawan;

use App\Http\Controllers\Controller;
use App\Models\ShiftKaryawan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ShiftKaryawanUpdateController extends Controller
{
    public function __invoke(Request $request, ShiftKaryawan $shift): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'nama_shift' => ['required', 'string', 'max:100'],
            'hari' => ['required', 'array', 'min:1'],
            'hari.*' => ['string', 'in:senin,selasa,rabu,kamis,jumat,sabtu,minggu'],
            'jam_masuk' => ['required', 'date_format:H:i'],
            'jam_keluar' => ['required', 'date_format:H:i', 'after:jam_masuk'],
            'keterangan_shift' => ['nullable', 'string'],
            'tanggal_terjadi' => ['nullable', 'date'],
        ]);

        $user = $request->user();

        $jamMasukOld = $shift->jam_masuk instanceof \DateTimeInterface
            ? $shift->jam_masuk->format('H:i:s')
            : (string) $shift->jam_masuk;

        $jamKeluarOld = $shift->jam_keluar instanceof \DateTimeInterface
            ? $shift->jam_keluar->format('H:i:s')
            : (string) $shift->jam_keluar;

        $groupQuery = ShiftKaryawan::query()
            ->where('nama_shift', $shift->nama_shift)
            ->whereTime('jam_masuk', $jamMasukOld)
            ->whereTime('jam_keluar', $jamKeluarOld);

        if ($shift->keterangan_shift === null) {
            $groupQuery->whereNull('keterangan_shift');
        } else {
            $groupQuery->where('keterangan_shift', $shift->keterangan_shift);
        }

        $groupShifts = $groupQuery->get();
        $oldDays = $groupShifts->pluck('hari')->unique()->values()->all();
        $newDays = array_values(array_unique($data['hari']));

        $daysToKeep = array_values(array_intersect($oldDays, $newDays));
        $daysToAdd = array_values(array_diff($newDays, $oldDays));
        $daysToDelete = array_values(array_diff($oldDays, $newDays));

        $groupShiftIds = $groupShifts->pluck('id_shift')->all();
        $currentKaryawanIds = [];

        if (!empty($groupShiftIds)) {
            $currentKaryawanIds = DB::table('karyawan_shift')
                ->whereIn('id_shift', $groupShiftIds)
                ->distinct()
                ->pluck('id_karyawan')
                ->all();
        }

        foreach ($groupShifts as $item) {
            if (in_array($item->hari, $daysToDelete, true)) {
                $item->karyawans()->detach();
                $item->delete();
                continue;
            }

            if (in_array($item->hari, $daysToKeep, true)) {
                $item->nama_shift = $data['nama_shift'];
                $item->jam_masuk = $data['jam_masuk'];
                $item->jam_keluar = $data['jam_keluar'];
                $item->keterangan_shift = $data['keterangan_shift'] ?? null;
                $item->tanggal_terjadi = $data['tanggal_terjadi'] ?? null;
                $item->id_manajer_update = $user?->id_user;
                $item->save();
            }
        }

        foreach ($daysToAdd as $hari) {
            $newShift = new ShiftKaryawan();
            $newShift->id_shift = (string) Str::uuid();
            $newShift->nama_shift = $data['nama_shift'];
            $newShift->hari = $hari;
            $newShift->jam_masuk = $data['jam_masuk'];
            $newShift->jam_keluar = $data['jam_keluar'];
            $newShift->keterangan_shift = $data['keterangan_shift'] ?? null;
            $newShift->tanggal_terjadi = $data['tanggal_terjadi'] ?? null;
            $newShift->id_manajer_input = $user?->id_user;
            $newShift->save();

            if (!empty($currentKaryawanIds)) {
                $newShift->karyawans()->sync($currentKaryawanIds);
            }
        }

        $message = 'Shift karyawan berhasil diperbarui.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'group_nama_shift' => $data['nama_shift'],
                    'hari' => $newDays,
                    'jam_masuk' => $data['jam_masuk'],
                    'jam_keluar' => $data['jam_keluar'],
                    'keterangan_shift' => $data['keterangan_shift'] ?? null,
                    'tanggal_terjadi' => $data['tanggal_terjadi'] ?? null,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.shift-karyawan')
            ->with('success', $message);
    }
}
