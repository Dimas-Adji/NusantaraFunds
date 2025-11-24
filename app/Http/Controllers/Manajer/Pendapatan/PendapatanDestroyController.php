<?php

namespace App\Http\Controllers\Manajer\Pendapatan;

use App\Http\Controllers\Controller;
use App\Models\Pendapatan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PendapatanDestroyController extends Controller
{
    public function __invoke(Request $request, Pendapatan $pendapatan): RedirectResponse|JsonResponse
    {
        if ($pendapatan->foto_bukti) {
            Storage::disk('public')->delete('pendapatan/' . $pendapatan->foto_bukti);
        }

        $id = $pendapatan->id_pendapatan;

        $pendapatan->delete();

        $message = 'Data pendapatan berhasil dihapus.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'id_pendapatan' => $id,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.pendapatan')
            ->with('success', $message);
    }
}
