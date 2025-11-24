<?php

namespace App\Http\Controllers\Manajer\Menu;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MenuStoreController extends Controller
{
    public function __invoke(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'nama_menu' => ['required', 'string', 'max:100'],
            'id_kategori' => ['required', 'string', 'exists:kategori_menu,id_kategori'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['nullable', 'integer', 'min:0'],
            'foto_menu' => ['nullable', 'image', 'max:5120'],
        ]);

        $user = $request->user();

        $menu = new Menu();
        $menu->id_menu = (string) Str::uuid();
        $menu->nama_menu = $data['nama_menu'];
        $menu->id_kategori = $data['id_kategori'];
        $menu->harga = $data['harga'];
        $menu->stok = $data['stok'] ?? 0;
        $menu->id_manajer_input = $user?->id_user;
        $menu->is_deleted = 0;

        if ($request->hasFile('foto_menu')) {
            $file = $request->file('foto_menu');
            $filename = 'menu_' . now()->format('YmdHis') . '_' . Str::random(5) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('menu', $filename, 'public');
            $menu->foto_menu = $filename;
        }

        $menu->save();

        $message = 'Menu berhasil ditambahkan.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'id_menu' => $menu->id_menu,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.menu')
            ->with('success', $message);
    }
}
