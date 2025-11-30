<?php

namespace App\Http\Controllers\Manajer\Karyawan\Jabatan;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class JabatanDestroyController extends Controller
{
    public function __invoke(Request $request, Jabatan $jabatan): RedirectResponse|JsonResponse
    {
        if ($jabatan->karyawan()->exists()) {
            $message = 'Jabatan tidak dapat dihapus karena masih digunakan pada data karyawan.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return redirect()
                ->route('manajer.karyawan.jabatan')
                ->with('error', $message);
        }

        $jabatan->delete();
        $totalJabatan = Jabatan::count();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Jabatan berhasil dihapus.',
                'data' => [
                    'id_jabatan' => $jabatan->id_jabatan,
                ],
                'meta' => [
                    'total_jabatan' => $totalJabatan,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.karyawan.jabatan')
            ->with('success', 'Jabatan berhasil dihapus.');
    }
}
