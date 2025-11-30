<?php

namespace App\Http\Controllers\Manajer\Karyawan\ShiftKaryawan;

use App\Http\Controllers\Controller;
use App\Models\ShiftKaryawan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ShiftKaryawanStoreController extends Controller
{
    public function __invoke(Request $request): RedirectResponse|JsonResponse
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

        $createdShifts = [];

        foreach ($data['hari'] as $hari) {
            $shift = new ShiftKaryawan();
            $shift->id_shift = (string) Str::uuid();
            $shift->nama_shift = $data['nama_shift'];
            $shift->hari = $hari;
            $shift->jam_masuk = $data['jam_masuk'];
            $shift->jam_keluar = $data['jam_keluar'];
            $shift->keterangan_shift = $data['keterangan_shift'] ?? null;
            $shift->tanggal_terjadi = $data['tanggal_terjadi'] ?? null;
            $shift->id_manajer_input = $user?->id_user;
            $shift->save();

            $createdShifts[] = $shift;
        }

        $message = 'Shift karyawan berhasil ditambahkan.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'total' => count($createdShifts),
                ],
            ]);
        }

        return redirect()
            ->route('manajer.shift-karyawan')
            ->with('success', $message);
    }
}
