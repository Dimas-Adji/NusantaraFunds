<?php

namespace App\Http\Controllers\Manajer\Menu\Kategori;

use App\Http\Controllers\Controller;
use App\Models\KategoriMenu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KategoriMenuStoreController extends Controller
{
    public function __invoke(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
        ]);

        $normalizedName = mb_strtolower($data['nama_kategori']);

        $exists = KategoriMenu::whereRaw('LOWER(nama_kategori) = ?', [$normalizedName])->exists();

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

        $user = $request->user();

        $kategori = new KategoriMenu();
        $kategori->id_kategori = (string) Str::uuid();
        $kategori->nama_kategori = $data['nama_kategori'];
        $kategori->id_manajer_input = $user?->id_user;

        $kategori->save();

        $totalCategories = KategoriMenu::count();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Kategori menu berhasil ditambahkan.',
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
            ->with('success', 'Kategori menu berhasil ditambahkan.');
    }
}
