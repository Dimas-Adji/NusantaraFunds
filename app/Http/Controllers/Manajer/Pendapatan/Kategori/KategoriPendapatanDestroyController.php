<?php

namespace App\Http\Controllers\Manajer\Pendapatan\Kategori;

use App\Http\Controllers\Controller;
use App\Models\KategoriPendapatan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class KategoriPendapatanDestroyController extends Controller
{
    public function __invoke(Request $request, KategoriPendapatan $kategori): RedirectResponse|JsonResponse
    {
        if ($kategori->pendapatan()->exists()) {
            $message = 'Kategori tidak dapat dihapus karena masih digunakan pada data pendapatan.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return redirect()
                ->route('manajer.pendapatan.kategori')
                ->with('error', $message);
        }

        $id = $kategori->id_kategori;
        $kategori->delete();

        $totalCategories = KategoriPendapatan::count();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Kategori pendapatan berhasil dihapus.',
                'data' => [
                    'id_kategori' => $id,
                ],
                'meta' => [
                    'total_categories' => $totalCategories,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.pendapatan.kategori')
            ->with('success', 'Kategori pendapatan berhasil dihapus.');
    }
}
