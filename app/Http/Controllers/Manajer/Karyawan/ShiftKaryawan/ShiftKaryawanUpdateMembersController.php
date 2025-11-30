<?php

namespace App\Http\Controllers\Manajer\Karyawan\ShiftKaryawan;

use App\Http\Controllers\Controller;
use App\Models\ShiftKaryawan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShiftKaryawanUpdateMembersController extends Controller
{
    public function __invoke(Request $request, ShiftKaryawan $shift): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'karyawan_ids' => ['nullable', 'array'],
            'karyawan_ids.*' => ['string', 'exists:karyawan,id_karyawan'],
        ]);

        $ids = $data['karyawan_ids'] ?? [];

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

        foreach ($groupShifts as $item) {
            $item->karyawans()->sync($ids);
        }

        $message = 'Relasi shift dan karyawan berhasil diperbarui.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'id_shift' => $shift->id_shift,
                    'total_karyawans' => count($ids),
                ],
            ]);
        }

        return redirect()
            ->route('manajer.shift-karyawan')
            ->with('success', $message);
    }
}
