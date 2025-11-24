<?php

namespace App\Http\Controllers\Manajer\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KaryawanDestroyController extends Controller
{
    public function __invoke(Request $request, Karyawan $karyawan): RedirectResponse|JsonResponse
    {
        if ($karyawan->poto_profile && Storage::disk('public')->exists('karyawan/' . $karyawan->poto_profile)) {
            Storage::disk('public')->delete('karyawan/' . $karyawan->poto_profile);
        }

        $id = $karyawan->id_karyawan;

        $karyawan->delete();

        $message = 'Data karyawan berhasil dihapus.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'id_karyawan' => $id,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.karyawan')
            ->with('success', $message);
    }
}
