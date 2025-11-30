<?php

namespace App\Http\Controllers\Manajer\Karyawan\ShiftKaryawan;

use App\Http\Controllers\Controller;
use App\Models\ShiftKaryawan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ShiftKaryawanDestroyController extends Controller
{
    public function __invoke(Request $request, ShiftKaryawan $shift): RedirectResponse|JsonResponse
    {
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

        if ($groupShifts->isEmpty()) {
            // fallback ke perilaku lama jika entah bagaimana grup tidak ditemukan
            if ($shift->karyawans()->exists()) {
                $message = 'Shift tidak dapat dihapus karena masih digunakan pada data karyawan.';

                if ($request->expectsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $message,
                    ], 422);
                }

                return redirect()
                    ->route('manajer.shift-karyawan')
                    ->with('error', $message);
            }

            $id = $shift->id_shift;
            $shift->delete();

            $message = 'Shift karyawan berhasil dihapus.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'data' => [
                        'deleted_ids' => [$id],
                    ],
                ]);
            }

            return redirect()
                ->route('manajer.shift-karyawan')
                ->with('success', $message);
        }

        $hasRelations = $groupShifts->contains(function (ShiftKaryawan $item) {
            return $item->karyawans()->exists();
        });

        if ($hasRelations) {
            $message = 'Shift tidak dapat dihapus karena masih digunakan pada data karyawan.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return redirect()
                ->route('manajer.shift-karyawan')
                ->with('error', $message);
        }

        $deletedIds = $groupShifts->pluck('id_shift')->all();
        ShiftKaryawan::whereIn('id_shift', $deletedIds)->delete();

        $message = 'Shift karyawan berhasil dihapus.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'deleted_ids' => $deletedIds,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.shift-karyawan')
            ->with('success', $message);
    }
}
