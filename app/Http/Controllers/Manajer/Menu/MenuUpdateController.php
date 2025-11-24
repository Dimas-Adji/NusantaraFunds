<?php

namespace App\Http\Controllers\Manajer\Menu;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuUpdateController extends Controller
{
    public function __invoke(Request $request, Menu $menu): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'nama_menu' => ['required', 'string', 'max:100'],
            'id_kategori' => ['required', 'string', 'exists:kategori_menu,id_kategori'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['nullable', 'integer', 'min:0'],
            'foto_menu' => ['nullable', 'image', 'max:5120'],
        ]);

        $user = $request->user();

        $menu->nama_menu = $data['nama_menu'];
        $menu->id_kategori = $data['id_kategori'];
        $menu->harga = $data['harga'];
        $menu->stok = $data['stok'] ?? 0;
        $menu->id_manajer_update = $user?->id_user;

        if ($request->hasFile('foto_menu')) {
            if ($menu->foto_menu && Storage::disk('public')->exists('menu/' . $menu->foto_menu)) {
                Storage::disk('public')->delete('menu/' . $menu->foto_menu);
            }

            $file = $request->file('foto_menu');
            $filename = 'menu_' . now()->format('YmdHis') . '_' . \Illuminate\Support\Str::random(5) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('menu', $filename, 'public');
            $menu->foto_menu = $filename;
        }

        $menu->save();

        $message = 'Menu berhasil diperbarui.';

        if ($request->expectsJson()) {
            $menu->load(['kategori']);

            return response()->json([
                'success' => true,
                'message' => $message,
                'data' => [
                    'id_menu' => $menu->id_menu,
                    'nama_menu' => $menu->nama_menu,
                    'kategori_id' => $menu->id_kategori,
                    'kategori_nama' => optional($menu->kategori)->nama_kategori,
                    'harga' => (float) $menu->harga,
                    'harga_display' => 'Rp ' . number_format($menu->harga, 0, ',', '.'),
                    'stok' => (int) $menu->stok,
                    'foto_menu_url' => $menu->foto_menu_url,
                ],
            ]);
        }

        return redirect()
            ->route('manajer.menu')
            ->with('success', $message);
    }
}
