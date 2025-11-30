<?php

namespace App\Http\Controllers\Manajer\Karyawan\Jabatan;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class JabatanUpdateController extends Controller
{
    public function __invoke(Request $request, Jabatan $jabatan): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'nama_jabatan' => ['required', 'string', 'max:100'],
            'gaji_pokok_dasar' => ['nullable', 'numeric', 'min:0'],
            'tunjangan_dasar' => ['nullable', 'numeric', 'min:0'],
            'periode_kenaikan_bulan' => ['nullable', 'integer', 'min:1'],
            'persentase_kenaikan' => ['nullable', 'numeric', 'min:0'],
        ]);

        $normalizedName = mb_strtolower($data['nama_jabatan']);

        $exists = Jabatan::whereRaw('LOWER(nama_jabatan) = ?', [$normalizedName])
            ->where('id_jabatan', '!=', $jabatan->id_jabatan)
            ->exists();

        if ($exists) {
            $message = 'Jabatan sudah ada.';
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return redirect()
                ->route('manajer.karyawan.jabatan')
                ->withInput()
                ->with('error', $message);
        }

        $jabatan->nama_jabatan = $data['nama_jabatan'];
        $jabatan->gaji_pokok_dasar = $data['gaji_pokok_dasar'] ?? 0;
        $jabatan->tunjangan_dasar = $data['tunjangan_dasar'] ?? 0;
        $jabatan->periode_kenaikan_bulan = $data['periode_kenaikan_bulan'] ?? null;
        $jabatan->persentase_kenaikan = $data['persentase_kenaikan'] ?? 0;
        $jabatan->id_manajer_update = $request->user()?->id_user;
        $jabatan->save();
        $totalJabatan = Jabatan::count();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Jabatan berhasil diperbarui.',
                'data' => [
                    'id_jabatan' => $jabatan->id_jabatan,
                    'nama_jabatan' => $jabatan->nama_jabatan,
                    'gaji_pokok_dasar' => (float) $jabatan->gaji_pokok_dasar,
                    'tunjangan_dasar' => (float) $jabatan->tunjangan_dasar,
                    'periode_kenaikan_bulan' => $jabatan->periode_kenaikan_bulan,
                    'persentase_kenaikan' => (float) $jabatan->persentase_kenaikan,
                ],
                'meta' => [
                    'total_jabatan' => $totalJabatan,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.karyawan.jabatan')
            ->with('success', 'Jabatan berhasil diperbarui.');
    }
}
