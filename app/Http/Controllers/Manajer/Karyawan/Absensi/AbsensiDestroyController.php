<?php

namespace App\Http\Controllers\Manajer\Karyawan\Absensi;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AbsensiDestroyController extends Controller
{
    public function __invoke(Request $request, string $tanggal): RedirectResponse|JsonResponse
    {
        try {
            $parsedDate = Carbon::parse($tanggal)->toDateString();
        } catch (\Throwable $e) {
            $message = 'Format tanggal tidak valid.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return redirect()
                ->route('manajer.absensi')
                ->with('error', $message);
        }

        $exists = Absensi::whereDate('tanggal', $parsedDate)->exists();

        if (! $exists) {
            $message = "Tidak ada data absensi untuk tanggal {$parsedDate}.";

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 404);
            }

            return redirect()
                ->route('manajer.absensi')
                ->with('error', $message);
        }

        Absensi::whereDate('tanggal', $parsedDate)->delete();

        $message = "Absensi untuk tanggal {$parsedDate} berhasil dihapus.";

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return redirect()
            ->route('manajer.absensi')
            ->with('success', $message);
    }
}
