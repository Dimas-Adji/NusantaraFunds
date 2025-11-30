<?php

namespace App\Http\Controllers\Manajer\Pengeluaran\Kategori;

use App\Http\Controllers\Controller;
use App\Models\KategoriPengeluaran;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class KategoriPengeluaranDestroyController extends Controller
{
    public function __invoke(Request $request, KategoriPengeluaran $kategori): RedirectResponse|JsonResponse
    {
        if ($kategori->pengeluaran()->exists()) {
            $message = 'Kategori tidak dapat dihapus karena masih digunakan pada data pengeluaran.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return redirect()
                ->route('manajer.pengeluaran.kategori')
                ->with('error', $message);
        }

        $id = $kategori->id_kategori;
        $kategori->delete();

        $totalCategories = KategoriPengeluaran::count();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Kategori pengeluaran berhasil dihapus.',
                'data' => [
                    'id_kategori' => $id,
                ],
                'meta' => [
                    'total_categories' => $totalCategories,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.pengeluaran.kategori')
            ->with('success', 'Kategori pengeluaran berhasil dihapus.');
    }
}
