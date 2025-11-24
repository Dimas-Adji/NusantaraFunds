<?php

namespace App\Http\Controllers\Manajer\Pengeluaran;

use App\Http\Controllers\Controller;
use App\Models\Pengeluaran;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengeluaranDestroyController extends Controller
{
    public function __invoke(Request $request, Pengeluaran $pengeluaran): RedirectResponse|JsonResponse
    {
        if ($pengeluaran->foto_bukti) {
            Storage::disk('public')->delete('pengeluaran/' . $pengeluaran->foto_bukti);
        }

        $id = $pengeluaran->id_pengeluaran;

        $pengeluaran->delete();

        $message = 'Data pengeluaran berhasil dihapus.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'id_pengeluaran' => $id,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.pengeluaran')
            ->with('success', $message);
    }
}
