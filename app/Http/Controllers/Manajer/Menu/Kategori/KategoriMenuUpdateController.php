<?php

namespace App\Http\Controllers\Manajer\Menu\Kategori;

use App\Http\Controllers\Controller;
use App\Models\KategoriMenu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class KategoriMenuUpdateController extends Controller
{
    public function __invoke(Request $request, KategoriMenu $kategori): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
        ]);

        $normalizedName = mb_strtolower($data['nama_kategori']);

        $exists = KategoriMenu::whereRaw('LOWER(nama_kategori) = ?', [$normalizedName])
            ->where('id_kategori', '!=', $kategori->id_kategori)
            ->exists();

        if ($exists) {
            $message = 'Kategori menu sudah ada.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return redirect()
                ->route('manajer.menu.kategori')
                ->withInput()
                ->with('error', $message);
        }

        $kategori->nama_kategori = $data['nama_kategori'];
        $kategori->id_manajer_update = $request->user()?->id_user;
        $kategori->save();

        $totalCategories = KategoriMenu::count();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Kategori menu berhasil diperbarui.',
                'data' => [
                    'id_kategori' => $kategori->id_kategori,
                    'nama_kategori' => $kategori->nama_kategori,
                ],
                'meta' => [
                    'total_categories' => $totalCategories,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.menu.kategori')
            ->with('success', 'Kategori menu berhasil diperbarui.');
    }
}
