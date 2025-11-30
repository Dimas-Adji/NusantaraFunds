<?php

namespace App\Http\Controllers\Manajer\Menu\Kategori;

use App\Http\Controllers\Controller;
use App\Models\KategoriMenu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class KategoriMenuDestroyController extends Controller
{
    public function __invoke(Request $request, KategoriMenu $kategori): RedirectResponse|JsonResponse
    {
        if ($kategori->menu()->exists()) {
            $message = 'Kategori tidak dapat dihapus karena masih digunakan pada data menu.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return redirect()
                ->route('manajer.menu.kategori')
                ->with('error', $message);
        }

        $id = $kategori->id_kategori;
        $kategori->delete();

        $totalCategories = KategoriMenu::count();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Kategori menu berhasil dihapus.',
                'data' => [
                    'id_kategori' => $id,
                ],
                'meta' => [
                    'total_categories' => $totalCategories,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.menu.kategori')
            ->with('success', 'Kategori menu berhasil dihapus.');
    }
}
