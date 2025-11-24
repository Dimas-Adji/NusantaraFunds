<?php

namespace App\Http\Controllers\Manajer\BahanBaku;

use App\Http\Controllers\Controller;
use App\Models\BahanBaku;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BahanBakuDestroyController extends Controller
{
    public function __invoke(Request $request, BahanBaku $bahan): RedirectResponse|JsonResponse
    {
        $id = $bahan->id_bahan;
        $nama = $bahan->nama_bahan ?? $id;

        $bahan->delete();

        $totalBahan = BahanBaku::count();
        $totalStok = (float) (BahanBaku::sum('stok') ?? 0);

        $message = __("Bahan baku :name berhasil dihapus.", ['name' => $nama]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'id_bahan' => $id,
                ],
                'meta' => [
                    'total_bahan' => $totalBahan,
                    'total_stok' => $totalStok,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.bahan-baku')
            ->with('success', $message);
    }
}
